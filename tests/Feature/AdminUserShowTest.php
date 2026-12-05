<?php

namespace Tests\Feature;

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
}
