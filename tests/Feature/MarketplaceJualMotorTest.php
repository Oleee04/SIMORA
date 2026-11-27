<?php

namespace Tests\Feature;

use App\Models\Produk;
use App\Models\User;
use Tests\TestCase;

class MarketplaceJualMotorTest extends TestCase
{
    private array $createdProdukIds = [];

    protected function tearDown(): void
    {
        if (!empty($this->createdProdukIds)) {
            Produk::whereIn('id_produk', $this->createdProdukIds)->delete();
        }
        parent::tearDown();
    }

    public function test_guest_is_redirected_to_login_when_accessing_jual_motor()
    {
        $this->get(route('jual.motor'))->assertRedirect(route('login'));
        $this->post(route('jual.motor.proses'), [])->assertRedirect(route('login'));
    }

    public function test_authenticated_customer_can_view_jual_motor_page()
    {
        $customer = User::where('email', 'customer@gmail.com')->firstOrFail();

        $response = $this->actingAs($customer)->get(route('jual.motor'));
        $response->assertStatus(200);
        $response->assertSee('Jual Motor Bekas Anda di');
        $response->assertSee('SIMORA');
    }

    public function test_customer_submission_enters_menunggu_review_and_hides_contact_from_public_description()
    {
        $customer = User::where('email', 'customer@gmail.com')->firstOrFail();
        $uniqueMotorName = 'Yamaha XMAX Test Review ' . uniqid();
        $secretWa = '081298765432';

        $data = [
            'nama_penjual' => 'Mitra Showroom Menteng',
            'no_wa' => $secretWa,
            'kota' => 'Jakarta Selatan',
            'nama_motor' => $uniqueMotorName,
            'merk' => 'Yamaha',
            'tipe' => 'Matic',
            'tahun' => 2023,
            'kapasitas_mesin' => 250,
            'km' => 6000,
            'kondisi' => 'Sangat Baik',
            'harga' => 58000000,
            'deskripsi' => 'Pajak hidup panjang, surat lengkap satu tangan dari baru.',
        ];

        $response = $this->actingAs($customer)->post(route('jual.motor.proses'), $data);
        $response->assertRedirect(route('jual.motor'));
        $response->assertSessionHas('success_submission');

        $produk = Produk::where('nama_motor', $uniqueMotorName)->first();
        $this->assertNotNull($produk);
        $this->createdProdukIds[] = $produk->id_produk;

        $this->assertSame('Menunggu Review', $produk->status_iklan);
        $this->assertSame($customer->id_user, $produk->id_user);
        $this->assertSame($secretWa, $produk->kontak_penjual);
        $this->assertStringNotContainsString($secretWa, (string) $produk->deskripsi);

        // Tidak langsung tayang di katalog publik maupun API showroom
        $this->get(route('produk.all'))->assertDontSee($uniqueMotorName);
        $this->getJson(route('api.showroom.motors'))->assertDontSee($uniqueMotorName);
    }
}
