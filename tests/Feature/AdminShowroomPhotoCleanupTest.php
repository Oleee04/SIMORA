<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\FotoProduk;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminShowroomPhotoCleanupTest extends TestCase
{
    use DatabaseTransactions;

    private array $createdFiles = [];

    protected function tearDown(): void
    {
        foreach ($this->createdFiles as $path) {
            if (is_file($path)) {
                @unlink($path);
            }
        }

        parent::tearDown();
    }

    private function makeUser(string $role): User
    {
        return User::create([
            'nama' => 'Photo Cleanup ' . uniqid(),
            'email' => 'photo_cleanup_' . uniqid() . '@simora.test',
            'role' => $role,
            'status' => 1,
            'password' => Hash::make('Password123!'),
            'hp' => '081234567890',
        ]);
    }

    private function makeProduct(User $seller, string $name, ?string $photo, string $listingStatus = 'Draft'): Produk
    {
        do {
            $id = 'P' . random_int(10000, 99999);
        } while (Produk::where('id_produk', $id)->exists());

        return Produk::create([
            'id_produk' => $id,
            'id_user' => $seller->id_user,
            'jenis_iklan' => 'Showroom',
            'nama_penjual' => $seller->nama,
            'nama_motor' => $name,
            'merk' => 'Honda',
            'model_motor' => 'Vario 160',
            'tahun' => 2023,
            'kapasitas_mesin' => 160,
            'kondisi' => 'Baik',
            'harga' => 22000000,
            'status' => 'Tersedia',
            'status_iklan' => $listingStatus,
            'foto' => $photo,
        ]);
    }

    private function makeImageFile(string $filename): string
    {
        $path = public_path('storage/img-produk/' . $filename);
        if (!is_dir(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }
        file_put_contents($path, 'test image');
        $this->createdFiles[] = $path;

        return $path;
    }

    public function test_admin_can_bulk_delete_missing_cover_products_while_preserving_order_history(): void
    {
        $admin = $this->makeUser('0');
        $seller = $this->makeUser('4');
        $customerUser = $this->makeUser('2');
        $customer = Customer::create([
            'id_customer' => 'CS' . random_int(100, 999),
            'id_user' => $customerUser->id_user,
            'alamat' => 'Alamat test',
        ]);

        $deletable = $this->makeProduct($seller, 'Motor tanpa foto - hapus', null);
        $nonShowroom = $this->makeProduct($seller, 'Iklan sendiri tanpa foto', null);
        $nonShowroom->update(['jenis_iklan' => 'Jual Sendiri']);
        $galleryName = 'cleanup-gallery-' . uniqid() . '.jpg';
        $galleryPath = $this->makeImageFile($galleryName);
        FotoProduk::create([
            'id_produk' => $deletable->id_produk,
            'foto' => $galleryName,
        ]);

        $protectedByHistory = $this->makeProduct($seller, 'Motor tanpa foto - ada pesanan', null, 'Terjual');
        $order = Order::create([
            'id_order' => 'O' . random_int(10000, 99999),
            'id_customer' => $customer->id_customer,
            'id_user' => $seller->id_user,
            'subtotal' => 22000000,
            'total' => 22000000,
            'status' => 'completed',
        ]);
        OrderItem::create([
            'id_order' => $order->id_order,
            'id_produk' => $protectedByHistory->id_produk,
            'quantity' => 1,
            'harga' => 22000000,
        ]);

        $protectedByStatus = $this->makeProduct($seller, 'Motor tanpa foto - status terjual', null, 'Terjual');
        $validCoverName = 'cleanup-cover-' . uniqid() . '.jpg';
        $this->makeImageFile('thumb_lg_' . $validCoverName);
        $hasCover = $this->makeProduct($seller, 'Motor dengan thumbnail cover', $validCoverName);

        $this->actingAs($seller)->get(route('backend.produk.missing_photos'))->assertForbidden();

        $this->actingAs($admin)
            ->get(route('backend.produk.index'))
            ->assertOk()
            ->assertSee(route('backend.produk.missing_photos'), false);

        $preview = $this->actingAs($admin)->get(route('backend.produk.missing_photos'));
        $preview->assertOk()
            ->assertSee('Motor tanpa foto - hapus')
            ->assertDontSee('Motor tanpa foto - ada pesanan')
            ->assertDontSee('Motor dengan thumbnail cover')
            ->assertDontSee('Iklan sendiri tanpa foto')
            ->assertSee('Dilindungi: riwayat pesanan')
            ->assertSee('Dilindungi: status Dipesan/Terjual');

        $this->actingAs($admin)
            ->post(route('backend.produk.delete_missing_photos'), ['confirmation' => 'BUKAN'])
            ->assertSessionHasErrors('confirmation');
        $this->assertDatabaseHas('produk', ['id_produk' => $deletable->id_produk]);

        $this->actingAs($admin)
            ->post(route('backend.produk.delete_missing_photos'), ['confirmation' => 'HAPUS'])
            ->assertRedirect(route('backend.produk.missing_photos'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('produk', ['id_produk' => $deletable->id_produk]);
        $this->assertDatabaseHas('produk', ['id_produk' => $protectedByHistory->id_produk]);
        $this->assertDatabaseHas('order_item', ['id_produk' => $protectedByHistory->id_produk]);
        $this->assertDatabaseHas('produk', ['id_produk' => $protectedByStatus->id_produk]);
        $this->assertDatabaseHas('produk', ['id_produk' => $hasCover->id_produk]);
        $this->assertDatabaseHas('produk', ['id_produk' => $nonShowroom->id_produk]);
        $this->assertDatabaseMissing('foto_produk', ['id_produk' => $deletable->id_produk]);
        $this->assertFileDoesNotExist($galleryPath);

        $this->actingAs($admin)
            ->delete(route('backend.produk.destroy', $protectedByHistory->id_produk))
            ->assertRedirect(route('backend.produk.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('produk', ['id_produk' => $protectedByHistory->id_produk]);
    }
}
