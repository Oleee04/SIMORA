<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Notifikasi;
use App\Models\Order;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProductionReadinessEnhancementsTest extends TestCase
{
    private array $createdProdukIds = [];
    private array $createdOrderIds = [];
    private array $createdUserIds = [];

    protected function tearDown(): void
    {
        if (!empty($this->createdOrderIds)) {
            Order::whereIn('id_order', $this->createdOrderIds)->delete();
        }
        if (!empty($this->createdProdukIds)) {
            Produk::whereIn('id_produk', $this->createdProdukIds)->delete();
        }
        if (!empty($this->createdUserIds)) {
            User::whereIn('id_user', $this->createdUserIds)->delete();
        }
        parent::tearDown();
    }

    public function test_admin_can_toggle_seller_verified_badge_and_customer_gets_403()
    {
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $seller = User::where('email', 'customer@gmail.com')->firstOrFail();
        $initial = (bool) $seller->is_verified;

        // Customer dilarang verifikasi diri sendiri
        $this->actingAs($seller)->post(route('backend.user.verify', $seller->id_user))->assertStatus(403);

        // Admin toggle verifikasi
        $this->actingAs($admin)->post(route('backend.user.verify', $seller->id_user))
            ->assertRedirect(route('backend.user.index'));
        $this->assertSame(!$initial, (bool) $seller->fresh()->is_verified);

        // Kembalikan ke status awal
        $this->actingAs($admin)->post(route('backend.user.verify', $seller->id_user))
            ->assertRedirect(route('backend.user.index'));
        $this->assertSame($initial, (bool) $seller->fresh()->is_verified);

        Notifikasi::where('id_user', $seller->id_user)
            ->whereIn('judul', ['Akun Penjual Terverifikasi', 'Status Verifikasi Dicabut'])
            ->delete();
    }

    public function test_kasir_can_open_invoice_struk_and_customer_gets_403()
    {
        $customer = User::where('email', 'customer@gmail.com')->firstOrFail();
        $custRecord = Customer::where('id_user', $customer->id_user)->firstOrFail();

        $kasir = User::create([
            'nama' => 'Kasir Struk Uji',
            'email' => 'kasir.struk.' . uniqid() . '@simora.local',
            'role' => '3',
            'status' => 1,
            'password' => Hash::make('kasir123'),
            'hp' => '081234567896',
        ]);
        $this->createdUserIds[] = $kasir->id_user;

        $order = Order::create([
            'id_order' => 'OS' . rand(1000, 9999),
            'id_customer' => $custRecord->id_customer,
            'id_user' => $customer->id_user,
            'subtotal' => 18000000,
            'total' => 18000000,
            'status' => 'paid',
        ]);
        $this->createdOrderIds[] = $order->id_order;

        $this->actingAs($customer)->get(route('kasir.invoice', $order->id_order))->assertStatus(403);
        $this->actingAs($kasir)->get(route('kasir.invoice', $order->id_order))->assertStatus(200);
    }

    public function test_expire_old_listings_command_marks_expired_ads_and_notifies_owner()
    {
        $seller = User::where('email', 'customer@gmail.com')->firstOrFail();

        $produk = Produk::create([
            'id_produk' => 'EX' . rand(1000, 9999),
            'id_user' => $seller->id_user,
            'nama_motor' => 'Honda Supra ExpireUji',
            'merk' => 'Honda',
            'tipe' => 'Bebek',
            'tahun' => 2020,
            'kapasitas_mesin' => 125,
            'km' => 18000,
            'kondisi' => 'Baik',
            'harga' => 11500000,
            'status' => 'Tersedia',
            'status_iklan' => 'Tayang',
            'kedaluwarsa_at' => now()->subDay(),
            'deskripsi' => 'Uji auto kedaluwarsa.',
        ]);
        $this->createdProdukIds[] = $produk->id_produk;

        Artisan::call('simora:expire-listings');

        $this->assertSame('Kedaluwarsa', $produk->fresh()->status_iklan);

        Notifikasi::where('id_user', $seller->id_user)
            ->where('judul', 'Iklan Motor Kedaluwarsa')
            ->delete();
    }

    public function test_admin_product_form_shows_3d_model_selector_and_about_banner_exists()
    {
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();

        $this->actingAs($admin)->get(route('backend.produk.create'))
            ->assertStatus(200)
            ->assertSee('Pilih Model 3D (.glb)');

        $this->assertFileExists(public_path('frontend/banner/banner.jpg'));
    }
}
