<?php

namespace Tests\Feature;

use App\Models\ChatAccessLog;
use App\Models\Customer;
use App\Models\Favorit;
use App\Models\FotoProduk;
use App\Models\JanjiCek;
use App\Models\Laporan;
use App\Models\Notifikasi;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\PencairanDana;
use App\Models\Percakapan;
use App\Models\Pesan;
use App\Models\Produk;
use App\Models\SaldoLedger;
use App\Models\Shipping;
use App\Models\ShowroomProfile;
use App\Models\Ulasan;
use App\Models\UlasanPenjual;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DeletionFeaturesTest extends TestCase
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

    private function makeUser(string $role, int $status = 1, bool $verified = true): User
    {
        return User::create([
            'nama' => 'Test User ' . uniqid(),
            'email' => 'del_test_' . uniqid() . '@simora.test',
            'role' => $role,
            'status' => $status,
            'is_verified' => $verified,
            'password' => Hash::make('Password123!'),
            'hp' => '081234567890',
        ]);
    }

    private function makeProduk(User $seller, array $overrides = []): Produk
    {
        do {
            $id = 'P' . random_int(10000, 99999);
        } while (Produk::where('id_produk', $id)->exists());

        return Produk::create(array_merge([
            'id_produk' => $id,
            'id_user' => $seller->id_user,
            'jenis_iklan' => 'Showroom',
            'nama_penjual' => $seller->nama,
            'nama_motor' => 'Honda CBR Test ' . $id,
            'merk' => 'Honda',
            'model_motor' => 'CBR150R',
            'tahun' => 2023,
            'kapasitas_mesin' => 150,
            'kondisi' => 'Baik',
            'harga' => 25000000,
            'status' => 'Tersedia',
            'status_iklan' => 'Tayang',
        ], $overrides));
    }

    private function makePublicFile(string $relativePath): string
    {
        $fullPath = public_path($relativePath);
        if (!is_dir(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0755, true);
        }
        file_put_contents($fullPath, 'dummy file');
        $this->createdFiles[] = $fullPath;

        return $fullPath;
    }

    public function test_admin_can_force_delete_showroom_with_all_products_orders_chats_and_files(): void
    {
        $admin = $this->makeUser('0');
        $showroom = $this->makeUser('4');
        $buyer = $this->makeUser('2');
        $customer = Customer::create([
            'id_customer' => 'CS' . random_int(100, 999),
            'id_user' => $buyer->id_user,
            'alamat' => 'Jl. Test Buyer',
        ]);

        $logoName = 'logo-del-' . uniqid() . '.png';
        $logoPath = $this->makePublicFile('storage/img-showroom/' . $logoName);
        $userFotoName = 'user-del-' . uniqid() . '.jpg';
        $userFotoPath = $this->makePublicFile('storage/img-user/' . $userFotoName);
        $showroom->update(['foto' => $userFotoName]);

        ShowroomProfile::create([
            'id_user' => $showroom->id_user,
            'nama_showroom' => 'Showroom Siap Hapus',
            'slug' => 'showroom-siap-hapus-' . strtolower($showroom->id_user),
            'kontak_wa' => '081234567890',
            'logo' => $logoName,
        ]);

        $coverName = 'cover-del-' . uniqid() . '.jpg';
        $coverPath = $this->makePublicFile('storage/img-produk/' . $coverName);
        $docPath = 'private/dokumen-iklan/doc-del-' . uniqid() . '.pdf';
        Storage::disk('local')->put($docPath, 'dummy pdf');

        $produk = $this->makeProduk($showroom, [
            'foto' => $coverName,
            'dokumen_surat' => $docPath,
            'status' => 'Terjual',
            'status_iklan' => 'Terjual',
        ]);

        $galleryName = 'gal-del-' . uniqid() . '.jpg';
        $galleryPath = $this->makePublicFile('storage/img-produk/' . $galleryName);
        FotoProduk::create([
            'id_produk' => $produk->id_produk,
            'foto' => $galleryName,
        ]);

        $order = Order::create([
            'id_order' => 'O' . random_int(10000, 99999),
            'id_customer' => $customer->id_customer,
            'id_user' => $buyer->id_user,
            'penjual_id' => $showroom->id_user,
            'subtotal' => 25000000,
            'total' => 25000000,
            'status' => 'completed',
            'status_transaksi' => 'Selesai',
        ]);
        $orderItem = OrderItem::create([
            'id_order' => $order->id_order,
            'id_produk' => $produk->id_produk,
            'quantity' => 1,
            'harga' => 25000000,
        ]);
        Shipping::create([
            'id_order' => $order->id_order,
            'nama_penerima' => 'Buyer',
            'no_hp' => '08123456789',
            'alamat' => 'Jl. Test',
            'provinsi' => 'DKI Jakarta',
            'kota' => 'Jakarta',
            'kode_pos' => '10110',
            'kurir' => 'JNE',
            'layanan' => 'REG',
            'ongkir' => 0,
            'estimasi' => '1 hari',
            'status' => 'sampai',
        ]);
        Payment::create([
            'id_order' => $order->id_order,
            'metode' => 'qris',
            'status' => 'paid',
            'no_invoice' => 'INV-TEST-' . $order->id_order,
        ]);
        Ulasan::create([
            'id_orderItem' => $orderItem->id_orderItem,
            'id_user' => $buyer->id_user,
            'rating' => 5,
            'komentar' => 'Bagus',
        ]);
        SaldoLedger::create([
            'id_user' => $showroom->id_user,
            'id_order' => $order->id_order,
            'tipe' => 'release',
            'nominal' => 25000000,
            'keterangan' => 'Test ledger',
        ]);
        PencairanDana::create([
            'kode_pencairan' => 'WD' . random_int(10000, 99999),
            'id_user' => $showroom->id_user,
            'nominal' => 1000000,
            'nama_bank' => 'BCA',
            'nomor_rekening' => '123456',
            'atas_nama_rekening' => 'Showroom Test',
            'status' => 'selesai',
        ]);

        $percakapan = Percakapan::create([
            'id_produk' => $produk->id_produk,
            'pembeli_id' => $buyer->id_user,
            'penjual_id' => $showroom->id_user,
        ]);
        Pesan::create([
            'percakapan_id' => $percakapan->id,
            'pengirim_id' => $buyer->id_user,
            'isi' => 'Halo masih ada?',
        ]);
        JanjiCek::create([
            'id_produk' => $produk->id_produk,
            'pembeli_id' => $buyer->id_user,
            'penjual_id' => $showroom->id_user,
            'tanggal_cek' => now()->addDay()->toDateString(),
            'jam_cek' => '10:00',
            'lokasi_cek' => 'Showroom',
            'status' => 'menunggu',
        ]);
        UlasanPenjual::create([
            'penjual_id' => $showroom->id_user,
            'pembeli_id' => $buyer->id_user,
            'id_produk' => $produk->id_produk,
            'rating' => 5,
            'komentar' => 'Mantap',
        ]);
        $laporan = Laporan::create([
            'pelapor_id' => $buyer->id_user,
            'target_tipe' => 'iklan',
            'target_id' => $produk->id_produk,
            'alasan' => 'Test laporan',
            'status' => 'baru',
        ]);
        ChatAccessLog::create([
            'admin_id' => $admin->id_user,
            'percakapan_id' => $percakapan->id,
            'laporan_id' => $laporan->id,
            'alasan' => 'Audit test',
        ]);
        Notifikasi::kirim($showroom->id_user, 'info', 'Test', 'Body', '/');
        Favorit::create([
            'id_user' => $buyer->id_user,
            'id_produk' => $produk->id_produk,
        ]);

        $this->actingAs($admin)
            ->delete(route('backend.user.destroy', $showroom->id_user), ['force' => 1])
            ->assertRedirect(route('backend.showroom.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('user', ['id_user' => $showroom->id_user]);
        $this->assertDatabaseMissing('showroom_profiles', ['id_user' => $showroom->id_user]);
        $this->assertDatabaseMissing('produk', ['id_produk' => $produk->id_produk]);
        $this->assertDatabaseMissing('foto_produk', ['id_produk' => $produk->id_produk]);
        $this->assertDatabaseMissing('order', ['id_order' => $order->id_order]);
        $this->assertDatabaseMissing('order_item', ['id_orderItem' => $orderItem->id_orderItem]);
        $this->assertDatabaseMissing('percakapans', ['id' => $percakapan->id]);
        $this->assertDatabaseMissing('janji_ceks', ['id_produk' => $produk->id_produk]);
        $this->assertDatabaseMissing('laporans', ['id' => $laporan->id]);
        $this->assertDatabaseMissing('saldo_ledgers', ['id_user' => $showroom->id_user]);
        $this->assertDatabaseMissing('pencairan_danas', ['id_user' => $showroom->id_user]);
        $this->assertFileDoesNotExist($logoPath);
        $this->assertFileDoesNotExist($userFotoPath);
        $this->assertFileDoesNotExist($coverPath);
        $this->assertFileDoesNotExist($galleryPath);
        $this->assertFalse(Storage::disk('local')->exists($docPath));
    }

    public function test_admin_can_restore_archived_showroom(): void
    {
        $admin = $this->makeUser('0');
        $showroom = $this->makeUser('4', 0, false);

        $this->actingAs($admin)
            ->post(route('backend.showroom.restore', $showroom->id_user))
            ->assertRedirect(route('backend.showroom.index', ['arsip' => 1]))
            ->assertSessionHas('success');

        $this->assertSame(1, (int) $showroom->fresh()->status);
    }

    public function test_admin_delete_customer_removes_both_customer_and_user_account(): void
    {
        $admin = $this->makeUser('0');
        $buyer = $this->makeUser('2');
        $customer = Customer::create([
            'id_customer' => 'CS' . random_int(100, 999),
            'id_user' => $buyer->id_user,
            'alamat' => 'Jl. Hapus Customer',
        ]);

        $this->actingAs($admin)
            ->delete(route('backend.customer.destroy', $customer->id_customer))
            ->assertRedirect(route('backend.customer.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('customer', ['id_customer' => $customer->id_customer]);
        $this->assertDatabaseMissing('user', ['id_user' => $buyer->id_user]);
    }

    public function test_admin_can_bulk_delete_and_force_delete_products(): void
    {
        $admin = $this->makeUser('0');
        $showroom = $this->makeUser('4');
        $buyer = $this->makeUser('2');
        $customer = Customer::create([
            'id_customer' => 'CS' . random_int(100, 999),
            'id_user' => $buyer->id_user,
            'alamat' => 'Jl. Produk Test',
        ]);

        $p1 = $this->makeProduk($showroom);
        $p2 = $this->makeProduk($showroom);
        $pOrdered = $this->makeProduk($showroom, ['status' => 'Terjual', 'status_iklan' => 'Terjual']);

        $order = Order::create([
            'id_order' => 'O' . random_int(10000, 99999),
            'id_customer' => $customer->id_customer,
            'id_user' => $buyer->id_user,
            'penjual_id' => $showroom->id_user,
            'subtotal' => 25000000,
            'total' => 25000000,
            'status' => 'completed',
        ]);
        OrderItem::create([
            'id_order' => $order->id_order,
            'id_produk' => $pOrdered->id_produk,
            'quantity' => 1,
            'harga' => 25000000,
        ]);

        // Bulk delete without force skips ordered product and deletes p1 & p2
        $this->actingAs($admin)
            ->post(route('backend.produk.bulk_destroy'), [
                'ids' => [$p1->id_produk, $p2->id_produk, $pOrdered->id_produk],
            ])
            ->assertRedirect(route('backend.produk.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('produk', ['id_produk' => $p1->id_produk]);
        $this->assertDatabaseMissing('produk', ['id_produk' => $p2->id_produk]);
        $this->assertDatabaseHas('produk', ['id_produk' => $pOrdered->id_produk]);

        // Force delete single ordered product succeeds
        $this->actingAs($admin)
            ->delete(route('backend.produk.destroy', $pOrdered->id_produk), ['force' => 1])
            ->assertRedirect(route('backend.produk.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('produk', ['id_produk' => $pOrdered->id_produk]);
        $this->assertDatabaseMissing('order_item', ['id_produk' => $pOrdered->id_produk]);
    }

    public function test_showroom_and_customer_can_self_delete_their_own_accounts(): void
    {
        $showroom = $this->makeUser('4');
        ShowroomProfile::create([
            'id_user' => $showroom->id_user,
            'nama_showroom' => 'Showroom Self Delete',
            'slug' => 'showroom-self-' . strtolower($showroom->id_user),
            'kontak_wa' => '081234567890',
            'saldo_tersedia' => 0,
            'saldo_ditahan' => 0,
        ]);
        $produk = $this->makeProduk($showroom);

        // Wrong password fails
        $this->actingAs($showroom)
            ->delete(route('penjual.showroom.akun.destroy'), [
                'password' => 'SalahPassword',
                'confirmation' => 'HAPUS',
            ])
            ->assertSessionHasErrors('password');
        $this->assertDatabaseHas('user', ['id_user' => $showroom->id_user]);

        // Valid self delete succeeds
        $this->actingAs($showroom)
            ->delete(route('penjual.showroom.akun.destroy'), [
                'password' => 'Password123!',
                'confirmation' => 'HAPUS',
            ])
            ->assertRedirect(route('beranda'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('user', ['id_user' => $showroom->id_user]);
        $this->assertDatabaseMissing('produk', ['id_produk' => $produk->id_produk]);

        // Customer self delete
        $buyer = $this->makeUser('2');
        $customer = Customer::create([
            'id_customer' => 'CS' . random_int(100, 999),
            'id_user' => $buyer->id_user,
            'alamat' => 'Jl. Self Delete',
        ]);

        $this->actingAs($buyer)
            ->delete(route('customer.akun.destroy', $buyer->id_user), [
                'confirmation' => 'HAPUS',
            ])
            ->assertRedirect(route('beranda'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('customer', ['id_customer' => $customer->id_customer]);
        $this->assertDatabaseMissing('user', ['id_user' => $buyer->id_user]);
    }

    public function test_all_updated_deletion_pages_render_properly(): void
    {
        $admin = $this->makeUser('0');
        $showroom = $this->makeUser('4');
        ShowroomProfile::create([
            'id_user' => $showroom->id_user,
            'nama_showroom' => 'Showroom Render Test',
            'slug' => 'showroom-render-' . strtolower($showroom->id_user),
            'kontak_wa' => '081234567890',
        ]);
        $archivedShowroom = $this->makeUser('4', 0, false);
        ShowroomProfile::create([
            'id_user' => $archivedShowroom->id_user,
            'nama_showroom' => 'Showroom Arsip Render',
            'slug' => 'showroom-arsip-' . strtolower($archivedShowroom->id_user),
            'kontak_wa' => '081234567891',
        ]);
        $buyer = $this->makeUser('2');
        $customer = Customer::create([
            'id_customer' => 'CS' . random_int(100, 999),
            'id_user' => $buyer->id_user,
            'alamat' => 'Jl. Render Test',
        ]);
        $produk = $this->makeProduk($showroom);

        $this->actingAs($admin)->get(route('backend.showroom.index'))
            ->assertOk()
            ->assertSee('Hapus Permanen Showroom', false);

        $this->actingAs($admin)->get(route('backend.showroom.index', ['arsip' => 1]))
            ->assertOk()
            ->assertSee('Pulihkan Showroom', false)
            ->assertSee('Hapus Permanen Showroom', false);

        $this->actingAs($admin)->get(route('backend.user.show', $showroom->id_user))
            ->assertOk()
            ->assertSee('Hapus Permanen');

        $this->actingAs($admin)->get(route('backend.customer.show', $customer->id_customer))
            ->assertOk()
            ->assertSee('Hapus Akun Customer');

        $this->actingAs($admin)->get(route('backend.produk.index'))
            ->assertOk()
            ->assertSee('bulkDeleteProdukForm', false)
            ->assertSee('Hapus Terpilih');

        $this->actingAs($admin)->get(route('backend.review.index', ['status' => 'semua']))
            ->assertOk()
            ->assertSee('Hapus Iklan / Unit Motor', false);

        $this->actingAs($admin)->get(route('backend.produk.show', $produk->id_produk))
            ->assertOk()
            ->assertSee('Hapus Permanen');

        $this->actingAs($showroom)->get(route('penjual.showroom.profil'))
            ->assertOk()
            ->assertSee('Hapus Akun Showroom');

        $this->actingAs($buyer)->get(route('customer.akun', $buyer->id_user))
            ->assertOk()
            ->assertSee('Hapus Akun Saya');
    }
}
