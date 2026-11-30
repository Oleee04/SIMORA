<?php

namespace Tests\Feature;

use App\Http\Controllers\Marketplace\DisplayModeController;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class HeaderModeKasirAndClaimsTest extends TestCase
{
    private array $createdUserIds = [];

    protected function tearDown(): void
    {
        if (!empty($this->createdUserIds)) {
            User::whereIn('id_user', $this->createdUserIds)->delete();
        }
        parent::tearDown();
    }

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

    public function test_kasir_menu_and_route_are_restricted_to_kasir_and_admin()
    {
        // Tamu
        $this->get(route('produk.all'))->assertDontSee(route('kasir.index'));
        $this->get(route('kasir.index'))->assertRedirect(route('login'));

        // Customer (role 2)
        $customer = User::where('email', 'customer@gmail.com')->firstOrFail();
        $this->actingAs($customer)->get(route('produk.all'))->assertDontSee(route('kasir.index'));
        $this->actingAs($customer)->get(route('kasir.index'))->assertStatus(403);

        // Kasir (role 3)
        $kasir = User::create([
            'nama' => 'Kasir Uji SIMORA',
            'email' => 'kasir.uji.' . uniqid() . '@simora.local',
            'role' => '3',
            'status' => 1,
            'password' => Hash::make('kasir123'),
            'hp' => '081234567891',
        ]);
        $this->createdUserIds[] = $kasir->id_user;

        $this->actingAs($kasir)->get(route('produk.all'))->assertSee(route('kasir.index'));
        $this->actingAs($kasir)->get(route('kasir.index'))->assertStatus(200);
        $this->actingAs($kasir)->get(route('backend.beranda'))->assertStatus(403);

        // Admin / SuperAdmin (role 1)
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $this->actingAs($admin)->get(route('produk.all'))->assertSee(route('kasir.index'));
        $this->actingAs($admin)->get(route('kasir.index'))->assertStatus(200);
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
