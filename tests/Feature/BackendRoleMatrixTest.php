<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Laporan;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class BackendRoleMatrixTest extends TestCase
{
    use DatabaseTransactions;

    private function makeUser(string $role, string $suffix): User
    {
        return User::create([
            'id_user' => 'RM' . str_pad($suffix, 3, '0', STR_PAD_LEFT),
            'nama' => 'Role Matrix ' . $suffix,
            'email' => "role_matrix_{$suffix}@simora.test",
            'password' => bcrypt('Secret#123'),
            'role' => $role,
            'status' => 1,
            'hp' => '081234567890',
        ]);
    }

    public function test_superadmin_can_access_all_backend_and_kasir_modules(): void
    {
        $superAdmin = $this->makeUser('1', '901');

        $routes = [
            route('backend.beranda'),
            route('backend.profil'),
            route('backend.produk.index'),
            route('backend.review.index'),
            route('backend.merk.index'),
            route('backend.laporan_pengguna.index'),
            route('backend.customer.index'),
            route('backend.pesanan.index'),
            route('backend.laporan.penjualan'),
            route('backend.topsis.index'),
            route('backend.topsis.kriteria'),
            route('backend.topsis.manual'),
            route('backend.user.index'),
            route('backend.laporan.formuser'),
            route('kasir.index'),
        ];

        foreach ($routes as $url) {
            $this->actingAs($superAdmin)->get($url)->assertStatus(200);
        }
    }

    public function test_admin_can_operate_backend_review_and_moderation_but_cannot_access_user_management(): void
    {
        $admin = $this->makeUser('0', '902');
        $seller = $this->makeUser('2', '903');
        $reporter = $this->makeUser('2', '904');
        $superAdmin = $this->makeUser('1', '905');

        // Akses operasional backend diizinkan
        foreach ([
            route('backend.beranda'),
            route('backend.produk.index', ['q' => 'Honda', 'status_iklan' => 'Tayang']),
            route('backend.review.index'),
            route('backend.merk.index'),
            route('backend.laporan_pengguna.index'),
            route('backend.customer.index'),
            route('backend.pesanan.index'),
            route('backend.laporan.penjualan'),
            route('backend.topsis.index'),
            route('backend.topsis.kriteria'),
            route('kasir.index'),
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertStatus(200);
        }

        // Kelola akun & laporan user khusus Super Admin
        $this->actingAs($admin)->get(route('backend.user.index'))->assertStatus(403);
        $this->actingAs($admin)->get(route('backend.laporan.formuser'))->assertStatus(403);

        // Review iklan: tolak wajib alasan >= 5 karakter
        $pendingAd = Produk::create([
            'id_produk' => 'TRV901',
            'id_user' => $seller->id_user,
            'jenis_iklan' => 'Jual Sendiri',
            'nama_motor' => 'Honda Beat Uji Review',
            'merk' => 'Honda',
            'tipe' => 'Matic',
            'tahun' => 2021,
            'kapasitas_mesin' => 110,
            'kondisi' => 'Baik',
            'harga' => 13000000,
            'status' => 'Tersedia',
            'status_iklan' => 'Menunggu Review',
        ]);

        $this->actingAs($admin)
            ->post(route('backend.produk.reject', $pendingAd->id_produk), ['alasan_tolak' => 'abc'])
            ->assertSessionHasErrors('alasan_tolak');

        $this->actingAs($admin)
            ->post(route('backend.produk.reject', $pendingAd->id_produk), ['alasan_tolak' => 'Foto STNK buram dan tidak terbaca.'])
            ->assertRedirect();

        $pendingAd->refresh();
        $this->assertSame('Ditolak', $pendingAd->status_iklan);
        $this->assertSame('Foto STNK buram dan tidak terbaca.', $pendingAd->alasan_tolak);

        // Approve iklan -> Tayang
        $this->actingAs($admin)
            ->post(route('backend.produk.approve', $pendingAd->id_produk))
            ->assertRedirect();
        $this->assertSame('Tayang', $pendingAd->fresh()->status_iklan);

        // Moderasi laporan: sembunyikan iklan & blokir akun penjual
        $laporan = Laporan::create([
            'pelapor_id' => $reporter->id_user,
            'target_tipe' => 'iklan',
            'target_id' => $pendingAd->id_produk,
            'alasan' => 'Indikasi penipuan harga',
            'status' => 'baru',
        ]);

        $this->actingAs($admin)
            ->post(route('backend.laporan_pengguna.hide_ad', $laporan->id))
            ->assertRedirect();
        $this->assertSame('Ditolak', $pendingAd->fresh()->status_iklan);
        $this->assertSame('selesai', $laporan->fresh()->status);

        $this->actingAs($admin)
            ->post(route('backend.laporan_pengguna.block_user', $laporan->id))
            ->assertRedirect();
        $this->assertEquals(0, (int) $seller->fresh()->status);

        // Proteksi: Admin tidak boleh memblokir akun Super Admin
        $laporanAdmin = Laporan::create([
            'pelapor_id' => $reporter->id_user,
            'target_tipe' => 'penjual',
            'target_id' => $superAdmin->id_user,
            'alasan' => 'Uji proteksi akun admin',
            'status' => 'baru',
        ]);
        $this->actingAs($admin)
            ->post(route('backend.laporan_pengguna.block_user', $laporanAdmin->id))
            ->assertSessionHas('error');
        $this->assertEquals(1, (int) $superAdmin->fresh()->status);
    }

    public function test_kasir_restricted_to_kasir_and_showroom_units_only(): void
    {
        $kasir = $this->makeUser('3', '906');
        $buyer = $this->makeUser('2', '907');

        foreach ([
            route('backend.beranda'),
            route('backend.produk.index'),
            route('backend.review.index'),
            route('backend.merk.index'),
            route('backend.laporan_pengguna.index'),
            route('backend.customer.index'),
            route('backend.pesanan.index'),
            route('backend.laporan.penjualan'),
            route('backend.topsis.index'),
            route('backend.user.index'),
        ] as $url) {
            $this->actingAs($kasir)->get($url)->assertStatus(403);
        }

        $customer = Customer::create([
            'id_customer' => 'CS907',
            'id_user' => $buyer->id_user,
        ]);

        $showroomMotor = Produk::create([
            'id_produk' => 'TSH907',
            'id_user' => $kasir->id_user,
            'jenis_iklan' => 'Showroom',
            'nama_motor' => 'Yamaha NMAX Showroom Uji',
            'merk' => 'Yamaha',
            'tipe' => 'Matic',
            'tahun' => 2023,
            'kapasitas_mesin' => 155,
            'kondisi' => 'Sangat Baik',
            'harga' => 28500000,
            'status' => 'Tersedia',
            'status_iklan' => 'Tayang',
        ]);

        $orderShowroom = Order::create([
            'id_order' => 'ORD907',
            'id_customer' => $customer->id_customer,
            'id_user' => $buyer->id_user,
            'subtotal' => 28500000,
            'total' => 28500000,
            'status' => 'pending',
        ]);

        OrderItem::create([
            'id_order' => $orderShowroom->id_order,
            'id_produk' => $showroomMotor->id_produk,
            'harga' => 28500000,
            'quantity' => 1,
        ]);

        $this->actingAs($kasir)->get(route('kasir.index'))->assertStatus(200);
        $this->actingAs($kasir)->post(route('kasir.proses', $orderShowroom->id_order), [
            'status' => 'paid',
            'metode' => 'tunai',
        ])->assertRedirect(route('kasir.index'));

        $this->assertSame('paid', $orderShowroom->fresh()->status);
        $this->actingAs($kasir)->get(route('kasir.invoice', $orderShowroom->id_order))->assertStatus(200);
    }

    public function test_mitra_showroom_and_customer_use_frontend_only_and_cannot_enter_backend_or_kasir(): void
    {
        $mitra = $this->makeUser('4', '908');
        $customer = $this->makeUser('2', '909');

        foreach ([$mitra, $customer] as $user) {
            $this->actingAs($user)->get(route('backend.beranda'))->assertStatus(403);
            $this->actingAs($user)->get(route('backend.review.index'))->assertStatus(403);
            $this->actingAs($user)->get(route('backend.topsis.index'))->assertStatus(403);
            $this->actingAs($user)->get(route('backend.user.index'))->assertStatus(403);
            $this->actingAs($user)->get(route('kasir.index'))->assertStatus(403);

            // Boleh jual motor & kelola iklan sendiri di frontend
            $this->actingAs($user)->get(route('jual.motor'))->assertStatus(200);
            $this->actingAs($user)->get(route('iklan.saya.index'))->assertStatus(200);
        }

        // Kepemilikan data: Mitra tidak boleh mengedit iklan milik Customer
        $iklanCustomer = Produk::create([
            'id_produk' => 'TCU909',
            'id_user' => $customer->id_user,
            'jenis_iklan' => 'Jual Sendiri',
            'nama_motor' => 'Honda PCX Milik Customer',
            'merk' => 'Honda',
            'tipe' => 'Matic',
            'tahun' => 2022,
            'kapasitas_mesin' => 160,
            'kondisi' => 'Baik',
            'harga' => 27000000,
            'status' => 'Tersedia',
            'status_iklan' => 'Tayang',
        ]);

        $this->actingAs($mitra)
            ->get(route('iklan.saya.edit', $iklanCustomer->id_produk))
            ->assertStatus(403);
    }
}
