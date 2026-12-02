<?php

namespace Tests\Feature;

use App\Models\Produk;
use App\Models\Percakapan;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ShowroomCartTest extends TestCase
{
    use DatabaseTransactions;

    private function createShowroomMotor(string $id, string $userId, string $nama, int $harga, int $stok = 1): Produk
    {
        return Produk::create([
            'id_produk' => $id,
            'id_user' => $userId,
            'jenis_iklan' => 'Showroom',
            'nama_motor' => $nama,
            'merk' => 'Honda',
            'tipe' => 'Matic',
            'tahun' => 2023,
            'kapasitas_mesin' => 110,
            'kondisi' => 'Sangat Baik',
            'harga' => $harga,
            'stok' => $stok,
            'status' => 'Tersedia',
            'status_iklan' => 'Tayang',
        ]);
    }

    public function test_showroom_sync_cart_and_view_cart()
    {
        $user = User::where('email', 'customer@gmail.com')->first();
        $this->assertNotNull($user);

        $motor = $this->createShowroomMotor('TSC001', $user->id_user, 'Honda Scoopy Prestige Smartkey', 18200000);

        $response = $this->actingAs($user)->post('/cart/sync-showroom', [
            'ids' => $motor->id_produk,
        ]);

        $response->assertRedirect(route('order.cart'));
        $this->assertEquals([$motor->id_produk => 1], session('cart'));

        $cartResponse = $this->actingAs($user)->get(route('order.cart'));
        $cartResponse->assertStatus(200);
        $cartResponse->assertSee('Honda Scoopy Prestige Smartkey');
        $cartResponse->assertSee('18.200.000');
        $cartResponse->assertDontSee('Keranjang Masih Kosong');
    }

    public function test_showroom_sync_cart_via_ajax()
    {
        $user = User::where('email', 'customer@gmail.com')->first();
        $this->assertNotNull($user);

        $m1 = $this->createShowroomMotor('TSC001', $user->id_user, 'Honda Scoopy Prestige Smartkey', 18200000);
        $m2 = $this->createShowroomMotor('TSC002', $user->id_user, 'Honda Vario 160 ABS', 24500000);

        $response = $this->actingAs($user)->postJson('/cart/sync-showroom', [
            'ids' => $m1->id_produk . ',' . $m2->id_produk,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'success',
            'count' => 2,
        ]);
        $this->assertEquals([$m1->id_produk => 1, $m2->id_produk => 1], session('cart'));
    }

    public function test_customer_can_update_cart_quantity_within_available_stock()
    {
        $user = User::where('email', 'customer@gmail.com')->first();
        $this->assertNotNull($user);

        $motor = $this->createShowroomMotor('TSC003', $user->id_user, 'Honda Scoopy Stok', 18200000, 4);

        $response = $this->actingAs($user)
            ->withSession(['cart' => [$motor->id_produk => 1]])
            ->post(route('order.updateCart', $motor->id_produk), ['quantity' => 3]);

        $response->assertRedirect(route('order.cart'));
        $this->assertEquals([$motor->id_produk => 3], session('cart'));

        $cartResponse = $this->actingAs($user)->get(route('order.cart'));
        $cartResponse->assertStatus(200);
        $cartResponse->assertSee('data-qty="3"', false);
        $cartResponse->assertSee('data-price="54600000"', false);
    }

    public function test_customer_cannot_update_cart_quantity_above_stock()
    {
        $user = User::where('email', 'customer@gmail.com')->first();
        $this->assertNotNull($user);

        $motor = $this->createShowroomMotor('TSC004', $user->id_user, 'Honda Scoopy Stok Terbatas', 18200000, 2);

        $response = $this->actingAs($user)
            ->withSession(['cart' => [$motor->id_produk => 1]])
            ->post(route('order.updateCart', $motor->id_produk), ['quantity' => 3]);

        $response->assertRedirect(route('order.cart'));
        $this->assertEquals([$motor->id_produk => 1], session('cart'));
    }

    public function test_checkout_uses_selected_quantity_from_cart()
    {
        $user = User::where('email', 'customer@gmail.com')->first();
        $this->assertNotNull($user);

        $motor = $this->createShowroomMotor('TSC005', $user->id_user, 'Honda Scoopy Checkout', 18200000, 4);

        $response = $this->actingAs($user)
            ->withSession(['cart' => [$motor->id_produk => 1]])
            ->post(route('order.checkout'), [
                'selected_items' => [$motor->id_produk],
                'quantities' => [$motor->id_produk => 3],
            ]);

        $response->assertRedirect(route('order.checkout.page'));
        $this->assertEquals([$motor->id_produk => 3], session('checkout_cart'));
        $this->assertEquals(54600000, session('checkout_subtotal'));
    }

    public function test_checkout_rejects_selected_quantity_above_current_stock()
    {
        $user = User::where('email', 'customer@gmail.com')->first();
        $this->assertNotNull($user);

        $motor = $this->createShowroomMotor('TSC006', $user->id_user, 'Honda Scoopy Stok Checkout', 18200000, 2);

        $response = $this->actingAs($user)
            ->withSession(['cart' => [$motor->id_produk => 1]])
            ->post(route('order.checkout'), [
                'selected_items' => [$motor->id_produk],
                'quantities' => [$motor->id_produk => 3],
            ]);

        $response->assertRedirect(route('order.cart'));
        $this->assertNull(session('checkout_cart'));
    }

    public function test_accepted_chat_price_is_used_in_cart_and_checkout()
    {
        $buyer = User::where('email', 'customer@gmail.com')->first();
        $this->assertNotNull($buyer);
        $seller = User::where('email', 'costumer321@gmail.com')->first();
        $this->assertNotNull($seller);

        $motor = $this->createShowroomMotor('TSC007', $seller->id_user, 'Honda Scoopy Harga Sepakat', 32550000, 2);
        Percakapan::create([
            'id_produk' => $motor->id_produk,
            'pembeli_id' => $buyer->id_user,
            'penjual_id' => $seller->id_user,
            'harga_kesepakatan' => 30000000,
        ]);

        $cartResponse = $this->actingAs($buyer)
            ->withSession(['cart' => [$motor->id_produk => 1]])
            ->get(route('order.cart'));
        $cartResponse->assertStatus(200);
        $cartResponse->assertSee('Harga disepakati');
        $cartResponse->assertSee('data-unit-price="30000000"', false);

        $checkoutResponse = $this->actingAs($buyer)
            ->withSession(['cart' => [$motor->id_produk => 1]])
            ->post(route('order.checkout'), [
                'selected_items' => [$motor->id_produk],
                'quantities' => [$motor->id_produk => 1],
            ]);
        $checkoutResponse->assertRedirect(route('order.checkout.page'));
        $this->assertEquals(30000000, session('checkout_subtotal'));

        $summaryResponse = $this->actingAs($buyer)->get(route('order.checkout.page'));
        $summaryResponse->assertStatus(200);
        $summaryResponse->assertSee('30.000.000');
        $summaryResponse->assertSee('32.550.000');
    }
}
