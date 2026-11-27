<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SecurityAccessControlTest extends TestCase
{
    private array $createdUserIds = [];
    private array $createdCustomerIds = [];
    private array $createdProdukIds = [];
    private array $createdOrderIds = [];

    protected function tearDown(): void
    {
        if (!empty($this->createdOrderIds)) {
            Payment::whereIn('id_order', $this->createdOrderIds)->delete();
            Order::whereIn('id_order', $this->createdOrderIds)->delete();
        }
        if (!empty($this->createdProdukIds)) {
            Produk::whereIn('id_produk', $this->createdProdukIds)->delete();
        }
        if (!empty($this->createdCustomerIds)) {
            Customer::whereIn('id_customer', $this->createdCustomerIds)->delete();
        }
        if (!empty($this->createdUserIds)) {
            User::whereIn('id_user', $this->createdUserIds)->delete();
        }
        parent::tearDown();
    }

    private function createTestProduk(string $ownerId, string $statusIklan = 'Menunggu Review', ?string $deskripsi = null): Produk
    {
        $idProduk = 'PT' . str_pad((string) rand(1000, 9999), 4, '0', STR_PAD_LEFT);
        while (Produk::where('id_produk', $idProduk)->exists()) {
            $idProduk = 'PT' . str_pad((string) rand(1000, 9999), 4, '0', STR_PAD_LEFT);
        }

        $produk = Produk::create([
            'id_produk' => $idProduk,
            'id_user' => $ownerId,
            'nama_penjual' => 'Penjual Uji',
            'kota_penjual' => 'Jakarta Selatan',
            'kontak_penjual' => '081200009999',
            'nama_motor' => 'Honda Vario Uji ' . $idProduk,
            'merk' => 'Honda',
            'tipe' => 'Matic',
            'tahun' => 2023,
            'kapasitas_mesin' => 160,
            'km' => 3500,
            'kondisi' => 'sangat baik',
            'harga' => 22000000,
            'status' => 'Tersedia',
            'status_iklan' => $statusIklan,
            'deskripsi' => $deskripsi ?? 'Motor terawat, surat lengkap.',
        ]);

        $this->createdProdukIds[] = $produk->id_produk;

        return $produk;
    }

    public function test_guest_cannot_access_backend_or_protected_routes()
    {
        $this->get(route('backend.beranda'))->assertRedirect(route('login'));
        $this->get(route('backend.produk.index'))->assertRedirect(route('login'));
        $this->get(route('backend.user.index'))->assertRedirect(route('login'));
        $this->get(route('backend.customer.index'))->assertRedirect(route('login'));
        $this->get(route('backend.produk.export.excel'))->assertRedirect(route('login'));
        $this->get(route('backend.pesanan.index'))->assertRedirect(route('login'));
        $this->get(route('jual.motor'))->assertRedirect(route('login'));
    }

    public function test_customer_gets_403_on_all_backend_routes()
    {
        $customer = User::where('email', 'customer@gmail.com')->firstOrFail();
        $otherUser = User::where('email', 'costumer321@gmail.com')->firstOrFail();

        $this->actingAs($customer)->get(route('backend.beranda'))->assertStatus(403);
        $this->actingAs($customer)->get(route('backend.produk.index'))->assertStatus(403);
        $this->actingAs($customer)->get(route('backend.user.index'))->assertStatus(403);
        $this->actingAs($customer)->get(route('backend.customer.index'))->assertStatus(403);
        $this->actingAs($customer)->get(route('backend.produk.export.excel'))->assertStatus(403);
        $this->actingAs($customer)->get(route('backend.pesanan.index'))->assertStatus(403);
        $this->actingAs($customer)->put(route('backend.user.update', $otherUser->id_user), [
            'nama' => 'Hack',
            'role' => '1',
            'status' => '1',
            'hp' => '081234567890',
        ])->assertStatus(403);
    }

    public function test_customer_cannot_view_or_modify_another_customers_account()
    {
        $customer1 = User::where('email', 'customer@gmail.com')->firstOrFail();
        $customer2 = User::where('email', 'costumer321@gmail.com')->firstOrFail();
        $originalName = $customer2->nama;

        $this->actingAs($customer1)
            ->get(route('customer.akun', ['id_user' => $customer2->id_user]))
            ->assertStatus(403);

        $this->actingAs($customer1)
            ->put(route('customer.updateakun', ['id_user' => $customer2->id_user]), [
                'nama' => 'Nama Diubah Orang Lain',
                'email' => $customer2->email,
                'hp' => '081234567899',
                'alamat' => 'Alamat Palsu',
                'kode_pos' => '12345',
            ])
            ->assertStatus(403);

        $customer2->refresh();
        $this->assertSame($originalName, $customer2->nama);
    }

    public function test_customer_cannot_access_or_modify_another_customers_order()
    {
        $customer1 = User::where('email', 'customer@gmail.com')->firstOrFail();
        $customer2 = User::where('email', 'costumer321@gmail.com')->firstOrFail();
        $cust2Record = Customer::where('id_user', $customer2->id_user)->firstOrFail();

        $idOrder = 'OT' . str_pad((string) rand(1000, 9999), 4, '0', STR_PAD_LEFT);
        $order = Order::create([
            'id_order' => $idOrder,
            'id_customer' => $cust2Record->id_customer,
            'id_user' => $customer2->id_user,
            'subtotal' => 15000000,
            'total' => 15000000,
            'status' => 'pending',
        ]);
        $this->createdOrderIds[] = $order->id_order;

        Payment::create([
            'id_order' => $order->id_order,
            'metode' => 'midtrans',
            'status' => 'pending',
            'no_invoice' => $order->id_order,
        ]);

        $this->actingAs($customer1)->get(route('order.detail', $order->id_order))->assertStatus(403);
        $this->actingAs($customer1)->get(route('order.invoice', $order->id_order))->assertStatus(403);
        $this->actingAs($customer1)->post(route('order.updatePaymentMethod', $order->id_order), [
            'metode' => 'tunai',
        ])->assertStatus(403);
        $this->actingAs($customer1)->post(route('order.forcePaid', $order->id_order))->assertStatus(403);
    }

    public function test_role_cannot_be_escalated_via_register_or_profile_update_forms()
    {
        $email = 'uji.role.' . uniqid() . '@example.com';

        $response = $this->post(route('customer.register'), [
            'nama' => 'Pengguna Uji Role',
            'email' => $email,
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => '1', // Mencoba menyisipkan role SuperAdmin
            'status' => 1,
        ]);
        $response->assertRedirect(route('login'));

        $user = User::where('email', $email)->firstOrFail();
        $this->createdUserIds[] = $user->id_user;
        $cust = Customer::where('id_user', $user->id_user)->first();
        if ($cust) {
            $this->createdCustomerIds[] = $cust->id_customer;
        }

        $this->assertSame('2', (string) $user->role);

        // Mencoba mengubah role melalui form update akun customer
        $this->actingAs($user)
            ->put(route('customer.updateakun', ['id_user' => $user->id_user]), [
                'nama' => 'Pengguna Uji Role Updated',
                'email' => $email,
                'hp' => '081234567890',
                'alamat' => 'Jl. Uji Keamanan No. 1',
                'kode_pos' => '10310',
                'role' => '1',
            ])
            ->assertRedirect(route('customer.akun', ['id_user' => $user->id_user]));

        $user->refresh();
        $this->assertSame('2', (string) $user->role);
    }

    public function test_admin_can_access_backend_and_approve_or_reject_pending_listing()
    {
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $customer = User::where('email', 'customer@gmail.com')->firstOrFail();

        $this->actingAs($admin)->get(route('backend.beranda'))->assertStatus(200);
        $this->actingAs($admin)->get(route('backend.produk.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('backend.customer.index'))->assertStatus(200);

        // Buat 2 iklan berstatus Menunggu Review
        $produkToApprove = $this->createTestProduk($customer->id_user, 'Menunggu Review');
        $produkToReject = $this->createTestProduk($customer->id_user, 'Menunggu Review');

        // Tamu tidak boleh melihat detail iklan yang masih Menunggu Review
        auth()->logout();
        $this->get(route('produk.detail', $produkToApprove->id_produk))->assertStatus(404);

        // Admin menyetujui iklan pertama
        $this->actingAs($admin)
            ->post(route('backend.produk.approve', $produkToApprove->id_produk))
            ->assertRedirect(route('backend.produk.index'));

        $produkToApprove->refresh();
        $this->assertSame('Tayang', $produkToApprove->status_iklan);
        $this->assertSame($admin->id_user, $produkToApprove->reviewed_by);

        // Setelah disetujui, tamu bisa melihat detail
        auth()->logout();
        $this->get(route('produk.detail', $produkToApprove->id_produk))->assertStatus(200);

        // Admin menolak iklan kedua
        $this->actingAs($admin)
            ->post(route('backend.produk.reject', $produkToReject->id_produk), [
                'alasan_tolak' => 'Foto buram.',
            ])
            ->assertRedirect(route('backend.produk.index'));

        $produkToReject->refresh();
        $this->assertSame('Ditolak', $produkToReject->status_iklan);
        $this->assertSame('Foto buram.', $produkToReject->alasan_tolak);

        // Iklan yang ditolak tetap tidak bisa diakses tamu
        auth()->logout();
        $this->get(route('produk.detail', $produkToReject->id_produk))->assertStatus(404);
    }

    public function test_legacy_seller_contact_in_description_is_stripped_from_public_detail_page()
    {
        $customer = User::where('email', 'customer@gmail.com')->firstOrFail();
        $legacyPhone = '089911223344';
        $produk = $this->createTestProduk(
            $customer->id_user,
            'Tayang',
            "Motor mulus siap pakai.\n\nMitra Penjual: Budi | Lokasi: Bekasi | Kontak: {$legacyPhone}"
        );

        $response = $this->get(route('produk.detail', $produk->id_produk));
        $response->assertStatus(200);
        $response->assertSee('Motor mulus siap pakai.');
        $response->assertDontSee($legacyPhone);
    }

    public function test_regular_admin_cannot_escalate_user_to_superadmin()
    {
        $regularAdmin = User::where('role', '0')->firstOrFail();
        $customer = User::where('email', 'customer@gmail.com')->firstOrFail();

        $this->actingAs($regularAdmin)
            ->put(route('backend.user.update', $customer->id_user), [
                'nama' => $customer->nama,
                'email' => $customer->email,
                'role' => '1',
                'status' => '1',
                'hp' => $customer->hp ?? '081234567890',
            ])
            ->assertStatus(403);

        $customer->refresh();
        $this->assertSame('2', (string) $customer->role);
    }
}
