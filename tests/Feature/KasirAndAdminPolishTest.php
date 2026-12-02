<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KasirAndAdminPolishTest extends TestCase
{
    private array $createdUserIds = [];
    private array $createdProdukIds = [];
    private array $createdOrderIds = [];

    protected function tearDown(): void
    {
        if (!empty($this->createdOrderIds)) {
            OrderItem::whereIn('id_order', $this->createdOrderIds)->delete();
            Payment::whereIn('id_order', $this->createdOrderIds)->delete();
            Order::whereIn('id_order', $this->createdOrderIds)->delete();
        }
        if (!empty($this->createdProdukIds)) {
            Produk::whereIn('id_produk', $this->createdProdukIds)->delete();
        }
        if (!empty($this->createdUserIds)) {
            User::whereIn('id_user', $this->createdUserIds)->delete();
        }
        parent::tearDown();
    }

    public function test_kasir_can_process_showroom_transaction_and_customer_gets_403()
    {
        $customer = User::where('email', 'customer@gmail.com')->firstOrFail();
        $custRecord = Customer::where('id_user', $customer->id_user)->firstOrFail();

        $kasir = User::create([
            'nama' => 'Kasir Proses Uji',
            'email' => 'kasir.proses.' . uniqid() . '@simora.local',
            'role' => '3',
            'status' => 1,
            'password' => Hash::make('kasir123'),
            'hp' => '081234567895',
        ]);
        $this->createdUserIds[] = $kasir->id_user;

        $produk = Produk::create([
            'id_produk' => 'K9' . rand(1000, 9999),
            'id_user' => 'UA001',
            'jenis_iklan' => 'Showroom',
            'nama_motor' => 'Honda Vario Kasir Uji',
            'merk' => 'Honda',
            'tipe' => 'Matic',
            'tahun' => 2023,
            'kapasitas_mesin' => 160,
            'km' => 2500,
            'kondisi' => 'sangat baik',
            'harga' => 23500000,
            'stok' => 0,
            'status' => 'Tersedia',
            'status_iklan' => 'Tayang',
            'deskripsi' => 'Unit showroom kasir.',
        ]);
        $this->createdProdukIds[] = $produk->id_produk;

        $order = Order::create([
            'id_order' => 'OK' . rand(1000, 9999),
            'id_customer' => $custRecord->id_customer,
            'id_user' => $customer->id_user,
            'subtotal' => 23500000,
            'total' => 23500000,
            'status' => 'pending',
        ]);
        $this->createdOrderIds[] = $order->id_order;

        OrderItem::create([
            'id_orderItem' => 'IK' . rand(1000, 9999),
            'id_order' => $order->id_order,
            'id_produk' => $produk->id_produk,
            'quantity' => 1,
            'harga' => 23500000,
        ]);

        // Customer dilarang memproses kasir
        $this->actingAs($customer)->post(route('kasir.proses', $order->id_order), [
            'status' => 'paid',
        ])->assertStatus(403);

        // Kasir menandai transaksi lunas -> produk otomatis menjadi Terjual
        $this->actingAs($kasir)->post(route('kasir.proses', $order->id_order), [
            'status' => 'paid',
            'metode' => 'tunai',
        ])->assertRedirect(route('kasir.index'));

        $this->assertSame('paid', $order->fresh()->status);
        $this->assertSame('Terjual', $produk->fresh()->status);
        $this->assertSame('Terjual', $produk->fresh()->status_iklan);
    }

    public function test_admin_create_product_form_loads_dynamic_brands_including_vespa()
    {
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();

        $this->actingAs($admin)->get(route('backend.produk.create'))
            ->assertStatus(200)
            ->assertSee('Vespa');
    }

    public function test_kasir_cancel_restores_reserved_quantity_only_once()
    {
        $customer = User::where('email', 'customer@gmail.com')->firstOrFail();
        $custRecord = Customer::where('id_user', $customer->id_user)->firstOrFail();

        $kasir = User::create([
            'nama' => 'Kasir Batal Uji',
            'email' => 'kasir.batal.' . uniqid() . '@simora.local',
            'role' => '3',
            'status' => 1,
            'password' => Hash::make('kasir123'),
            'hp' => '081234567896',
        ]);
        $this->createdUserIds[] = $kasir->id_user;

        $produk = Produk::create([
            'id_produk' => 'K8' . rand(1000, 9999),
            'id_user' => 'UA001',
            'jenis_iklan' => 'Showroom',
            'nama_motor' => 'Honda Vario Stok Kasir',
            'merk' => 'Honda',
            'tipe' => 'Matic',
            'tahun' => 2023,
            'kapasitas_mesin' => 160,
            'kondisi' => 'sangat baik',
            'harga' => 23500000,
            'stok' => 0,
            'status' => 'Dipesan',
            'status_iklan' => 'Dipesan',
        ]);
        $this->createdProdukIds[] = $produk->id_produk;

        $order = Order::create([
            'id_order' => 'OC' . rand(1000, 9999),
            'id_customer' => $custRecord->id_customer,
            'id_user' => $customer->id_user,
            'subtotal' => 47000000,
            'total' => 47000000,
            'status' => 'pending',
            'status_transaksi' => 'Menunggu Pembayaran',
        ]);
        $this->createdOrderIds[] = $order->id_order;

        OrderItem::create([
            'id_orderItem' => 'IC' . rand(1000, 9999),
            'id_order' => $order->id_order,
            'id_produk' => $produk->id_produk,
            'quantity' => 2,
            'harga' => 23500000,
        ]);

        foreach (range(1, 2) as $attempt) {
            $this->actingAs($kasir)->post(route('kasir.proses', $order->id_order), [
                'status' => 'canceled',
            ])->assertRedirect(route('kasir.index'));
        }

        $this->assertSame(2, $produk->fresh()->stok);
        $this->assertSame('Tersedia', $produk->fresh()->status);
        $this->assertSame('Tayang', $produk->fresh()->status_iklan);
    }
}
