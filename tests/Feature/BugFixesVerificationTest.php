<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class BugFixesVerificationTest extends TestCase
{
    public function test_admin_cetak_user_and_cetak_produk_work_without_sql_or_404_header_errors()
    {
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();

        $resUser = $this->actingAs($admin)->post(route('backend.laporan.cetakuser'), [
            'tanggal_awal' => '2020-01-01',
            'tanggal_akhir' => now()->addDay()->toDateString(),
        ]);
        $resUser->assertStatus(200);
        $resUser->assertDontSee('images/header.png');

        $resProduk = $this->actingAs($admin)->post(route('backend.laporan.cetakproduk'), [
            'tanggal_awal' => '2020-01-01',
            'tanggal_akhir' => now()->addDay()->toDateString(),
        ]);
        $resProduk->assertStatus(200);
        $resProduk->assertDontSee('images/header.png');
    }

    public function test_backend_pesanan_proses_selesai_and_formorderproses_return_200()
    {
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();

        $this->actingAs($admin)->get(route('pesanan.proses'))->assertStatus(200);
        $this->actingAs($admin)->get(route('pesanan.selesai'))->assertStatus(200);
        $this->actingAs($admin)->get(route('backend.laporan.formorderproses'))->assertStatus(200);
    }
}
