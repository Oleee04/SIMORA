<?php

namespace Tests\Feature;

use App\Models\Notifikasi;
use App\Models\Produk;
use App\Models\User;
use Tests\TestCase;

class FeaturedAndBumpListingTest extends TestCase
{
    private array $createdProdukIds = [];

    protected function tearDown(): void
    {
        if (!empty($this->createdProdukIds)) {
            Produk::whereIn('id_produk', $this->createdProdukIds)->delete();
        }
        parent::tearDown();
    }

    public function test_admin_can_toggle_featured_listing_and_it_ranks_first_in_catalog()
    {
        $seller = User::where('email', 'customer@gmail.com')->firstOrFail();
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();

        $olderFeatured = Produk::create([
            'id_produk' => 'U8' . rand(1000, 9999),
            'id_user' => $seller->id_user,
            'nama_motor' => 'Suzuki Satria UnggulanUji',
            'merk' => 'Suzuki',
            'tipe' => 'Sport',
            'tahun' => 2022,
            'kapasitas_mesin' => 150,
            'km' => 9000,
            'kondisi' => 'Baik',
            'harga' => 17000000,
            'status' => 'Tersedia',
            'status_iklan' => 'Tayang',
            'deskripsi' => 'Uji unggulan.',
        ]);
        $newerRegular = Produk::create([
            'id_produk' => 'U8' . rand(1000, 9999),
            'id_user' => $seller->id_user,
            'nama_motor' => 'Suzuki Nex RegulerUji',
            'merk' => 'Suzuki',
            'tipe' => 'Matic',
            'tahun' => 2023,
            'kapasitas_mesin' => 115,
            'km' => 3000,
            'kondisi' => 'sangat baik',
            'harga' => 14000000,
            'status' => 'Tersedia',
            'status_iklan' => 'Tayang',
            'deskripsi' => 'Uji reguler.',
        ]);
        $this->createdProdukIds[] = $olderFeatured->id_produk;
        $this->createdProdukIds[] = $newerRegular->id_produk;

        // Customer biasa tidak boleh mengaktifkan iklan unggulan (403)
        $this->actingAs($seller)
            ->post(route('backend.produk.unggulan', $olderFeatured->id_produk))
            ->assertStatus(403);

        // Admin mengaktifkan iklan unggulan
        $this->actingAs($admin)
            ->post(route('backend.produk.unggulan', $olderFeatured->id_produk), ['durasi_hari' => 7])
            ->assertRedirect(route('backend.produk.index'));

        $olderFeatured->refresh();
        $this->assertTrue($olderFeatured->isUnggulanAktif());

        // Iklan unggulan muncul sebelum iklan reguler pada urutan default
        $res = $this->get(route('produk.all', ['q' => 'Uji']));
        $res->assertStatus(200);
        $res->assertSee('Unggulan');
        $res->assertSeeInOrder(['Suzuki Satria UnggulanUji', 'Suzuki Nex RegulerUji']);

        // Bersihkan notifikasi yang terbuat
        Notifikasi::where('id_user', $seller->id_user)
            ->where('judul', 'Iklan Anda Menjadi Unggulan')
            ->delete();
    }

    public function test_owner_can_bump_live_listing_with_24h_cooldown_and_others_get_403()
    {
        $owner = User::where('email', 'customer@gmail.com')->firstOrFail();
        $other = User::where('email', 'costumer321@gmail.com')->firstOrFail();

        $produk = Produk::create([
            'id_produk' => 'B8' . rand(1000, 9999),
            'id_user' => $owner->id_user,
            'nama_motor' => 'Honda Beat SundulUji',
            'merk' => 'Honda',
            'tipe' => 'Matic',
            'tahun' => 2023,
            'kapasitas_mesin' => 110,
            'km' => 4500,
            'kondisi' => 'sangat baik',
            'harga' => 15500000,
            'status' => 'Tersedia',
            'status_iklan' => 'Tayang',
            'deskripsi' => 'Uji sundul.',
        ]);
        $this->createdProdukIds[] = $produk->id_produk;

        // Orang lain tidak boleh menyundul iklan orang lain (403)
        $this->actingAs($other)->post(route('iklan.saya.sundul', $produk->id_produk))->assertStatus(403);

        // Pemilik berhasil menyundul pertama kali
        $this->actingAs($owner)->post(route('iklan.saya.sundul', $produk->id_produk))
            ->assertRedirect(route('iklan.saya.index'))
            ->assertSessionHas('success');
        $this->assertNotNull($produk->fresh()->terakhir_disundul_at);

        // Sundul kedua dalam < 24 jam ditolak dengan pesan error
        $this->actingAs($owner)->post(route('iklan.saya.sundul', $produk->id_produk))
            ->assertSessionHas('error');
    }
}
