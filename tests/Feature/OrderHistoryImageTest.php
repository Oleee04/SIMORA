<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Order;
use Tests\TestCase;

class OrderHistoryImageTest extends TestCase
{
    public function test_order_history_renders_product_images()
    {
        $user = User::where('email', 'customer@gmail.com')->first();
        $this->assertNotNull($user);

        $customer = \App\Models\Customer::where('id_user', $user->id_user)->first();
        $this->assertNotNull($customer);

        // Ensure at least one order with an item exists for testing
        $order = Order::where('id_customer', $customer->id_customer)->first();
        if (!$order) {
            $produk = \App\Models\Produk::first();
            $order = Order::create([
                'id_order' => 'ORD001',
                'id_customer' => $customer->id_customer,
                'id_user' => $user->id_user,
                'subtotal' => $produk ? $produk->harga : 15000000,
                'total' => $produk ? $produk->harga : 15000000,
                'status' => 'pending',
            ]);

            if ($produk) {
                \App\Models\OrderItem::create([
                    'id_order' => $order->id_order,
                    'id_produk' => $produk->id_produk,
                    'harga' => $produk->harga,
                    'quantity' => 1,
                ]);
            }
        }

        $response = $this->actingAs($user)->get(route('order.history'));
        $response->assertStatus(200);

        // Check that the image URLs are rendered and not broken
        $content = $response->getContent();
        
        $this->assertStringContainsString('storage/img-produk/thumb_md_', $content);
        $this->assertStringNotContainsString('src=""', $content);
        
        // Assert that the files referenced in the HTML actually exist on disk
        preg_match_all('/src="([^"]*storage\/img-produk\/[^"]+)"/', $content, $matches);
        $this->assertNotEmpty($matches[1]);
        
        foreach ($matches[1] as $url) {
            $parsed = parse_url($url, PHP_URL_PATH);
            $relativePath = ltrim($parsed, '/');
            $fullPath = public_path($relativePath);
            $this->assertFileExists($fullPath, "Image file $fullPath does not exist on disk!");
        }
    }
}
