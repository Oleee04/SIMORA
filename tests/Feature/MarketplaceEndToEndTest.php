<?php

namespace Tests\Feature;

use App\Models\ChatAccessLog;
use App\Models\Customer;
use App\Models\Laporan;
use App\Models\Notifikasi;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Percakapan;
use App\Models\Produk;
use App\Models\SaldoLedger;
use App\Models\Shipping;
use App\Models\ShowroomProfile;
use App\Models\User;
use App\Services\EscrowService;
use App\Services\MidtransStatusGateway;
use App\Services\MidtransRefundGateway;
use App\Services\TopsisService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use LogicException;
use Mockery;
use RuntimeException;
use Tests\TestCase;

class MarketplaceEndToEndTest extends TestCase
{
    use DatabaseTransactions;

    private function makeUser(string $role, bool $verified = true, int $status = 1): User
    {
        return User::create([
            'nama' => 'Test User ' . uniqid(),
            'email' => 'test_' . uniqid() . '@simora.test',
            'role' => $role,
            'status' => $status,
            'is_verified' => $verified,
            'hp' => '081234567890',
            'password' => Hash::make('Password123!'),
        ]);
    }

    private function makeShowroomWithProfile(bool $verified = true, float $saldoTersedia = 0): array
    {
        $seller = $this->makeUser('4', $verified, 1);
        $profile = ShowroomProfile::create([
            'id_user' => $seller->id_user,
            'nama_showroom' => $seller->nama,
            'slug' => 'showroom-' . strtolower($seller->id_user),
            'kota' => 'Jakarta Pusat',
            'alamat' => 'Jl. Menteng No. 1',
            'kontak_wa' => '081234567890',
            'nama_bank' => 'BCA',
            'nomor_rekening' => '1234567890',
            'atas_nama_rekening' => 'SHOWROOM TEST',
            'saldo_tersedia' => $saldoTersedia,
            'saldo_ditahan' => 0,
        ]);
        return [$seller, $profile];
    }

    private function makeCustomerUser(): array
    {
        $user = $this->makeUser('2', true, 1);
        $cust = Customer::create([
            'id_customer' => 'CT' . random_int(100, 999),
            'id_user' => $user->id_user,
            'alamat' => 'Jl. Pembeli No. 1',
            'kode_pos' => '10310',
        ]);
        return [$user, $cust];
    }

    private function makeProduk(User $seller, array $overrides = []): Produk
    {
        return Produk::create(array_merge([
            'id_produk' => 'PT' . random_int(1000, 9999),
            'id_user' => $seller->id_user,
            'jenis_iklan' => 'Showroom',
            'nama_penjual' => $seller->nama,
            'kota_penjual' => 'Jakarta Pusat',
            'nama_motor' => 'Honda Vario 160 Merah',
            'merk' => 'Honda',
            'model_motor' => 'Vario 160',
            'tipe' => 'Matic',
            'transmisi' => 'Otomatis',
            'warna' => 'Merah',
            'warna_hex' => '#dc2626',
            'tahun' => 2023,
            'kapasitas_mesin' => 160,
            'km' => 5000,
            'kondisi' => 'sangat baik',
            'status_pajak' => 'Hidup',
            'ada_stnk' => true,
            'ada_bpkb' => true,
            'ada_faktur' => true,
            'nomor_rangka' => 'MH1SECRET123456',
            'harga' => 22000000,
            'status' => 'Tersedia',
            'status_iklan' => 'Tayang',
            'deskripsi' => 'Unit mulus siap pakai.',
            'foto' => 'sample.jpg',
        ], $overrides));
    }

