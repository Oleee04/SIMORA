<?php

namespace Tests\Feature;

use App\Http\Controllers\Marketplace\DisplayModeController;
use App\Models\Produk;
use Tests\TestCase;

class HeaderModeAndClaimsTest extends TestCase
{
    public function test_header_has_mode_toggle_and_saves_display_mode_preference()
    {
        $response = $this->get(route('beranda'));
        $response->assertStatus(200);
        $response->assertSee('data-mode-btn="modern"', false);
        $response->assertSee('data-mode-btn="simple"', false);

        // Di mode 3D, topbar tidak dirender agar header 1 baris & tidak ada tombol keranjang duplikat
        $response->assertDontSee('class="topbar"', false);
        $response->assertDontSee('id="vsOpenReceiptBtn"', false);
        $response->assertDontSee('id="vsFloatingBasketBtn"', false);

        // Beralih ke Mode Sederhana
        $switch = $this->post(route('ui.mode.update'), [
            'mode' => 'simple',
            'redirect_to' => route('beranda'),
        ]);
        $switch->assertRedirect(route('beranda'));
        $switch->assertSessionHas(DisplayModeController::COOKIE_NAME, 'simple');
        $switch->assertCookie(DisplayModeController::COOKIE_NAME, 'simple');

        $simplePage = $this->withSession([DisplayModeController::COOKIE_NAME => 'simple'])
            ->get(route('beranda'));
        $simplePage->assertStatus(200);
        $simplePage->assertSee('ui-mode-simple');
    }

    public function test_single_header_cart_displays_real_count_and_total()
    {
        $produk = Produk::tayang()->first();
        $this->assertNotNull($produk, 'Minimal 1 produk tayang diperlukan untuk test keranjang.');

        $expectedTotal = 'Rp ' . number_format($produk->harga, 0, ',', '.');

        $response = $this->withSession(['cart' => [$produk->id_produk => 1]])
            ->get(route('produk.all'));

        $response->assertStatus(200);
        $response->assertSee('data-header-cart-count>1<', false);
        $response->assertSee($expectedTotal);
    }

    public function test_static_unverified_claims_are_removed_from_public_pages()
    {
        // Mode 3D Beranda
        $modern = $this->withSession([DisplayModeController::COOKIE_NAME => 'modern'])
            ->get(route('beranda'));
        $modern->assertStatus(200);
        $modern->assertDontSee('Terjamin');
        $modern->assertDontSee('100% Asli');
        $modern->assertDontSee('vs-badge-rating');

        // Mode Sederhana Beranda
        $simple = $this->withSession([DisplayModeController::COOKIE_NAME => 'simple'])
            ->get(route('beranda'));
        $simple->assertStatus(200);
        $simple->assertDontSee('100% Terverifikasi');
        $simple->assertDontSee('Mitra Verified');

        // Katalog & Detail
        $catalog = $this->get(route('produk.all'));
        $catalog->assertStatus(200);
        $catalog->assertDontSee('Mitra Verified');

        $produk = Produk::tayang()->first();
        if ($produk) {
            $detail = $this->get(route('produk.detail', $produk->id_produk));
            $detail->assertStatus(200);
            $detail->assertDontSee('Inspeksi 50 Titik Lolos');
            $detail->assertDontSee('Respon Tim Â±15 Menit');
            $detail->assertDontSee('Mitra Showroom SIMORA Verified');
        }
    }
}
