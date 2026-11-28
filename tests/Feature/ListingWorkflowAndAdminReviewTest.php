<?php

namespace Tests\Feature;

use App\Models\Produk;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ListingWorkflowAndAdminReviewTest extends TestCase
{
    private array $createdProdukIds = [];
    private array $createdUserIds = [];

    protected function tearDown(): void
    {
        if (!empty($this->createdProdukIds)) {
            $items = Produk::whereIn('id_produk', $this->createdProdukIds)->get();
            foreach ($items as $item) {
                if ($item->dokumen_surat && Storage::disk('local')->exists($item->dokumen_surat)) {
                    Storage::disk('local')->delete($item->dokumen_surat);
                }
            }
            Produk::whereIn('id_produk', $this->createdProdukIds)->delete();
        }
        if (!empty($this->createdUserIds)) {
            User::whereIn('id_user', $this->createdUserIds)->delete();
        }
        parent::tearDown();
    }

    public function test_seller_can_save_draft_upload_private_doc_and_admin_only_can_access_doc()
    {
        $seller = User::where('email', 'customer@gmail.com')->firstOrFail();
        $otherCustomer = User::where('email', 'costumer321@gmail.com')->firstOrFail();
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();

        $uniqueName = 'Honda PCX Draft Uji ' . uniqid();
        $secretFrame = 'MH1KF9999RA001234';
        $fakePdf = UploadedFile::fake()->create('stnk.pdf', 120, 'application/pdf');

        $response = $this->actingAs($seller)->post(route('jual.motor.proses'), [
            'jenis_iklan' => 'Jual Sendiri',
            'nama_penjual' => 'Penjual Draft',
            'no_wa' => '081234560000',
            'kota' => 'Depok',
            'nama_motor' => $uniqueName,
            'merk' => 'Honda',
            'tipe' => 'Matic',
            'transmisi' => 'Otomatis',
            'tahun' => 2023,
            'kapasitas_mesin' => 160,
            'km' => 5000,
            'kondisi' => 'Sangat Baik',
            'status_pajak' => 'Hidup',
            'ada_stnk' => '1',
            'ada_bpkb' => '1',
            'harga' => 29500000,
            'harga_nego' => '1',
            'nomor_rangka' => $secretFrame,
            'dokumen_surat' => $fakePdf,
            'deskripsi' => 'Unit terawat tangan pertama.',
            'aksi' => 'draft',
        ]);

        $response->assertRedirect(route('jual.motor'));
        $produk = Produk::where('nama_motor', $uniqueName)->firstOrFail();
        $this->createdProdukIds[] = $produk->id_produk;

        $this->assertSame('Draft', $produk->status_iklan);
        $this->assertSame('Jual Sendiri', $produk->jenis_iklan);
        $this->assertSame($secretFrame, $produk->nomor_rangka);
        $this->assertNotNull($produk->dokumen_surat);

        // Penjual tidak boleh melompati review langsung ke Tayang
        $this->actingAs($seller)->post(route('iklan.saya.status', $produk->id_produk), [
            'status_iklan' => 'Tayang',
        ])->assertStatus(403);

        // Orang lain tidak boleh edit atau ubah status iklan penjual
        $this->actingAs($otherCustomer)->get(route('iklan.saya.edit', $produk->id_produk))->assertStatus(403);

        // Dokumen privat hanya boleh diakses Admin
        $this->actingAs($seller)->get(route('backend.produk.dokumen', $produk->id_produk))->assertStatus(403);
        $this->actingAs($admin)->get(route('backend.produk.dokumen', $produk->id_produk))->assertStatus(200);

        // Setelah admin setujui, nomor rangka tetap tidak boleh tampil di halaman publik
        $this->actingAs($admin)->post(route('backend.produk.approve', $produk->id_produk))
            ->assertRedirect(route('backend.produk.index'));

        auth()->logout();
        $detail = $this->get(route('produk.detail', $produk->id_produk));
        $detail->assertStatus(200);
        $detail->assertDontSee($secretFrame);
        $detail->assertSee('Jual Sendiri');

        // Jual Sendiri tidak boleh masuk keranjang
        $this->actingAs($otherCustomer)
            ->post(route('order.addToCart', $produk->id_produk))
            ->assertRedirect(route('produk.detail', $produk->id_produk))
            ->assertSessionHas('error');
    }

    public function test_mitra_showroom_can_bulk_manage_own_units_and_customer_cannot()
    {
        $customer = User::where('email', 'customer@gmail.com')->firstOrFail();

        $mitra = User::create([
            'nama' => 'Mitra Showroom Uji',
            'email' => 'mitra.uji.' . uniqid() . '@simora.local',
            'role' => '4',
            'status' => 1,
            'password' => Hash::make('mitra123'),
            'hp' => '081234567892',
        ]);
        $this->createdUserIds[] = $mitra->id_user;

        $u1 = Produk::create([
            'id_produk' => 'M5' . rand(1000, 9999),
            'id_user' => $mitra->id_user,
            'jenis_iklan' => 'Jual Sendiri',
            'nama_motor' => 'Yamaha NMAX Mitra 1',
            'merk' => 'Yamaha',
            'tipe' => 'Matic',
            'tahun' => 2023,
            'kapasitas_mesin' => 155,
            'km' => 4000,
            'kondisi' => 'sangat baik',
            'harga' => 28000000,
            'status' => 'Tersedia',
            'status_iklan' => 'Draft',
            'deskripsi' => 'Unit mitra 1.',
        ]);
        $u2 = Produk::create([
            'id_produk' => 'M5' . rand(1000, 9999),
            'id_user' => $mitra->id_user,
            'jenis_iklan' => 'Jual Sendiri',
            'nama_motor' => 'Yamaha NMAX Mitra 2',
            'merk' => 'Yamaha',
            'tipe' => 'Matic',
            'tahun' => 2022,
            'kapasitas_mesin' => 155,
            'km' => 7000,
            'kondisi' => 'Baik',
            'harga' => 26000000,
            'status' => 'Tersedia',
            'status_iklan' => 'Draft',
            'deskripsi' => 'Unit mitra 2.',
        ]);
        $this->createdProdukIds[] = $u1->id_produk;
        $this->createdProdukIds[] = $u2->id_produk;

        // Customer biasa tidak boleh akses bulk action mitra
        $this->actingAs($customer)->post(route('iklan.saya.bulk'), [
            'action' => 'submit_review',
            'ids' => [$u1->id_produk],
        ])->assertStatus(403);

        // Mitra showroom bisa kirim banyak unit sekaligus ke Menunggu Review
        $this->actingAs($mitra)->post(route('iklan.saya.bulk'), [
            'action' => 'submit_review',
            'ids' => [$u1->id_produk, $u2->id_produk],
        ])->assertRedirect(route('iklan.saya.index'));

        $this->assertSame('Menunggu Review', $u1->fresh()->status_iklan);
        $this->assertSame('Menunggu Review', $u2->fresh()->status_iklan);
    }
}
