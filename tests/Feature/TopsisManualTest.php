<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class TopsisManualTest extends TestCase
{
    public function test_guest_cannot_access_manual_topsis()
    {
        $response = $this->get(route('backend.topsis.manual'));
        $response->assertRedirect(route('login'));
    }

    public function test_admin_can_access_manual_topsis_page()
    {
        $admin = User::where('email', 'admin@gmail.com')->first();
        $this->assertNotNull($admin);

        $response = $this->actingAs($admin)->get(route('backend.topsis.manual'));
        $response->assertStatus(200);
        $response->assertSee('Hitung Manual SPK TOPSIS');
        $response->assertSee('Form Input Alternatif Motor');
        $response->assertSee('Muat dari Stok Motor SIMORA');
    }

    public function test_admin_can_calculate_topsis_manually()
    {
        $admin = User::where('email', 'admin@gmail.com')->first();

        $postData = [
            'alternatif' => [
                [
                    'nama_motor' => 'Honda Vario 125 CBS ISS',
                    'tahun' => 2022,
                    'kondisi' => 'Sangat Baik',
                    'harga' => 17500000,
                    'kapasitas' => 125,
                ],
                [
                    'nama_motor' => 'Yamaha NMAX 155 Connected',
                    'tahun' => 2021,
                    'kondisi' => 'Baik',
                    'harga' => 24500000,
                    'kapasitas' => 155,
                ],
                [
                    'nama_motor' => 'Honda BeAT Street eSP',
                    'tahun' => 2020,
                    'kondisi' => 'Baik',
                    'harga' => 14200000,
                    'kapasitas' => 110,
                ],
            ],
        ];

        $response = $this->actingAs($admin)->post(route('backend.topsis.prosesManual'), $postData);
        $response->assertRedirect(route('backend.topsis.manual'));
        $this->assertNotNull(session('hasil_topsis_manual'));

        // Follow redirect and check result view
        $viewResponse = $this->actingAs($admin)->get(route('backend.topsis.manual'));
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee('Hasil Analisis', false);
        $viewResponse->assertSee('Ranking Rekomendasi TOPSIS', false);
        $viewResponse->assertSee('REKOMENDASI UTAMA');
        $viewResponse->assertSee('Matriks Keputusan (X)', false);
        $viewResponse->assertSee('Normalisasi (R)', false);
        $viewResponse->assertSee('Terbobot (Y)', false);
        $viewResponse->assertSee('Solusi Ideal (A+ / A-)', false);
    }

    public function test_manual_calculation_fails_with_insufficient_alternatives()
    {
        $admin = User::where('email', 'admin@gmail.com')->first();

        $postData = [
            'alternatif' => [
                [
                    'nama_motor' => 'Single Motor',
                    'tahun' => 2022,
                    'kondisi' => 'Baik',
                    'harga' => 15000000,
                    'kapasitas' => 125,
                ],
            ],
        ];

        $response = $this->actingAs($admin)->post(route('backend.topsis.prosesManual'), $postData);
        $response->assertRedirect(route('backend.topsis.manual'));
        $response->assertSessionHas('error');
    }

    public function test_reset_manual_calculation()
    {
        $admin = User::where('email', 'admin@gmail.com')->first();

        // Put dummy session
        session(['hasil_topsis_manual' => ['test']]);

        $response = $this->actingAs($admin)->post(route('backend.topsis.resetManual'));
        $response->assertRedirect(route('backend.topsis.manual'));
        $this->assertNull(session('hasil_topsis_manual'));
    }
}