    public function test_role_access_boundaries_for_admin_penjual_and_customer(): void
    {
        $admin = User::where('role', '0')->where('status', 1)->firstOrFail();
        [$sellerVerified] = $this->makeShowroomWithProfile(true);
        [$sellerUnverified] = $this->makeShowroomWithProfile(false);
        [$customer] = $this->makeCustomerUser();

        // 1. Admin akses panel admin, tapi dilarang membuat/mengedit produk
        $this->actingAs($admin)->get(route('backend.beranda'))->assertStatus(200);
        $this->actingAs($admin)->get(route('backend.statistik'))->assertStatus(200);
        $this->actingAs($admin)->get(route('backend.pencairan.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('backend.refund.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('backend.produk.create'))->assertStatus(403);
        $this->actingAs($admin)->get(route('backend.produk.edit', 'SPK001'))->assertStatus(403);

        // 2. Penjual terverifikasi akses portal penjual, tapi ditolak di backend admin
        $this->actingAs($sellerVerified)->get(route('penjual.dashboard'))->assertStatus(200);
        $this->actingAs($sellerVerified)->get(route('penjual.produk.create'))->assertStatus(200);
        $this->actingAs($sellerVerified)->get(route('backend.beranda'))->assertStatus(403);

        // 3. Penjual BELUM terverifikasi boleh buka ringkasan/profil, tapi ditolak tambah produk
        $this->actingAs($sellerUnverified)->get(route('penjual.dashboard'))->assertStatus(200);
        $this->actingAs($sellerUnverified)->get(route('penjual.produk.create'))->assertRedirect(route('beranda'));

        // 4. Customer ditolak di backend admin & portal penjual
        $this->actingAs($customer)->get(route('beranda'))->assertStatus(200);
        $this->actingAs($customer)->get(route('spk.rekomendasi'))->assertStatus(200);
        $this->actingAs($customer)->get(route('backend.beranda'))->assertStatus(403);
        $this->actingAs($customer)->get(route('penjual.dashboard'))->assertStatus(403);
    }

    public function test_admin_cannot_demote_block_or_delete_self(): void
    {
        $admin = User::where('role', '0')->where('status', 1)->firstOrFail();

        // Coba blokir diri sendiri
        $this->actingAs($admin)
            ->put(route('backend.user.update', $admin->id_user), [
                'nama' => $admin->nama,
                'email' => $admin->email,
                'role' => '0',
                'status' => '0',
                'hp' => '081234567890',
            ])
            ->assertSessionHas('error');

        $this->assertEquals(1, (int) $admin->fresh()->status);

        // Coba turunkan role diri sendiri
        $this->actingAs($admin)
            ->put(route('backend.user.update', $admin->id_user), [
                'nama' => $admin->nama,
                'email' => $admin->email,
                'role' => '2',
                'status' => '1',
                'hp' => '081234567890',
            ])
            ->assertSessionHas('error');

        $this->assertEquals('0', (string) $admin->fresh()->role);

        // Coba hapus diri sendiri
        $this->actingAs($admin)
            ->delete(route('backend.user.destroy', $admin->id_user))
            ->assertSessionHas('error');

        $this->assertNotNull(User::find($admin->id_user));
    }

    public function test_single_checkout_single_showroom_and_private_document_security(): void
    {
        [$sellerA] = $this->makeShowroomWithProfile(true);
        [$sellerB] = $this->makeShowroomWithProfile(true);
        [$customer] = $this->makeCustomerUser();

        $unitA = $this->makeProduk($sellerA);
        $unitB = $this->makeProduk($sellerB);

        // Checkout 2 unit dari 2 showroom berbeda wajib ditolak
        $this->actingAs($customer)
            ->withSession(['cart' => [$unitA->id_produk => 1, $unitB->id_produk => 1]])
            ->post(route('order.checkout'), [
                'selected_items' => [$unitA->id_produk, $unitB->id_produk],
            ])
            ->assertRedirect(route('order.cart'))
            ->assertSessionHas('error');

        // Customer dilarang mengunduh dokumen surat privat milik showroom
        $this->actingAs($customer)
            ->get(route('produk.dokumen', $unitA->id_produk))
            ->assertStatus(403);
    }

    public function test_admin_cannot_update_order_status_or_tracking_number(): void
    {
        $admin = User::where('role', '0')->where('status', 1)->firstOrFail();
        [$seller] = $this->makeShowroomWithProfile();
        [$customer, $custRow] = $this->makeCustomerUser();

        $orderId = 'ST' . random_int(1000, 9999);
        $order = Order::create([
            'id_order' => $orderId,
            'id_customer' => $custRow->id_customer,
            'id_user' => $customer->id_user,
            'penjual_id' => $seller->id_user,
            'subtotal' => 15000000,
            'total' => 15000000,
            'status' => 'pending',
            'status_transaksi' => 'Menunggu Pembayaran',
            'expired_at' => now()->addDay(),
        ]);

        $shipping = Shipping::create([
            'id_order' => $orderId,
            'nama_penerima' => 'Customer Test',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Menteng No. 1',
            'provinsi' => 'DKI Jakarta',
            'kota' => 'Jakarta Pusat',
            'kode_pos' => '10310',
            'kurir' => 'JNE',
            'layanan' => 'REG',
            'ongkir' => 0,
            'estimasi' => '1-2 hari',
            'status' => 'belum dikirim',
        ]);

        $detail = $this->actingAs($admin)->get(route('pesanan.detail', $orderId));
        $detail->assertOk()
            ->assertDontSee('name="status"', false)
            ->assertDontSee('name="noresi"', false)
            ->assertSee('Belum diisi showroom');

        $this->actingAs($admin)
            ->put('/backend/pesanan/update/' . $orderId, [
                'status' => 'paid',
                'noresi' => 'RESI-INVALID-UPDATE',
            ])
            ->assertNotFound();

        $this->assertSame('pending', $order->fresh()->status);
        $this->assertSame('Menunggu Pembayaran', $order->fresh()->status_transaksi);
        $this->assertNull($order->fresh()->escrow_held_at);
        $this->assertNull($shipping->fresh()->noresi);
    }

    public function test_showroom_enters_tracking_number_when_marking_delivery(): void
    {
        [$seller] = $this->makeShowroomWithProfile();
        [$customer, $custRow] = $this->makeCustomerUser();
        $unit = $this->makeProduk($seller);
        $orderId = 'TR' . random_int(1000, 9999);
        $order = Order::create([
            'id_order' => $orderId,
            'id_customer' => $custRow->id_customer,
            'id_user' => $customer->id_user,
            'penjual_id' => $seller->id_user,
            'subtotal' => $unit->harga,
            'total' => $unit->harga,
            'status' => 'paid',
            'status_transaksi' => 'Dibayar',
            'expired_at' => now()->addDay(),
        ]);
        OrderItem::create([
            'id_order' => $orderId,
            'id_produk' => $unit->id_produk,
            'quantity' => 1,
            'harga' => $unit->harga,
        ]);
        $shipping = Shipping::create([
            'id_order' => $orderId,
            'nama_penerima' => 'Customer Test',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Menteng No. 1',
            'provinsi' => 'DKI Jakarta',
            'kota' => 'Jakarta Pusat',
            'kode_pos' => '10310',
            'kurir' => 'JNE',
            'layanan' => 'REG',
            'ongkir' => 0,
            'estimasi' => '1-2 hari',
            'status' => 'belum dikirim',
        ]);

        $this->actingAs($seller)
            ->get(route('penjual.pesanan.index'))
            ->assertOk()
            ->assertSee('name="noresi"', false)
            ->assertSee('Simpan Resi & Tandai Dikirim', false);

        try {
            $this->actingAs($seller)
                ->post(route('penjual.pesanan.kirim', $orderId), [
                    'noresi' => 'JNE123456',
                ])
                ->assertSessionHas('success', 'Pesanan ditandai dikirim. Showroom dapat mencatat serah terima setelah unit diterima customer.');

            $this->assertSame('Dikirim', $order->fresh()->status_transaksi);
            $this->assertSame('JNE123456', $shipping->fresh()->noresi);
            $this->assertSame('sedang dikirim', $shipping->fresh()->status);
            $this->actingAs($customer)
                ->get(route('order.history'))
                ->assertOk()
                ->assertSee('Dikirim');
            $this->actingAs($seller)
                ->get(route('penjual.pesanan.index'))
                ->assertOk()
                ->assertSee('Konfirmasi serah terima')
                ->assertSee('name="bukti_serah_terima"', false);

            $this->actingAs($seller)
                ->post(route('penjual.pesanan.serah_terima', $orderId), [
                    'bukti_serah_terima' => UploadedFile::fake()->image('bukti.png'),
                ])
                ->assertSessionHas('success', 'Serah terima berhasil dicatat. Menunggu konfirmasi dari pembeli.');

            $this->assertSame('Serah Terima', $order->fresh()->status_transaksi);
            $this->assertSame('sampai', $shipping->fresh()->status);
            $this->actingAs($customer)
                ->get(route('order.history'))
                ->assertOk()
                ->assertSee('Menunggu Konfirmasi');
        } finally {
            $handoverFile = $order->fresh()->bukti_serah_terima;
            if ($handoverFile) {
                File::delete(public_path('storage/bukti-transaksi/' . $handoverFile));
            }
        }
    }

    public function test_admin_chat_audit_requires_related_report_and_logs_access(): void
    {
        $admin = User::where('role', '0')->where('status', 1)->firstOrFail();
        [$seller] = $this->makeShowroomWithProfile(true);
        [$customer] = $this->makeCustomerUser();
        $unit = $this->makeProduk($seller);

        $chat = Percakapan::create([
            'id_produk' => $unit->id_produk,
            'pembeli_id' => $customer->id_user,
            'penjual_id' => $seller->id_user,
            'last_message_at' => now(),
        ]);

        $laporan = Laporan::create([
            'pelapor_id' => $customer->id_user,
            'target_tipe' => 'iklan',
            'target_id' => $unit->id_produk,
            'alasan' => 'Indikasi penipuan',
            'status' => 'baru',
        ]);

        $this->actingAs($admin)
            ->get(route('backend.laporan_pengguna.inspect_chat', [$laporan->id, $chat->id]))
            ->assertStatus(200);

        $this->assertTrue(
            ChatAccessLog::where('admin_id', $admin->id_user)
                ->where('percakapan_id', $chat->id)
                ->where('laporan_id', $laporan->id)
                ->exists()
        );
    }

    public function test_customer_can_refresh_midtrans_status_without_trusting_client_input(): void
    {
        [$seller, $profile] = $this->makeShowroomWithProfile(true, 0);
        [$customer, $custRow] = $this->makeCustomerUser();
        $unit = $this->makeProduk($seller, [
            'harga' => 15000000,
            'stok' => 0,
            'status' => 'Dipesan',
            'status_iklan' => 'Dipesan',
        ]);

        $orderId = 'OS' . random_int(1000, 9999);
        $order = Order::create([
            'id_order' => $orderId,
            'id_customer' => $custRow->id_customer,
            'id_user' => $customer->id_user,
            'penjual_id' => $seller->id_user,
            'subtotal' => 15000000,
            'total' => 15000000,
            'status' => 'pending',
            'status_transaksi' => 'Menunggu Pembayaran',
            'expired_at' => now()->addHours(24),
        ]);
        OrderItem::create([
            'id_order' => $orderId,
            'id_produk' => $unit->id_produk,
            'quantity' => 1,
            'harga' => 15000000,
        ]);
        $invoice = $orderId . '-' . time();
        Payment::create([
            'id_order' => $orderId,
            'metode' => 'bca',
            'status' => 'pending',
            'no_invoice' => $invoice,
            'snap_token' => 'pending-status-token',
        ]);

        $gateway = Mockery::mock(MidtransStatusGateway::class);
        $gateway->shouldReceive('getStatus')
            ->twice()
            ->with($invoice)
            ->andReturn(
                (object) ['transaction_status' => 'pending'],
                (object) [
                    'transaction_status' => 'settlement',
                    'transaction_id' => 'midtrans-' . $orderId,
                    'payment_type' => 'bank_transfer',
                ]
            );
        $this->app->instance(MidtransStatusGateway::class, $gateway);

        $this->actingAs($customer)
            ->get(route('order.history'))
            ->assertOk()
            ->assertSee('Cek Status Pembayaran');

        $this->actingAs($customer)
            ->post(route('order.forcePaid', $orderId))
            ->assertRedirect(route('order.history'))
            ->assertSessionHas('warning');
        $this->assertSame('pending', $order->fresh()->payment->status);

        $this->actingAs($customer)
            ->post(route('order.forcePaid', $orderId))
            ->assertRedirect(route('order.history'))
            ->assertSessionHas('success');

        $this->assertSame('Dibayar', $order->fresh()->status_transaksi);
        $this->assertSame('paid', $order->fresh()->payment->status);
        $this->assertSame('midtrans-' . $orderId, $order->fresh()->payment->midtrans_transaction_id);
        $this->assertSame(15000000.0, (float) $profile->fresh()->saldo_ditahan);
        $this->actingAs($customer)
            ->get(route('order.history'))
            ->assertOk()
            ->assertSee('Lunas');
    }

    public function test_midtrans_callback_idempotency_escrow_handover_payout_and_immutable_ledger(): void
    {
        $admin = User::where('role', '0')->where('status', 1)->firstOrFail();
        [$seller, $profile] = $this->makeShowroomWithProfile(true, 0);
        [$customer, $custRow] = $this->makeCustomerUser();
        $unit = $this->makeProduk($seller, [
            'harga' => 15000000,
            'stok' => 0,
            'status' => 'Dipesan',
            'status_iklan' => 'Dipesan',
        ]);

        $orderId = 'OT' . random_int(1000, 9999);
        $order = Order::create([
            'id_order' => $orderId,
            'id_customer' => $custRow->id_customer,
            'id_user' => $customer->id_user,
            'penjual_id' => $seller->id_user,
            'subtotal' => 15000000,
            'total' => 15000000,
            'status' => 'pending',
            'status_transaksi' => 'Menunggu Pembayaran',
            'expired_at' => now()->addHours(24),
        ]);
        OrderItem::create([
            'id_order' => $orderId,
            'id_produk' => $unit->id_produk,
            'quantity' => 1,
            'harga' => 15000000,
        ]);
        Shipping::create([
            'id_order' => $orderId,
            'nama_penerima' => 'Customer Test',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Menteng No. 1',
            'provinsi' => 'DKI Jakarta',
            'kota' => 'Jakarta Pusat',
            'kode_pos' => '10310',
            'kurir' => 'JNE',
            'layanan' => 'REG',
            'ongkir' => 0,
            'estimasi' => '1-2 hari',
            'status' => 'belum dikirim',
        ]);
        $invoice = $orderId . '-' . time();
        Payment::create([
            'id_order' => $orderId,
            'metode' => 'midtrans',
            'status' => 'pending',
            'no_invoice' => $invoice,
            'snap_token' => 'dummy-token',
        ]);

        // 1. Callback Midtrans dengan signature SALAH ditolak 403
        $this->postJson('/midtrans/callback', [
            'order_id' => $invoice,
            'status_code' => '200',
            'gross_amount' => '15000000.00',
            'signature_key' => 'invalid-sig',
            'transaction_status' => 'settlement',
        ])->assertStatus(403);

        // 2. Callback Midtrans VALID (kirim 2x untuk menguji idempotensi)
        $sig = hash('sha512', $invoice . '200' . '15000000.00' . config('midtrans.server_key'));
        $payload = [
            'order_id' => $invoice,
            'status_code' => '200',
            'gross_amount' => '15000000.00',
            'signature_key' => $sig,
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
        ];
        $this->postJson('/midtrans/callback', $payload)->assertStatus(200);
        $this->postJson('/midtrans/callback', $payload)->assertStatus(200); // Duplikat!

        $profile->refresh();
        $order->refresh();
        $this->assertEquals('Dibayar', $order->status_transaksi);
        $this->assertEquals(15000000.0, (float) $profile->saldo_ditahan); // Tetap 15jt, TIDAK jadi 30jt!
        $this->assertEquals(0.0, (float) $profile->saldo_tersedia);

        // 3. Dikirim -> Serah Terima -> Customer Konfirmasi -> Dana cair ke showroom
        $escrow = app(EscrowService::class);
        $this->actingAs($customer)
            ->get(route('order.detail', $order->id_order))
            ->assertOk()
            ->assertDontSee('Konfirmasi Terima Unit');

        $prematureCompletionBlocked = false;
        try {
            $escrow->confirmAndReleaseEscrow($order, $customer->id_user);
        } catch (RuntimeException $e) {
            $prematureCompletionBlocked = true;
        }
        $this->assertTrue($prematureCompletionBlocked);
        $this->assertNull($order->fresh()->escrow_released_at);

        $escrow->markDispatched($order, $seller->id_user, 'SIMORA123');
        $this->assertSame('Dikirim', $order->fresh()->status_transaksi);
        $this->assertSame('sedang dikirim', $order->fresh()->shipping->status);

        $escrow->markHandover($order, $seller->id_user, 'bukti_serah.jpg', 'Diserahkan lengkap');
        $this->assertEquals('Serah Terima', $order->fresh()->status_transaksi);
        $this->assertSame('SIMORA123', $order->fresh()->shipping->noresi);
        $this->assertSame('sampai', $order->fresh()->shipping->status);
        $this->actingAs($customer)
            ->get(route('order.detail', $order->id_order))
            ->assertOk()
            ->assertSee('Konfirmasi Terima Unit');

        $escrow->confirmAndReleaseEscrow($order, $customer->id_user);
        $profile->refresh();
        $order->refresh();
        $this->assertEquals('Selesai', $order->status_transaksi);
        $this->assertSame('sampai', $order->fresh()->shipping->status);
        $this->assertEquals('Terjual', $unit->fresh()->status_iklan);
        $this->assertEquals(0.0, (float) $profile->saldo_ditahan);
        $this->assertEquals(15000000.0, (float) $profile->saldo_tersedia);

        // 4. Refund ditolak karena dana SUDAH cair
        $refundBlocked = false;
        try {
            $escrow->processRefundByAdmin($order, $admin->id_user, 'Coba refund setelah cair', null);
        } catch (RuntimeException $e) {
            $refundBlocked = true;
        }
        $this->assertTrue($refundBlocked);

        // 5. Pencairan Dana: melebihi saldo ditolak, nominal valid langsung potong saldo (cegah ganda)
        $overdraftBlocked = false;
        try {
            $escrow->requestPayout($seller->id_user, 20000000);
        } catch (RuntimeException $e) {
            $overdraftBlocked = true;
        }
        $this->assertTrue($overdraftBlocked);

        $wd = $escrow->requestPayout($seller->id_user, 15000000);
        $this->assertEquals(0.0, (float) $profile->fresh()->saldo_tersedia);

        // Pengajuan kedua (pencairan ganda) wajib ditolak
        $doublePayoutBlocked = false;
        try {
            $escrow->requestPayout($seller->id_user, 100000);
        } catch (RuntimeException $e) {
            $doublePayoutBlocked = true;
        }
        $this->assertTrue($doublePayoutBlocked);

        $escrow->approvePayoutByAdmin($wd, $admin->id_user, 'bukti_tf.jpg', 'Transfer selesai');
        $this->assertEquals('selesai', $wd->fresh()->status);

        // 6. Riwayat saldo tidak boleh dihapus
        $ledger = SaldoLedger::where('id_user', $seller->id_user)->firstOrFail();
        $deleteBlocked = false;
        try {
            $ledger->delete();
        } catch (LogicException $e) {
            $deleteBlocked = true;
        }
        $this->assertTrue($deleteBlocked);
    }

    public function test_refund_before_release_succeeds_and_unlocks_unit(): void
    {
        $admin = User::where('role', '0')->where('status', 1)->firstOrFail();
        [$seller, $profile] = $this->makeShowroomWithProfile(true, 0);
        [$customer, $custRow] = $this->makeCustomerUser();
        $unit = $this->makeProduk($seller, [
            'harga' => 12000000,
            'stok' => 0,
            'status' => 'Dipesan',
            'status_iklan' => 'Dipesan',
        ]);

        $orderId = 'RF' . random_int(1000, 9999);
        $order = Order::create([
            'id_order' => $orderId,
            'id_customer' => $custRow->id_customer,
            'id_user' => $customer->id_user,
            'penjual_id' => $seller->id_user,
            'subtotal' => 12000000,
            'total' => 12000000,
            'status' => 'pending',
            'status_transaksi' => 'Menunggu Pembayaran',
        ]);
        OrderItem::create([
            'id_order' => $orderId,
            'id_produk' => $unit->id_produk,
            'quantity' => 1,
            'harga' => 12000000,
        ]);

        $invoice = $orderId . '-refund';
        $transactionId = 'midtrans-refund-' . $orderId;
        Payment::create([
            'id_order' => $orderId,
            'metode' => 'midtrans',
            'status' => 'paid',
            'no_invoice' => $invoice,
            'midtrans_transaction_id' => $transactionId,
        ]);

        $refundAttempts = 0;
        $refundGateway = Mockery::mock(MidtransRefundGateway::class);
        $refundGateway->shouldReceive('refund')
            ->times(3)
            ->with($transactionId, 'simora_refund_' . $orderId, 12000000, 'Disetujui refund berdasarkan bukti')
            ->andReturnUsing(function () use (&$refundAttempts, $invoice, $transactionId) {
                $refundAttempts++;
                if ($refundAttempts === 1) {
                    throw new RuntimeException('Midtrans Sandbox menolak refund.');
                }
                if ($refundAttempts === 2) {
                    return (object) [
                        'status_code' => '406',
                        'status_message' => 'Duplicate refund ID',
                    ];
                }

                return (object) [
                    'status_code' => '200',
                    'transaction_status' => 'refund',
                    'refund_amount' => '12000000.00',
                    'order_id' => $invoice,
                    'refund_key' => 'simora_refund_' . substr($invoice, 0, 6),
                    'transaction_id' => $transactionId,
                ];
            });
        $this->app->instance(MidtransRefundGateway::class, $refundGateway);

        $escrow = app(EscrowService::class);
        $escrow->holdEscrowOnPayment($order, 'MIDTRANS');
        $this->assertEquals(12000000.0, (float) $profile->fresh()->saldo_ditahan);

        $escrow->openDispute($order, $customer->id_user, 'Surat BPKB tidak sesuai', null);
        $this->assertEquals('Sengketa', $order->fresh()->status_transaksi);

        try {
            $escrow->processRefundByAdmin($order, $admin->id_user, 'Disetujui refund berdasarkan bukti', null);
            $this->fail('Refund gagal dari Midtrans tidak boleh dianggap berhasil.');
        } catch (RuntimeException $e) {
            $this->assertSame('Midtrans Sandbox menolak refund.', $e->getMessage());
        }

        try {
            $escrow->processRefundByAdmin($order, $admin->id_user, 'Disetujui refund berdasarkan bukti', null);
            $this->fail('Respons Midtrans yang ditolak tidak boleh dianggap berhasil.');
        } catch (RuntimeException $e) {
            $this->assertSame(
                'Midtrans belum mengonfirmasi refund penuh. Pesanan tetap dalam antrean sengketa.',
                $e->getMessage()
            );
        }

        $this->assertSame('Sengketa', $order->fresh()->status_transaksi);
        $this->assertSame('paid', $order->fresh()->payment->status);
        $this->assertEquals(12000000.0, (float) $profile->fresh()->saldo_ditahan);
        $this->assertSame(0, (int) $unit->fresh()->stok);
        $this->assertSame(0, SaldoLedger::where('idempotency_key', 'refund_' . $orderId)->count());

        $escrow->processRefundByAdmin($order, $admin->id_user, 'Disetujui refund berdasarkan bukti', null);
        $this->assertEquals('Refund', $order->fresh()->status_transaksi);
        $this->assertSame('refunded', $order->fresh()->payment->status);
        $this->assertEquals(0.0, (float) $profile->fresh()->saldo_ditahan);
        $this->assertSame(1, (int) $unit->fresh()->stok);
        $this->assertEquals('Tayang', $unit->fresh()->status_iklan);
    }

    public function test_late_midtrans_settlement_enters_manual_review_without_relocking_or_readding_stock(): void
    {
        $admin = User::where('role', '0')->where('status', 1)->firstOrFail();
        [$seller, $profile] = $this->makeShowroomWithProfile(true, 0);
        [$customer, $custRow] = $this->makeCustomerUser();
        $unit = $this->makeProduk($seller, [
            'harga' => 15000000,
            'stok' => 0,
            'status' => 'Dipesan',
            'status_iklan' => 'Dipesan',
        ]);

        $orderId = 'LT' . random_int(1000, 9999);
        $order = Order::create([
            'id_order' => $orderId,
            'id_customer' => $custRow->id_customer,
            'id_user' => $customer->id_user,
            'penjual_id' => $seller->id_user,
            'subtotal' => 15000000,
            'total' => 15000000,
            'status' => 'pending',
            'status_transaksi' => 'Menunggu Pembayaran',
            'expired_at' => now()->subMinute(),
        ]);
        OrderItem::create([
            'id_order' => $orderId,
            'id_produk' => $unit->id_produk,
            'quantity' => 1,
            'harga' => 15000000,
        ]);

        $invoice = $orderId . '-late';
        Payment::create([
            'id_order' => $orderId,
            'metode' => 'midtrans',
            'status' => 'pending',
            'no_invoice' => $invoice,
            'snap_token' => 'late-payment-token',
        ]);

        Artisan::call('simora:expire-orders');
        $this->assertStringContainsString('Pesanan kedaluwarsa diperbarui: ', Artisan::output());

        $this->assertSame('Kedaluwarsa', $order->fresh()->status_transaksi);
        $this->assertSame('expired', $order->fresh()->payment->status);
        $this->assertSame(1, (int) $unit->fresh()->stok);

        $payload = [
            'order_id' => $invoice,
            'transaction_id' => 'midtrans-late-' . $orderId,
            'status_code' => '200',
            'gross_amount' => '15000000.00',
            'signature_key' => hash('sha512', $invoice . '200' . '15000000.00' . config('midtrans.server_key')),
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
        ];

        $this->postJson('/midtrans/callback', $payload)->assertOk();
        $this->postJson('/midtrans/callback', $payload)->assertOk();

        $this->assertSame('Sengketa', $order->fresh()->status_transaksi);
        $this->assertSame('canceled', $order->fresh()->status);
        $this->assertSame('paid', $order->fresh()->payment->status);
        $this->assertNull($order->fresh()->escrow_held_at);
        $this->assertSame(0.0, (float) $profile->fresh()->saldo_ditahan);
        $this->assertSame(1, (int) $unit->fresh()->stok);
        $this->assertSame(
            1,
            Notifikasi::where('id_user', $admin->id_user)
                ->where('judul', 'Pembayaran Perlu Diperiksa — Order #' . $orderId)
                ->count()
        );

        $refundGateway = Mockery::mock(MidtransRefundGateway::class);
        $refundGateway->shouldReceive('refund')
            ->once()
            ->with('midtrans-late-' . $orderId, 'simora_refund_' . $orderId, 15000000, 'Pembayaran masuk setelah pesanan kedaluwarsa')
            ->andReturn((object) [
                'status_code' => '200',
                'transaction_status' => 'refund',
                'refund_amount' => '15000000.00',
                'order_id' => $invoice,
                'refund_key' => 'simora_refund_' . $orderId,
                'transaction_id' => 'midtrans-late-' . $orderId,
            ]);
        $this->app->instance(MidtransRefundGateway::class, $refundGateway);

        app(EscrowService::class)->processRefundByAdmin(
            $order->fresh(),
            $admin->id_user,
            'Pembayaran masuk setelah pesanan kedaluwarsa',
            null
        );

        $this->assertSame('Refund', $order->fresh()->status_transaksi);
        $this->assertSame('refunded', $order->fresh()->payment->status);
        $this->assertSame(1, (int) $unit->fresh()->stok);

        $this->postJson('/midtrans/callback', $payload)->assertOk();
        $this->assertSame('refunded', $order->fresh()->payment->status);
        $this->assertSame('Refund', $order->fresh()->status_transaksi);
        $this->assertSame(1, (int) $unit->fresh()->stok);

        $this->actingAs($customer)
            ->post(route('order.forcePaid', $orderId))
            ->assertStatus(409);
    }

    public function test_showroom_confirms_direct_pickup_payment_without_using_escrow(): void
    {
        [$seller, $profile] = $this->makeShowroomWithProfile(true, 0);
        [$otherSeller] = $this->makeShowroomWithProfile(true, 0);
        [$customer, $custRow] = $this->makeCustomerUser();
        $unit = $this->makeProduk($seller, ['harga' => 13500000]);

        $checkout = [
            'nama_penerima' => 'Pembeli Test',
            'no_hp' => '081234567890',
            'alamat' => 'Alamat showroom',
            'provinsi' => 'DKI Jakarta',
            'kota' => 'Jakarta Selatan',
            'kode_pos' => '12620',
            'kurir' => 'Ambil di Showroom',
            'layanan' => 'Pengambilan Unit',
            'ongkir' => 0,
            'estimasi' => 'Sesuai jadwal showroom',
            'metode_pengiriman' => 'pickup',
            'metode_pembayaran' => 'tunai',
        ];

        $this->actingAs($customer)
            ->withSession(['checkout_cart' => [$unit->id_produk => 1]])
            ->postJson(route('order.setshipping'), array_merge($checkout, ['metode_pengiriman' => 'ekspedisi']))
            ->assertStatus(422)
            ->assertJsonPath('message', 'Pembayaran langsung hanya tersedia untuk pesanan yang diambil di showroom.');

        $this->actingAs($customer)
            ->withSession(['checkout_cart' => [$unit->id_produk => 1]])
            ->postJson(route('order.setshipping'), $checkout)
            ->assertOk()
            ->assertJsonPath('payment_type', 'tunai');

        $order = Order::where('id_user', $customer->id_user)->latest('created_at')->firstOrFail();
        $this->assertSame('Menunggu Pembayaran', $order->status_transaksi);
        $this->assertSame('pending', $order->payment->status);
        $this->assertSame('tunai', $order->payment->metode);
        $this->assertSame('', $order->payment->no_invoice);

        $this->actingAs($customer)
            ->get(route('order.invoice', $order->id_order))
            ->assertOk()
            ->assertSee('Menunggu Showroom')
            ->assertSee('Menunggu konfirmasi showroom');

        $this->actingAs($seller)
            ->get(route('penjual.pesanan.index'))
            ->assertOk()
            ->assertSee('Konfirmasi Pembayaran Diterima');

        $this->actingAs($customer)
            ->postJson(route('order.updatePaymentMethod', $order->id_order), ['metode' => 'TuNaI'])
            ->assertStatus(422);
        $this->assertSame('tunai', $order->fresh()->payment->metode);

        $this->actingAs($otherSeller)
            ->post(route('penjual.pesanan.konfirmasi_pembayaran', $order->id_order));
        $this->assertSame('Menunggu Pembayaran', $order->fresh()->status_transaksi);
        $this->assertSame('pending', $order->fresh()->payment->status);

        $this->actingAs($seller)
            ->post(route('penjual.pesanan.konfirmasi_pembayaran', $order->id_order))
            ->assertSessionHas('success', 'Pembayaran langsung berhasil dikonfirmasi oleh showroom.');

        $order->refresh();
        $this->assertSame('Dibayar', $order->status_transaksi);
        $this->assertSame('paid', $order->payment->status);
        $this->assertNull($order->escrow_held_at);
        $this->assertSame(0, SaldoLedger::where('id_order', $order->id_order)->count());

        $this->actingAs($seller)
            ->get(route('penjual.pesanan.index'))
            ->assertOk()
            ->assertSee('Dikonfirmasi showroom');
        $this->actingAs($customer)
            ->get(route('order.detail', $order->id_order))
            ->assertOk()
            ->assertSee('Pembayaran dikonfirmasi showroom')
            ->assertSee('tidak ditahan di escrow SIMORA');
        $this->actingAs($customer)
            ->get(route('order.invoice', $order->id_order))
            ->assertOk()
            ->assertSee('Lunas');
        $this->actingAs($customer)
            ->get(route('order.history'))
            ->assertOk()
            ->assertSee('Dikonfirmasi showroom')
            ->assertSee('tidak melalui escrow SIMORA');

        $escrow = app(EscrowService::class);
        try {
            $escrow->openDispute($order, $customer->id_user, 'Pembayaran dilakukan langsung', null);
            $this->fail('Pembayaran langsung tidak boleh masuk ke antrean sengketa escrow.');
        } catch (RuntimeException $e) {
            $this->assertSame(
                'Pembayaran langsung tidak ditahan oleh escrow SIMORA. Hubungi showroom untuk penyelesaian kendala.',
                $e->getMessage()
            );
        }
        $escrow->markHandover($order, $seller->id_user, 'bukti_serah.jpg', null);
        $this->assertSame('Serah Terima', $order->fresh()->status_transaksi);
        $this->assertSame('sampai', $order->fresh()->shipping->status);
        $this->actingAs($customer)
            ->post(route('order.konfirmasi_selesai', $order->id_order))
            ->assertSessionHas('success', 'Terima kasih! Pesanan selesai. Pembayaran langsung telah diterima showroom.');

        $this->assertSame('Selesai', $order->fresh()->status_transaksi);
        $this->assertSame('sampai', $order->fresh()->shipping->status);
        $this->assertNull($order->fresh()->escrow_released_at);
        $this->assertSame(0.0, (float) $profile->fresh()->saldo_tersedia);
        $this->assertSame(0, SaldoLedger::where('id_order', $order->id_order)->count());
    }

    public function test_showroom_order_page_explains_pending_and_expired_orders(): void
    {
        [$seller] = $this->makeShowroomWithProfile();
        [$customer, $custRow] = $this->makeCustomerUser();
        $pendingUnit = $this->makeProduk($seller);
        $expiredUnit = $this->makeProduk($seller);

        foreach ([
            [
                'id' => 'PN' . random_int(1000, 9999),
                'unit' => $pendingUnit,
                'status' => 'Menunggu Pembayaran',
                'order_status' => 'pending',
                'payment_status' => 'pending',
                'expired_at' => now()->addDay(),
            ],
            [
                'id' => 'EX' . random_int(1000, 9999),
                'unit' => $expiredUnit,
                'status' => 'Kedaluwarsa',
                'order_status' => 'canceled',
                'payment_status' => 'expired',
                'expired_at' => now()->subDay(),
            ],
        ] as $fixture) {
            Order::create([
                'id_order' => $fixture['id'],
                'id_customer' => $custRow->id_customer,
                'id_user' => $customer->id_user,
                'penjual_id' => $seller->id_user,
                'subtotal' => $fixture['unit']->harga,
                'total' => $fixture['unit']->harga,
                'status' => $fixture['order_status'],
                'status_transaksi' => $fixture['status'],
                'expired_at' => $fixture['expired_at'],
            ]);
            OrderItem::create([
                'id_order' => $fixture['id'],
                'id_produk' => $fixture['unit']->id_produk,
                'quantity' => 1,
                'harga' => $fixture['unit']->harga,
            ]);
            Payment::create([
                'id_order' => $fixture['id'],
                'metode' => 'midtrans',
                'status' => $fixture['payment_status'],
                'no_invoice' => $fixture['id'] . '-' . time(),
                'snap_token' => 'dummy-token',
            ]);
        }

        $this->actingAs($seller)
            ->get(route('penjual.pesanan.index'))
            ->assertOk()
            ->assertSee('Menunggu pembayaran pelanggan. Aksi serah terima tersedia setelah pembayaran berhasil.')
            ->assertSee('Pesanan kedaluwarsa dan tidak dapat diproses.');
    }

    public function test_topsis_service_formula_remains_intact(): void
    {
        $svc = app(TopsisService::class);
        $res = $svc->hitung([
            ['id_produk' => 'A1', 'kode_alternatif' => 'A1', 'nama_motor' => 'Motor A', 'C1' => 5, 'C2' => 4, 'C3' => 2, 'C4' => 3],
            ['id_produk' => 'A2', 'kode_alternatif' => 'A2', 'nama_motor' => 'Motor B', 'C1' => 2, 'C2' => 2, 'C3' => 5, 'C4' => 2],
        ], 'test');

        $this->assertCount(2, $res['ranking']);
        $this->assertEquals('A1', $res['ranking'][0]['id_produk']);
        $this->assertGreaterThan($res['ranking'][1]['nilai_preferensi'], $res['ranking'][0]['nilai_preferensi']);
    }
}
