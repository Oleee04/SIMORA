<?php

namespace Tests\Feature;

use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ShowroomCartTest extends TestCase
{
    use DatabaseTransactions;

    private function createShowroomMotor(string $id, string $userId, string $nama, int $harga): Produk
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
}
