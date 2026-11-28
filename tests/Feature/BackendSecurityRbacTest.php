<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class BackendSecurityRbacTest extends TestCase
{
    use DatabaseTransactions;

    private function makeUser(string $role, string $suffix): User
    {
        return User::create([
            'id_user' => 'UT' . str_pad($suffix, 3, '0', STR_PAD_LEFT),
            'nama' => 'Test User ' . $suffix,
            'email' => "rbac_test_{$suffix}@simora.test",
            'password' => bcrypt('Secret#123'),
            'role' => $role,
            'status' => 1,
            'hp' => '081234567890',
        ]);
    }

    public function test_guest_redirected_from_backend_and_kasir(): void
    {
        $this->get(route('backend.beranda'))->assertRedirect(route('login'));
        $this->get(route('backend.user.index'))->assertRedirect(route('login'));
        $this->get(route('backend.profil'))->assertRedirect(route('login'));
        $this->get(route('kasir.index'))->assertRedirect(route('login'));
    }

    public function test_customer_kasir_and_mitra_are_forbidden_from_backend(): void
    {
        $customer = $this->makeUser('2', '801');
        $kasir = $this->makeUser('3', '802');
        $mitra = $this->makeUser('4', '803');

        foreach ([$customer, $kasir, $mitra] as $user) {
            $this->actingAs($user)->get(route('backend.beranda'))->assertStatus(403);
            $this->actingAs($user)->get(route('backend.produk.index'))->assertStatus(403);
            $this->actingAs($user)->get(route('backend.user.index'))->assertStatus(403);
            $this->actingAs($user)->get(route('backend.profil'))->assertStatus(403);
        }
    }

    public function test_admin_can_access_backend_and_profil_but_cannot_manage_users_or_escalate_role(): void
    {
        $admin = $this->makeUser('0', '804');

        $this->actingAs($admin)->get(route('backend.beranda'))->assertStatus(200);
        $this->actingAs($admin)->get(route('backend.profil'))->assertStatus(200);

        // Kelola akun & role khusus Super Admin
        $this->actingAs($admin)->get(route('backend.user.index'))->assertStatus(403);
        $this->actingAs($admin)->get(route('backend.user.create'))->assertStatus(403);

        // Coba ubah role sendiri via form profil -> harus tetap role '0' (Admin)
        $this->actingAs($admin)->put(route('backend.profil.update'), [
            'nama' => 'Admin Updated',
            'email' => $admin->email,
            'hp' => '081234567899',
            'role' => '1',
            'status' => 0,
        ])->assertRedirect(route('backend.profil'));

        $admin->refresh();
        $this->assertSame('0', (string) $admin->role);
        $this->assertEquals(1, (int) $admin->status);
        $this->assertSame('Admin Updated', $admin->nama);
    }

    public function test_superadmin_can_access_user_management_but_cannot_delete_self(): void
    {
        $superAdmin = $this->makeUser('1', '805');

        $this->actingAs($superAdmin)->get(route('backend.user.index'))->assertStatus(200);

        $this->actingAs($superAdmin)
            ->delete(route('backend.user.destroy', $superAdmin->id_user))
            ->assertRedirect(route('backend.user.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('user', ['id_user' => $superAdmin->id_user]);
    }

    public function test_kasir_can_access_kasir_but_cannot_process_jual_sendiri_order(): void
    {
        $kasir = $this->makeUser('3', '806');
        $buyer = $this->makeUser('2', '807');

        $customer = Customer::create([
            'id_customer' => 'CS807',
            'id_user' => $buyer->id_user,
        ]);

        $produkJualSendiri = Produk::create([
            'id_produk' => 'TJS807',
            'id_user' => $buyer->id_user,
            'jenis_iklan' => 'Jual Sendiri',
            'nama_motor' => 'Honda Beat Jual Sendiri',
            'merk' => 'Honda',
            'tipe' => 'Matic',
            'tahun' => 2022,
            'kapasitas_mesin' => 110,
            'kondisi' => 'Baik',
            'harga' => 12500000,
            'status' => 'Tersedia',
            'status_iklan' => 'Tayang',
            'nomor_rangka' => 'MH1SECRETFRAME999',
            'dokumen_surat' => 'dokumen-kendaraan/rahasia.pdf',
        ]);

        $order = Order::create([
            'id_order' => 'ORD807',
            'id_customer' => $customer->id_customer,
            'id_user' => $buyer->id_user,
            'subtotal' => 12500000,
            'total' => 12500000,
            'status' => 'pending',
        ]);

        OrderItem::create([
            'id_order' => $order->id_order,
            'id_produk' => $produkJualSendiri->id_produk,
            'harga' => 12500000,
            'quantity' => 1,
        ]);

        // Kasir boleh buka halaman kasir
        $this->actingAs($kasir)->get(route('kasir.index'))->assertStatus(200);

        // Tetapi tidak boleh memproses atau cetak struk pesanan unit Jual Sendiri
        $this->actingAs($kasir)->post(route('kasir.proses', $order->id_order), [
            'status' => 'paid',
            'metode' => 'tunai',
        ])->assertStatus(403);

        $this->actingAs($kasir)->get(route('kasir.invoice', $order->id_order))->assertStatus(403);

        // Nomor rangka & dokumen surat tidak boleh bocor ke API publik showroom
        $apiResp = $this->getJson(route('api.showroom.motors', ['merk' => 'Honda']));
        $apiResp->assertStatus(200);
        $this->assertStringNotContainsString('MH1SECRETFRAME999', $apiResp->getContent());
        $this->assertStringNotContainsString('dokumen-kendaraan/rahasia.pdf', $apiResp->getContent());

        // Customer tidak boleh mengunduh dokumen surat via rute backend
        $this->actingAs($buyer)->get(route('backend.produk.dokumen', $produkJualSendiri->id_produk))->assertStatus(403);
    }
}
