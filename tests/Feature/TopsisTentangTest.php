<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class TopsisTentangTest extends TestCase
{
    public function test_guest_is_redirected_to_login()
    {
        $response = $this->get(route('backend.topsis.tentang'));
        $response->assertRedirect(route('login'));
    }

    public function test_admin_can_access_tentang_topsis()
    {
        $admin = User::where('email', 'admin@gmail.com')->first();
        $this->assertNotNull($admin);

        $response = $this->actingAs($admin)->get(route('backend.topsis.tentang'));
        $response->assertStatus(200);
        $response->assertSee('Tentang SPK Metode TOPSIS');
        $response->assertSee('Hwang (1981)');
        $response->assertSee('Tahun Pembuatan');
        $response->assertSee('Kondisi Motor');
        $response->assertSee('Harga Motor');
        $response->assertSee('Kapasitas Mesin');
        $response->assertSee('Membentuk Matriks Keputusan');
        $response->assertSee('Normalisasi Matriks Keputusan');
        $response->assertSee('Solusi Ideal Positif');
    }
}
