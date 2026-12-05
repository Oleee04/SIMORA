<?php

namespace Tests\Feature;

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

    public function test_admin_cannot_delete_showroom_while_it_has_products(): void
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
        $product = Produk::create([
            'id_produk' => 'P' . random_int(10000, 99999),
            'id_user' => $showroom->id_user,
            'jenis_iklan' => 'Showroom',
            'nama_motor' => 'Honda Vario Test',
            'merk' => 'Honda',
            'tahun' => 2023,
            'kapasitas_mesin' => 160,
            'kondisi' => 'Baik',
            'harga' => 22000000,
            'status' => 'Tersedia',
        ]);

        $this->actingAs($admin)
            ->delete(route('backend.user.destroy', $showroom->id_user))
            ->assertRedirect(route('backend.showroom.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('user', ['id_user' => $showroom->id_user]);
        $this->assertDatabaseHas('produk', ['id_produk' => $product->id_produk]);
    }

    public function test_admin_can_delete_empty_showroom_and_its_profile(): void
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

        $this->actingAs($admin)
            ->delete(route('backend.user.destroy', $showroom->id_user))
            ->assertRedirect(route('backend.showroom.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('user', ['id_user' => $showroom->id_user]);
        $this->assertDatabaseMissing('showroom_profiles', ['id_user' => $showroom->id_user]);
    }
}
