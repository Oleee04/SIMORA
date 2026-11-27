<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Produk;
use Tests\TestCase;

class ShowroomCartTest extends TestCase
{
    public function test_showroom_sync_cart_and_view_cart()
    {
        $user = User::where('email', 'customer@gmail.com')->first();
        $this->assertNotNull($user);

        // 1. Post sync showroom cart with Scoopy ID (PSH001)
        $response = $this->actingAs($user)->post('/cart/sync-showroom', [
            'ids' => 'PSH001',
        ]);

        $response->assertRedirect(route('order.cart'));
        $this->assertEquals(['PSH001' => 1], session('cart'));

        // 2. Visit /cart
        $cartResponse = $this->actingAs($user)->get(route('order.cart'));
        $cartResponse->assertStatus(200);
        $cartResponse->assertSee('Honda Scoopy Prestige Smartkey');
        $cartResponse->assertSee('18.200.000');
        $cartResponse->assertDontSee('Keranjang Masih Kosong');
    }

    public function test_showroom_sync_cart_via_ajax()
    {
        $user = User::where('email', 'customer@gmail.com')->first();

        $response = $this->actingAs($user)->postJson('/cart/sync-showroom', [
            'ids' => 'PSH001,PVH001',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'success',
            'count' => 2,
        ]);
        $this->assertEquals(['PSH001' => 1, 'PVH001' => 1], session('cart'));
    }
}
