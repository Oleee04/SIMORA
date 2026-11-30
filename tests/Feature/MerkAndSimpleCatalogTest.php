<?php

namespace Tests\Feature;

use App\Http\Controllers\Marketplace\DisplayModeController;
use App\Models\Merk;
use App\Models\Produk;
use App\Models\User;
use Tests\TestCase;

class MerkAndSimpleCatalogTest extends TestCase
{
    private array $createdProdukIds = [];
    private array $createdMerkIds = [];

    protected function tearDown(): void
    {
        if (!empty($this->createdProdukIds)) {
            Produk::whereIn('id_produk', $this->createdProdukIds)->delete();
        }
        if (!empty($this->createdMerkIds)) {
            Merk::whereIn('id', $this->createdMerkIds)->delete();
        }
        parent::tearDown();
    }

    public function test_default_five_main_brands_exist_and_existing_products_are_backfilled()
    {
        foreach (['Honda', 'Yamaha', 'Suzuki', 'Kawasaki', 'Vespa'] as $nama) {
            $this->assertDatabaseHas('merks', [
                'nama' => $nama,
                'is_utama' => 1,
                'aktif' => 1,
            ]);
        }

        // Tidak ada produk existing yang kehilangan nilai merk
        $this->assertSame(0, Produk::whereNull('merk')->orWhere('merk', '')->count());
    }

    public function test_admin_can_manage_brands_and_customer_is_forbidden()
    {
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $customer = User::where('email', 'customer@gmail.com')->firstOrFail();

        $this->get(route('backend.merk.index'))->assertRedirect(route('login'));
        $this->actingAs($customer)->get(route('backend.merk.index'))->assertStatus(403);

        $namaBaru = 'ApriliaTest' . rand(100, 999);
        $this->actingAs($admin)->post(route('backend.merk.store'), [
            'nama' => $namaBaru,
            'urutan' => 60,
            'aktif' => 1,
        ])->assertRedirect(route('backend.merk.index'));

        $merk = Merk::where('nama', $namaBaru)->first();
        $this->assertNotNull($merk);
        $this->createdMerkIds[] = $merk->id;

        $namaUbah = $namaBaru . 'Upd';
        $this->actingAs($admin)->put(route('backend.merk.update', $merk->id), [
            'nama' => $namaUbah,
            'urutan' => 55,
            'is_utama' => 0,
            'aktif' => 1,
        ])->assertRedirect(route('backend.merk.index'));

        $this->assertDatabaseHas('merks', ['id' => $merk->id, 'nama' => $namaUbah]);

        $this->actingAs($admin)->delete(route('backend.merk.destroy', $merk->id))
            ->assertRedirect(route('backend.merk.index'));
        $this->assertDatabaseMissing('merks', ['id' => $merk->id]);
    }

    public function test_catalog_search_filters_and_sorting_work_accurately()
    {
        $owner = User::where('email', 'customer@gmail.com')->firstOrFail();
        $vespaMerk = Merk::where('nama', 'Vespa')->firstOrFail();
        $benelliMerk = Merk::firstOrCreate(
            ['nama' => 'Benelli'],
            ['slug' => 'benelli', 'is_utama' => false, 'urutan' => 30, 'aktif' => true]
        );

        $p1 = Produk::create([
            'id_produk' => 'T3' . rand(1000, 9999),
            'id_user' => $owner->id_user,
            'nama_motor' => 'Vespa Sprint FilterUji',
            'merk' => 'Vespa',
            'merk_id' => $vespaMerk->id,
            'tipe' => 'Matic',
            'tahun' => 2023,
            'kapasitas_mesin' => 150,
            'km' => 4500,
            'kondisi' => 'sangat baik',
            'status_pajak' => 'Hidup',
            'harga' => 42000000,
            'status' => 'Tersedia',
            'status_iklan' => 'Tayang',
            'kota_penjual' => 'Bandung',
            'latitude' => -6.9175,
            'longitude' => 107.6191,
            'deskripsi' => 'Unit mulus Bandung.',
        ]);
        $this->createdProdukIds[] = $p1->id_produk;

        $p2 = Produk::create([
            'id_produk' => 'T3' . rand(1000, 9999),
            'id_user' => $owner->id_user,
            'nama_motor' => 'Benelli Panarea FilterUji',
            'merk' => 'Benelli',
            'merk_id' => $benelliMerk->id,
            'tipe' => 'Matic',
            'tahun' => 2022,
            'kapasitas_mesin' => 125,
            'km' => 12000,
            'kondisi' => 'Baik',
            'status_pajak' => 'Mati',
            'harga' => 19000000,
            'status' => 'Tersedia',
            'status_iklan' => 'Tayang',
            'kota_penjual' => 'Jakarta Selatan',
            'latitude' => -6.2615,
            'longitude' => 106.8106,
            'deskripsi' => 'Unit Jakarta.',
        ]);
        $this->createdProdukIds[] = $p2->id_produk;

        // Filter kata kunci + pajak hidup + kota
        $res1 = $this->get(route('produk.all', [
            'q' => 'FilterUji',
            'status_pajak' => 'Hidup',
            'kota' => 'Bandung',
        ]));
        $res1->assertStatus(200);
        $res1->assertSee('Vespa Sprint FilterUji');
        $res1->assertDontSee('Benelli Panarea FilterUji');

        // Filter merk=lainnya (selain 5 utama)
        $resLainnya = $this->get(route('produk.all', [
            'q' => 'FilterUji',
            'merk' => 'lainnya',
        ]));
        $resLainnya->assertStatus(200);
        $resLainnya->assertSee('Benelli Panarea FilterUji');
        $resLainnya->assertDontSee('Vespa Sprint FilterUji');

        // Filter jarak 15 km dari Jakarta Selatan (-6.26, 106.81) + urutkan terdekat
        $resJarak = $this->get(route('produk.all', [
            'q' => 'FilterUji',
            'lat' => -6.26,
            'lng' => 106.81,
            'jarak' => 15,
            'sort' => 'terdekat',
        ]));
        $resJarak->assertStatus(200);
        $resJarak->assertSee('Benelli Panarea FilterUji');
        $resJarak->assertDontSee('Vespa Sprint FilterUji');

        // Urutkan termurah
        $resMurah = $this->get(route('produk.all', [
            'q' => 'FilterUji',
            'sort' => 'termurah',
        ]));
        $resMurah->assertStatus(200);
        $resMurah->assertSeeInOrder(['Benelli Panarea FilterUji', 'Vespa Sprint FilterUji']);

        // State kosong saat tidak ada hasil
        $resEmpty = $this->get(route('produk.all', ['q' => 'TidakMungkinAdaMotor99999']));
        $resEmpty->assertStatus(200);
        $resEmpty->assertSee('Motor Tidak Ditemukan');
    }

    public function test_simple_mode_loads_no_3d_assets_and_renders_accessible_cards()
    {
        $response = $this->withSession([DisplayModeController::COOKIE_NAME => 'simple'])
            ->get(route('beranda'));

        $response->assertStatus(200);
        $response->assertSee('ui-mode-simple');
        $response->assertDontSee('virtual-showroom-3d.js');
        $response->assertDontSee('three.min.js');
        $response->assertDontSee('GLTFLoader.js');

        $catalog = $this->withSession([DisplayModeController::COOKIE_NAME => 'simple'])
            ->get(route('produk.all'));
        $catalog->assertStatus(200);
        $catalog->assertSee('Lihat Detail');
        $catalog->assertSee('loading="lazy"', false);
    }
}
