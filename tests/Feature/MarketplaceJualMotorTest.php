<?php

namespace Tests\Feature;

use App\Models\Produk;
use Tests\TestCase;

class MarketplaceJualMotorTest extends TestCase
{
    public function test_can_view_jual_motor_page()
    {
        $response = $this->get(route('jual.motor'));
        $response->assertStatus(200);
        $response->assertSee('Jual Motor Bekas Anda di');
        $response->assertSee('SIMORA');
        $response->assertSee('Verified Dealer Partner');
    }

    public function test_can_submit_motor_to_marketplace()
    {
        $data = [
            'nama_penjual' => 'Mitra Showroom Menteng',
            'no_wa' => '081298765432',
            'kota' => 'Jakarta Selatan',
            'nama_motor' => 'Yamaha XMAX 250 Connected',
            'merk' => 'Yamaha',
            'tipe' => 'Matic',
            'tahun' => 2023,
            'kapasitas_mesin' => 250,
            'km' => 6000,
            'kondisi' => 'Sangat Baik',
            'harga' => 58000000,
            'deskripsi' => 'Pajak hidup panjang, surat lengkap satu tangan dari baru.',
        ];

        $response = $this->post(route('jual.motor.proses'), $data);
        $response->assertRedirect(route('jual.motor'));
        $response->assertSessionHas('success_submission');

        // Check product exists in database
        $this->assertDatabaseHas('produk', [
            'nama_motor' => 'Yamaha XMAX 250 Connected',
            'merk' => 'Yamaha',
            'harga' => 58000000,
        ]);
    }
}
