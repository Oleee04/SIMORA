<?php

namespace Tests\Feature;

use App\Models\Merk;
use App\Models\Produk;
use App\Models\ShowroomProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PenjualProdukSaveTest extends TestCase
{
    use DatabaseTransactions;

    private array $createdFiles = [];

    protected function tearDown(): void
    {
        foreach ($this->createdFiles as $path) {
            if (is_file($path)) {
                @unlink($path);
            }
        }
        parent::tearDown();
    }

    private function makeVerifiedSeller(): User
    {
        $seller = User::create([
            'nama' => 'SICEPAT Showroom ' . uniqid(),
            'email' => 'sicepat_' . uniqid() . '@simora.test',
            'role' => '4',
            'status' => 1,
            'is_verified' => true,
            'hp' => '081234567890',
            'password' => Hash::make('Password123!'),
        ]);

        ShowroomProfile::create([
            'id_user' => $seller->id_user,
            'nama_showroom' => $seller->nama,
            'slug' => 'sicepat-' . strtolower($seller->id_user) . '-' . uniqid(),
            'kota' => 'Jakarta Selatan',
            'alamat' => 'Jl. Test No. 1',
            'kontak_wa' => '081234567890',
            'saldo_tersedia' => 0,
            'saldo_ditahan' => 0,
        ]);

        Merk::firstOrCreate(
            ['nama' => 'Vespa'],
            ['slug' => 'vespa', 'is_utama' => true, 'urutan' => 5, 'aktif' => true]
        );

        return $seller;
    }

    private function makeTempImageFile(string $format, string $downloadName): UploadedFile
    {
        $tmp = tempnam(sys_get_temp_dir(), 'simora_img_');
        $img = imagecreatetruecolor(120, 90);
        $red = imagecolorallocate($img, 220, 38, 38);
        imagefill($img, 0, 0, $red);

        if ($format === 'png') {
            imagepng($img, $tmp);
        } elseif ($format === 'webp' && function_exists('imagewebp')) {
            imagewebp($img, $tmp);
        } else {
            imagejpeg($img, $tmp, 90);
        }
        imagedestroy($img);

        $this->createdFiles[] = $tmp;
        $mime = match ($format) {
            'png' => 'image/png',
            'webp' => 'image/webp',
            default => 'image/jpeg',
        };

        return new UploadedFile($tmp, $downloadName, $mime, null, true);
    }

    private function makeShowroomProduct(User $seller, string $name, ?string $foto, string $status = 'Draft', int $km = 0): Produk
    {
        do {
            $idProduk = 'T' . random_int(10000, 99999);
        } while (Produk::where('id_produk', $idProduk)->exists());

        return Produk::create([
            'id_produk' => $idProduk,
            'id_user' => $seller->id_user,
            'jenis_iklan' => 'Showroom',
            'nama_motor' => $name,
            'merk' => 'Vespa',
            'model_motor' => 'Sprint 150',
            'tahun' => 2023,
            'kapasitas_mesin' => 150,
            'km' => $km,
            'kondisi' => 'Sangat Baik',
            'harga' => 58000000,
            'stok' => 1,
            'status' => 'Tersedia',
            'status_iklan' => $status,
            'foto' => $foto,
        ]);
    }

    public function test_seller_can_store_product_with_high_price_and_omitted_optional_fields(): void
    {
        $seller = $this->makeVerifiedSeller();
        $namaMotor = 'Vespa Sprint 150 Merah ' . uniqid();

        $response = $this->actingAs($seller)->post(route('penjual.produk.store'), [
            'merk' => 'Vespa',
            'model_motor' => 'Sprint 150',
            'nama_motor' => $namaMotor,
            'tahun' => 2026,
            'km' => 0,
            'kapasitas_mesin' => 150,
            'transmisi' => 'Otomatis',
            'warna' => 'Merah',
            'kondisi' => 'sangat baik',
            'kota' => 'Jakarta Selatan',
            'harga' => 125000000,
            'stok' => 1,
            'status_pajak' => 'Hidup',
            'ada_stnk' => '1',
            'ada_bpkb' => '1',
            'deskripsi' => 'Vespa Sprint 150 Merah 2026, kondisi baru, KM 0.',
            'foto' => $this->makeTempImageFile('jpg', 'WhatsApp Image 2026-12-01 at 16.35.02.jpg'),
            'aksi' => 'review',
        ]);

        $response->assertRedirect(route('penjual.produk.index'));
        $response->assertSessionHas('success');

        $produk = Produk::where('nama_motor', $namaMotor)->first();
        $this->assertNotNull($produk);
        $this->assertEquals(125000000.00, (float) $produk->harga);
        $this->assertSame('Menunggu Review', $produk->status_iklan);
        $this->createdFiles[] = public_path('storage/img-produk/' . $produk->foto);

        $this->actingAs($seller)
            ->get(route('penjual.produk.index'))
            ->assertStatus(200)
            ->assertSee($namaMotor);
    }

    public function test_seller_can_store_and_update_product_with_webp_and_mismatched_extension_image(): void
    {
        $seller = $this->makeVerifiedSeller();
        $namaMotor = 'Vespa Sprint Mismatched ' . uniqid();

        // PNG binary uploaded with .jpg filename (common from WhatsApp Web / browsers)
        $response = $this->actingAs($seller)->post(route('penjual.produk.store'), [
            'merk' => 'Vespa',
            'model_motor' => 'Sprint 150',
            'nama_motor' => $namaMotor,
            'tahun' => 2026,
            'km' => 10,
            'kapasitas_mesin' => 150,
            'transmisi' => 'Otomatis',
            'warna' => 'Merah',
            'kondisi' => 'sangat baik',
            'kota' => 'Jakarta Selatan',
            'harga' => 58000000,
            'stok' => 1,
            'status_pajak' => 'Hidup',
            'deskripsi' => 'Unit ready.',
            'foto' => $this->makeTempImageFile('png', 'WhatsApp Image 2026-12-01.jpg'),
            'aksi' => 'draft',
        ]);

        $response->assertRedirect(route('penjual.produk.index'));
        $produk = Produk::where('nama_motor', $namaMotor)->firstOrFail();
        $this->assertFileExists(public_path('storage/img-produk/' . $produk->foto));
        $this->createdFiles[] = public_path('storage/img-produk/' . $produk->foto);

        // Update with WebP image and omitted optional fields
        $updateResp = $this->actingAs($seller)->put(route('penjual.produk.update', $produk->id_produk), [
            'merk' => 'Vespa',
            'model_motor' => 'Sprint 150',
            'nama_motor' => $namaMotor . ' Updated',
            'tahun' => 2026,
            'km' => 15,
            'kapasitas_mesin' => 150,
            'transmisi' => 'Otomatis',
            'warna' => 'Merah',
            'kondisi' => 'sangat baik',
            'kota' => 'Jakarta Selatan',
            'harga' => 59000000,
            'stok' => 1,
            'status_pajak' => 'Hidup',
            'deskripsi' => 'Unit ready updated.',
            'foto' => $this->makeTempImageFile('webp', 'vespa.webp'),
            'aksi' => 'review',
        ]);

        $updateResp->assertRedirect(route('penjual.produk.index'));
        $produk->refresh();
        $this->assertSame('Menunggu Review', $produk->status_iklan);
        $this->assertFileExists(public_path('storage/img-produk/' . $produk->foto));
        $this->createdFiles[] = public_path('storage/img-produk/' . $produk->foto);
    }

    public function test_seller_can_quick_update_km_and_live_listing_returns_to_review(): void
    {
        $seller = $this->makeVerifiedSeller();
        $produk = $this->makeShowroomProduct($seller, 'Vespa KM Quick Edit ' . uniqid(), 'km-quick-edit.jpg', 'Tayang', 1000);

        $response = $this->actingAs($seller)->patch(
            route('penjual.produk.update_km', $produk->id_produk),
            ['km' => 12345]
        );

        $response->assertRedirect(route('penjual.produk.index'));
        $response->assertSessionHas('success', 'Kilometer diperbarui. Unit dialihkan ke Menunggu Review Admin.');
        $this->assertDatabaseHas('produk', [
            'id_produk' => $produk->id_produk,
            'km' => 12345,
            'status_iklan' => 'Menunggu Review',
        ]);
    }

    public function test_seller_can_filter_and_delete_products_with_missing_cover_photos(): void
    {
        $seller = $this->makeVerifiedSeller();
        $missingPhotoProduct = $this->makeShowroomProduct(
            $seller,
            'Vespa Without Cover ' . uniqid(),
            'missing-cover-' . uniqid() . '.jpg'
        );
        $validPhotoName = 'existing-cover-' . uniqid() . '.jpg';
        $validPhotoPath = public_path('storage/img-produk/' . $validPhotoName);
        if (!is_dir(dirname($validPhotoPath))) {
            mkdir(dirname($validPhotoPath), 0755, true);
        }
        file_put_contents($validPhotoPath, 'test image placeholder');
        $this->createdFiles[] = $validPhotoPath;
        $validPhotoProduct = $this->makeShowroomProduct(
            $seller,
            'Vespa With Cover ' . uniqid(),
            $validPhotoName
        );

        $response = $this->actingAs($seller)->get(route('penjual.produk.index', ['tanpa_gambar' => 1]));

        $response->assertOk()
            ->assertSee($missingPhotoProduct->nama_motor)
            ->assertDontSee($validPhotoProduct->nama_motor)
            ->assertSee(route('penjual.produk.destroy', $missingPhotoProduct->id_produk), false);

        $deleteResponse = $this->actingAs($seller)->delete(
            route('penjual.produk.destroy', $missingPhotoProduct->id_produk)
        );

        $deleteResponse->assertRedirect(route('penjual.produk.index'));
        $this->assertDatabaseMissing('produk', ['id_produk' => $missingPhotoProduct->id_produk]);
    }
}
