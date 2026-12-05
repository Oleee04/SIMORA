<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Produk;
use App\Models\ShowroomProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserShowTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_can_open_showroom_detail_page(): void
    {
        $admin = User::create([
            'nama' => 'Admin User Detail',
            'email' => 'admin_detail_' . uniqid() . '@simora.test',
            'role' => '0',
            'status' => 1,
            'password' => Hash::make('Password123!'),
            'hp' => '081234567890',
        ]);
        $showroom = User::create([
            'nama' => 'Showroom Detail Test',
            'email' => 'showroom_detail_' . uniqid() . '@simora.test',
            'role' => '4',
            'status' => 1,
            'is_verified' => true,
            'password' => Hash::make('Password123!'),
            'hp' => '081234567891',
        ]);

        ShowroomProfile::create([
            'id_user' => $showroom->id_user,
            'nama_showroom' => 'Showroom Detail Test',
            'slug' => 'showroom-detail-' . strtolower($showroom->id_user) . '-' . uniqid(),
            'kota' => 'Jakarta',
            'alamat' => 'Jl. Test 1',
            'kontak_wa' => '081234567891',
            'saldo_tersedia' => 0,
            'saldo_ditahan' => 0,
        ]);

        $this->actingAs($admin)
            ->get(route('backend.user.show', $showroom->id_user))
            ->assertOk()
            ->assertSee('Detail Pengguna')
            ->assertSee('Showroom Detail Test')
            ->assertSee('Terverifikasi')
            ->assertSee('Profil Showroom');
    }

    public function test_admin_can_archive_showroom_with_order_history_and_delete_unordered_products(): void
    {
        $admin = User::create([
            'nama' => 'Admin Delete Showroom',
            'email' => 'admin_delete_showroom_' . uniqid() . '@simora.test',
            'role' => '0',
            'status' => 1,
            'password' => Hash::make('Password123!'),
            'hp' => '081234567890',
        ]);
        $showroom = User::create([
            'nama' => 'Showroom With Products',
            'email' => 'showroom_with_products_' . uniqid() . '@simora.test',
            'role' => '4',
            'status' => 1,
            'password' => Hash::make('Password123!'),
            'hp' => '081234567891',
        ]);
        ShowroomProfile::create([
            'id_user' => $showroom->id_user,
            'nama_showroom' => $showroom->nama,
            'slug' => 'showroom-products-' . strtolower($showroom->id_user) . '-' . uniqid(),
            'kontak_wa' => $showroom->hp,
        ]);
        $buyer = User::create([
            'nama' => 'Buyer Order History',
            'email' => 'buyer_order_history_' . uniqid() . '@simora.test',
            'role' => '2',
            'status' => 1,
            'password' => Hash::make('Password123!'),
            'hp' => '081234567892',
        ]);
        $customer = Customer::create([
            'id_customer' => 'CS' . random_int(100, 999),
            'id_user' => $buyer->id_user,
            'alamat' => 'Alamat pembeli test',
        ]);
        $product = Produk::create([
            'id_produk' => 'P' . random_int(10000, 99999),
            'id_user' => $showroom->id_user,
            'jenis_iklan' => 'Showroom',
            'nama_penjual' => $showroom->nama,
            'nama_motor' => 'Honda Vario Test',
            'merk' => 'Honda',
            'tahun' => 2023,
            'kapasitas_mesin' => 160,
            'kondisi' => 'Baik',
            'harga' => 22000000,
            'status' => 'Tersedia',
            'status_iklan' => 'Tayang',
        ]);
        $unorderedProduct = Produk::create([
            'id_produk' => 'P' . random_int(10000, 99999),
            'id_user' => $showroom->id_user,
            'jenis_iklan' => 'Showroom',
            'nama_penjual' => $showroom->nama,
            'nama_motor' => 'Honda Beat Unordered Test',
            'merk' => 'Honda',
            'tahun' => 2022,
            'kapasitas_mesin' => 110,
            'kondisi' => 'Baik',
            'harga' => 15000000,
            'status' => 'Tersedia',
            'status_iklan' => 'Tayang',
        ]);
        $order = Order::create([
            'id_order' => 'O' . random_int(10000, 99999),
            'id_customer' => $customer->id_customer,
            'id_user' => $showroom->id_user,
            'subtotal' => 22000000,
            'total' => 22000000,
            'status' => 'completed',
        ]);
        $orderItem = OrderItem::create([
            'id_order' => $order->id_order,
            'id_produk' => $product->id_produk,
            'quantity' => 1,
            'harga' => 22000000,
        ]);

        $this->actingAs($admin)
            ->get(route('backend.showroom.index'))
            ->assertOk()
            ->assertSee('data-confirm-title="Hapus showroom dari daftar aktif?"', false);

        $this->actingAs($admin)
            ->delete(route('backend.user.destroy', $showroom->id_user))
            ->assertRedirect(route('backend.showroom.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('user', [
            'id_user' => $showroom->id_user,
            'status' => 0,
            'is_verified' => 0,
        ]);
        $this->assertDatabaseHas('showroom_profiles', ['id_user' => $showroom->id_user]);
        $this->assertDatabaseHas('produk', ['id_produk' => $product->id_produk]);
        $this->assertDatabaseMissing('produk', ['id_produk' => $unorderedProduct->id_produk]);
        $this->assertSame('Ditolak', $product->fresh()->status_iklan);
        $this->assertFalse($product->fresh()->isVisibleToPublic());
        $this->assertDatabaseHas('order_item', [
            'id_orderItem' => $orderItem->id_orderItem,
            'id_produk' => $product->id_produk,
        ]);
        $this->get(route('penjual.profil', $showroom->id_user))->assertNotFound();
        $this->actingAs($buyer)
            ->get(route('produk.detail', $product->id_produk))
            ->assertNotFound();
        $this->actingAs($admin)
            ->get(route('backend.showroom.index'))
            ->assertOk()
            ->assertDontSee($showroom->id_user);
        $this->get(route('backend.showroom.index', ['arsip' => 1]))
            ->assertOk()
            ->assertSee($showroom->id_user)
            ->assertSee('Diarsipkan');
    }

    public function test_admin_can_permanently_delete_showroom_without_history(): void
    {
        $admin = User::create([
            'nama' => 'Admin Delete Empty Showroom',
            'email' => 'admin_delete_empty_' . uniqid() . '@simora.test',
            'role' => '0',
            'status' => 1,
            'password' => Hash::make('Password123!'),
            'hp' => '081234567890',
        ]);
        $showroom = User::create([
            'nama' => 'Empty Showroom',
            'email' => 'empty_showroom_' . uniqid() . '@simora.test',
            'role' => '4',
            'status' => 1,
            'password' => Hash::make('Password123!'),
            'hp' => '081234567891',
        ]);
        ShowroomProfile::create([
            'id_user' => $showroom->id_user,
            'nama_showroom' => 'Empty Showroom',
            'slug' => 'empty-showroom-' . strtolower($showroom->id_user) . '-' . uniqid(),
            'kontak_wa' => '081234567891',
        ]);
        $product = Produk::create([
            'id_produk' => 'P' . random_int(10000, 99999),
            'id_user' => $showroom->id_user,
            'jenis_iklan' => 'Showroom',
            'nama_penjual' => $showroom->nama,
            'nama_motor' => 'Honda Vario No History',
            'merk' => 'Honda',
            'tahun' => 2023,
            'kapasitas_mesin' => 160,
            'kondisi' => 'Baik',
            'harga' => 22000000,
            'status' => 'Tersedia',
            'status_iklan' => 'Tayang',
        ]);

        $this->actingAs($admin)
            ->delete(route('backend.user.destroy', $showroom->id_user))
            ->assertRedirect(route('backend.showroom.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('user', ['id_user' => $showroom->id_user]);
        $this->assertDatabaseMissing('showroom_profiles', ['id_user' => $showroom->id_user]);
        $this->assertDatabaseMissing('produk', ['id_produk' => $product->id_produk]);
    }
}
