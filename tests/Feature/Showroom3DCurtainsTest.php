<?php

namespace Tests\Feature;

use App\Http\Controllers\Marketplace\DisplayModeController;
use App\Models\Merk;
use App\Models\Produk;
use App\Models\User;
use Tests\TestCase;

class Showroom3DCurtainsTest extends TestCase
{
    private array $createdProdukIds = [];

    protected function tearDown(): void
    {
        if (!empty($this->createdProdukIds)) {
            Produk::whereIn('id_produk', $this->createdProdukIds)->delete();
        }
        parent::tearDown();
    }

    public function test_showroom_brands_api_returns_five_main_curtains_plus_merk_lainnya()
    {
        $response = $this->getJson(route('api.showroom.brands'));
        $response->assertStatus(200);
        $response->assertJsonPath('status', 'success');

        $curtains = collect($response->json('curtains'));
        $labels = $curtains->pluck('label')->all();

        foreach (['Honda', 'Yamaha', 'Suzuki', 'Kawasaki', 'Vespa', 'Merk Lainnya'] as $expected) {
            $this->assertContains($expected, $labels);
        }

        $lainnya = $curtains->firstWhere('key', 'lainnya');
        $this->assertNotNull($lainnya);
        $this->assertTrue($lainnya['is_lainnya']);
        $this->assertIsArray($lainnya['sub_merks']);
    }

    public function test_showroom_motors_api_filters_by_brand_and_sub_brand_and_handles_photo_fallback()
    {
        $owner = User::where('email', 'customer@gmail.com')->firstOrFail();
        $vespa = Merk::where('nama', 'Vespa')->firstOrFail();
        $benelli = Merk::firstOrCreate(
            ['nama' => 'Benelli'],
            ['slug' => 'benelli', 'is_utama' => false, 'urutan' => 30, 'aktif' => true]
        );

        $pVespa = Produk::create([
            'id_produk' => 'S4' . rand(1000, 9999),
            'id_user' => $owner->id_user,
            'nama_motor' => 'Vespa Primavera 3D Uji',
            'merk' => 'Vespa',
            'merk_id' => $vespa->id,
            'tipe' => 'Matic',
            'tahun' => 2023,
            'kapasitas_mesin' => 150,
            'km' => 2500,
            'kondisi' => 'sangat baik',
            'harga' => 45000000,
            'status' => 'Tersedia',
            'status_iklan' => 'Tayang',
            'model_3d' => null,
            'deskripsi' => 'Tanpa model 3D, tampil dengan foto.',
        ]);
        $this->createdProdukIds[] = $pVespa->id_produk;

        $pBenelli = Produk::create([
            'id_produk' => 'S4' . rand(1000, 9999),
            'id_user' => $owner->id_user,
            'nama_motor' => 'Benelli Motobi Lainnya Uji',
            'merk' => 'Benelli',
            'merk_id' => $benelli->id,
            'tipe' => 'Sport',
            'tahun' => 2022,
            'kapasitas_mesin' => 200,
            'km' => 6000,
            'kondisi' => 'Baik',
            'harga' => 27000000,
            'status' => 'Tersedia',
            'status_iklan' => 'Tayang',
            'deskripsi' => 'Sub-merk di bawah Merk Lainnya.',
        ]);
        $this->createdProdukIds[] = $pBenelli->id_produk;

        // Filter merk utama Vespa
        $resVespa = $this->getJson(route('api.showroom.motors', ['merk' => 'Vespa']));
        $resVespa->assertStatus(200);
        $resVespa->assertSee('Vespa Primavera 3D Uji');
        $resVespa->assertDontSee('Benelli Motobi Lainnya Uji');

        $vespaItem = collect($resVespa->json('motors'))->firstWhere('id_produk', $pVespa->id_produk);
        $this->assertNotNull($vespaItem);
        $this->assertFalse($vespaItem['has_3d_model']);
        $this->assertNotEmpty($vespaItem['foto_url']);

        // Filter Merk Lainnya + sub_merk Benelli
        $resLain = $this->getJson(route('api.showroom.motors', ['merk' => 'lainnya', 'sub_merk' => 'Benelli']));
        $resLain->assertStatus(200);
        $resLain->assertSee('Benelli Motobi Lainnya Uji');
        $resLain->assertDontSee('Vespa Primavera 3D Uji');
    }

    public function test_modern_3d_home_renders_lobby_controls_brand_menu_and_pagination()
    {
        $response = $this->withSession([DisplayModeController::COOKIE_NAME => 'modern'])
            ->get(route('beranda'));

        $response->assertStatus(200);
        $response->assertSee('Kembali ke Lobby');
        $response->assertSee('id="vsBrandMenuBar"', false);
        $response->assertSee('Merk Lainnya');
        $response->assertSee('id="vsLoadingIndicator"', false);
        $response->assertSee('Lewati Animasi');
        $response->assertSee('Sebelumnya');
        $response->assertSee('Berikutnya');
        $response->assertSee('Klik tirai / motor');
    }
}
