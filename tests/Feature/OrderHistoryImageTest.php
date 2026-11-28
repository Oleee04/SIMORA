<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class OrderHistoryImageTest extends TestCase
{
    use DatabaseTransactions;

    public function test_order_history_renders_product_images()
    {
        $user = User::where('email', 'customer@gmail.com')->first();
        $this->assertNotNull($user);

        $customer = Customer::where('id_user', $user->id_user)->first();
        $this->assertNotNull($customer);

        $imgDir = public_path('storage/img-produk');
        if (!is_dir($imgDir)) {
            mkdir($imgDir, 0755, true);
        }

        $filename = 'test_history_thumb.png';
        $thumbPath = $imgDir . DIRECTORY_SEPARATOR . 'thumb_md_' . $filename;
        $createdTempFile = false;

        if (!is_file($thumbPath)) {
            // Minimal valid 1x1 PNG
            $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
            file_put_contents($thumbPath, $png);
            $createdTempFile = true;
        }

        try {
            $produk = Produk::create([
                'id_produk' => 'TOH001',
                'id_user' => $user->id_user,
                'jenis_iklan' => 'Showroom',
                'nama_motor' => 'Honda Vario Uji History',
                'merk' => 'Honda',
                'tipe' => 'Matic',
                'tahun' => 2022,
                'kapasitas_mesin' => 160,
                'kondisi' => 'Baik',
                'harga' => 21000000,
                'status' => 'Tersedia',
                'status_iklan' => 'Tayang',
                'foto' => $filename,
            ]);

            $order = Order::create([
                'id_order' => 'OH9901',
                'id_customer' => $customer->id_customer,
                'id_user' => $user->id_user,
                'subtotal' => 21000000,
                'total' => 21000000,
                'status' => 'pending',
            ]);

            OrderItem::create([
                'id_order' => $order->id_order,
                'id_produk' => $produk->id_produk,
                'harga' => 21000000,
                'quantity' => 1,
            ]);

            $response = $this->actingAs($user)->get(route('order.history'));
            $response->assertStatus(200);

            $content = $response->getContent();
            $this->assertStringContainsString('storage/img-produk/thumb_md_' . $filename, $content);
            $this->assertStringNotContainsString('src=""', $content);

            preg_match_all('/src="([^"]*storage\/img-produk\/[^"]+)"/', $content, $matches);
            $this->assertNotEmpty($matches[1]);

            foreach ($matches[1] as $url) {
                $parsed = parse_url($url, PHP_URL_PATH);
                $relativePath = ltrim($parsed, '/');
                $fullPath = public_path($relativePath);
                $this->assertFileExists($fullPath, "Image file $fullPath does not exist on disk!");
            }
        } finally {
            if ($createdTempFile && is_file($thumbPath)) {
                @unlink($thumbPath);
            }
        }
    }
}
