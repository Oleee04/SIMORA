<?php

namespace App\Services;

use App\Models\Notifikasi;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PencairanDana;
use App\Models\PlatformSetting;
use App\Models\Produk;
use App\Models\SaldoLedger;
use App\Models\Shipping;
use App\Models\ShowroomProfile;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class EscrowService
{
    private const LATE_PAYMENT_REVIEW_REASON = 'Pembayaran Midtrans terverifikasi setelah pesanan tidak dapat diproses otomatis. Perlu pemeriksaan dan refund manual.';

    public function __construct(private MidtransRefundGateway $midtransRefundGateway) {}

    /**
     * Lepas otomatis unit dari order Menunggu Pembayaran yang sudah kedaluwarsa.
     */
    public function releaseExpiredOrders(): int
    {
        $expiredOrders = Order::with('orderItems.produk')
            ->where('status_transaksi', 'Menunggu Pembayaran')
            ->whereNotNull('expired_at')
            ->where('expired_at', '<', now())
            ->get();

        $count = 0;
        foreach ($expiredOrders as $order) {
            DB::transaction(function () use ($order, &$count) {
                $locked = Order::where('id_order', $order->id_order)->lockForUpdate()->first();
                if (!$locked || $locked->status_transaksi !== 'Menunggu Pembayaran') {
                    return;
                }

                $locked->update([
                    'status' => 'canceled',
                    'status_transaksi' => 'Kedaluwarsa',
                ]);

                $payment = Payment::where('id_order', $locked->id_order)
                    ->where('status', 'pending')
                    ->lockForUpdate()
                    ->first();
                if ($payment) {
                    $payment->update(['status' => 'expired']);
                }

                foreach ($order->orderItems as $item) {
                    if ($item->produk) {
                        $produk = Produk::where('id_produk', $item->id_produk)->lockForUpdate()->first();
                        if ($produk) {
                            $produk->update([
                                'stok' => (int) $produk->stok + (int) $item->quantity,
                                'status' => 'Tersedia',
                                'status_iklan' => 'Tayang',
                            ]);
                        }
                    }
                }
                $count++;
            });
        }

        return $count;
    }

    /**
     * Tahan dana di escrow SIMORA saat pembayaran Midtrans berhasil (IDEMPOTEN — aman dari notifikasi berulang).
     */
    public function holdEscrowOnPayment(Order $order, string $actorId = 'MIDTRANS'): bool
    {
        return DB::transaction(function () use ($order, $actorId) {
            $lockedOrder = Order::with('orderItems.produk')
                ->where('id_order', $order->id_order)
                ->lockForUpdate()
                ->firstOrFail();

            $idemKey = 'escrow_hold_' . $lockedOrder->id_order;

            // Cek idempoten: jika sudah pernah ditahan, jangan pernah tambah saldo lagi!
            if ($lockedOrder->escrow_held_at !== null || SaldoLedger::where('idempotency_key', $idemKey)->exists()) {
                return false;
            }

            if (
                $lockedOrder->status !== 'pending'
                || $lockedOrder->status_transaksi !== 'Menunggu Pembayaran'
                || ($lockedOrder->expired_at !== null && $lockedOrder->expired_at->lte(now()))
            ) {
                return false;
            }

            $penjualId = $lockedOrder->penjual_id
                ?: optional(optional($lockedOrder->orderItems->first())->produk)->id_user;

            if (!$penjualId) {
                throw new RuntimeException('Showroom penjual untuk order ' . $lockedOrder->id_order . ' tidak ditemukan.');
            }

            $profile = ShowroomProfile::where('id_user', $penjualId)->lockForUpdate()->first();
            if (!$profile) {
                $profile = ShowroomProfile::create([
                    'id_user' => $penjualId,
                    'nama_showroom' => 'Showroom ' . $penjualId,
                    'slug' => 'showroom-' . strtolower($penjualId),
                    'saldo_tersedia' => 0,
                    'saldo_ditahan' => 0,
                ]);
                $profile = ShowroomProfile::where('id', $profile->id)->lockForUpdate()->first();
            }

            $komisiPersen = PlatformSetting::getKomisiPersen();
            $komisiNominal = round(((float) $lockedOrder->subtotal) * ($komisiPersen / 100), 2);
            $danaBersih = max(0.0, round(((float) $lockedOrder->total) - $komisiNominal, 2));

            $ditahanSebelum = (float) $profile->saldo_ditahan;
            $ditahanSesudah = round($ditahanSebelum + $danaBersih, 2);
            $tersedia = (float) $profile->saldo_tersedia;

            $profile->update(['saldo_ditahan' => $ditahanSesudah]);

            SaldoLedger::create([
                'id_user' => $penjualId,
                'id_order' => $lockedOrder->id_order,
                'tipe' => 'escrow_masuk',
                'nominal' => $danaBersih,
                'saldo_tersedia_sebelum' => $tersedia,
                'saldo_tersedia_sesudah' => $tersedia,
                'saldo_ditahan_sebelum' => $ditahanSebelum,
                'saldo_ditahan_sesudah' => $ditahanSesudah,
                'keterangan' => 'Pembayaran Midtrans diterima & ditahan di escrow SIMORA untuk Order #' . $lockedOrder->id_order,
                'idempotency_key' => $idemKey,
                'created_by' => $actorId,
                'created_at' => now(),
            ]);

            $lockedOrder->update([
                'penjual_id' => $penjualId,
                'status' => 'paid',
                'status_transaksi' => 'Dibayar',
                'komisi_persen' => $komisiPersen,
                'komisi_nominal' => $komisiNominal,
                'dana_bersih_penjual' => $danaBersih,
                'dibayar_at' => now(),
                'escrow_held_at' => now(),
            ]);

            foreach ($lockedOrder->orderItems as $item) {
                if ($item->produk) {
                    $item->produk->update([
                        'status' => (int) $item->produk->stok > 0 ? 'Tersedia' : 'Dipesan',
                        'status_iklan' => (int) $item->produk->stok > 0 ? 'Tayang' : 'Dipesan',
                    ]);
                }
            }

            Notifikasi::kirim(
                $penjualId,
                'pesanan',
                'Pembayaran Diterima — Order #' . $lockedOrder->id_order,
                'Dana Rp ' . number_format($danaBersih, 0, ',', '.') . ' ditahan di escrow SIMORA. Silakan proses pengiriman atau siapkan unit untuk diambil.',
                route('penjual.pesanan.index')
            );

            return true;
        });
    }

    /**
     * Catat pembayaran sukses hanya ke escrow bila order masih menunggu pembayaran.
     * Pembayaran untuk order yang sudah ditutup masuk antrean pemeriksaan Admin.
     */
    public function recordSuccessfulPayment(Order $order, string $actorId = 'MIDTRANS'): bool
    {
        if ($this->holdEscrowOnPayment($order, $actorId)) {
            return true;
        }

        $latestOrder = Order::findOrFail($order->id_order);
        if ($latestOrder->escrow_held_at !== null) {
            return true;
        }

        $this->flagSuccessfulPaymentForManualReview($latestOrder, $actorId);

        return Order::where('id_order', $order->id_order)
            ->whereNotNull('escrow_held_at')
            ->exists();
    }

    private function flagSuccessfulPaymentForManualReview(Order $order, string $actorId): void
    {
        $shouldNotifyAdmins = DB::transaction(function () use ($order, $actorId) {
            $locked = Order::with('orderItems.produk')
                ->where('id_order', $order->id_order)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->escrow_held_at !== null) {
                return false;
            }

            $existingReason = (string) $locked->sengketa_alasan;
            if (Str::contains($existingReason, self::LATE_PAYMENT_REVIEW_REASON)) {
                return false;
            }

            if (in_array($locked->status_transaksi, ['Selesai', 'Refund'], true)) {
                return false;
            }

            $expiredWhilePending = $locked->status_transaksi === 'Menunggu Pembayaran'
                && $locked->expired_at !== null
                && $locked->expired_at->lte(now());
            $alreadyClosed = in_array($locked->status_transaksi, ['Kedaluwarsa', 'Dibatalkan'], true)
                || $locked->status === 'canceled';

            if ($expiredWhilePending) {
                foreach ($locked->orderItems as $item) {
                    $produk = Produk::where('id_produk', $item->id_produk)->lockForUpdate()->first();
                    if (!$produk) {
                        continue;
                    }

                    $produk->update([
                        'stok' => (int) $produk->stok + (int) $item->quantity,
                        'status' => 'Tersedia',
                        'status_iklan' => 'Tayang',
                    ]);
                }
            }

            $reasons = array_filter([$existingReason, self::LATE_PAYMENT_REVIEW_REASON]);
            $updates = [
                'status_transaksi' => 'Sengketa',
                'sengketa_alasan' => implode("\n\n", array_unique($reasons)),
                'sengketa_dibuka_oleh' => $locked->sengketa_dibuka_oleh ?: $actorId,
                'sengketa_dibuka_at' => $locked->sengketa_dibuka_at ?: now(),
            ];
            if ($expiredWhilePending || $alreadyClosed) {
                $updates['status'] = 'canceled';
            }

            $locked->update($updates);

            return true;
        });

        if (!$shouldNotifyAdmins) {
            return;
        }

        $adminIds = User::where('role', '0')
            ->where('status', 1)
            ->pluck('id_user');

        foreach ($adminIds as $adminId) {
            Notifikasi::kirim(
                (string) $adminId,
                'pesanan',
                'Pembayaran Perlu Diperiksa — Order #' . $order->id_order,
                'Midtrans mengonfirmasi pembayaran, tetapi pesanan sudah tidak dapat diproses otomatis. Dana tidak masuk escrow; periksa dan lakukan tindak lanjut manual.',
                route('backend.refund.index')
            );
        }
    }

    /**
     * Showroom menandai unit mulai dikirim dan menyimpan nomor resi.
     */
    public function markDispatched(Order $order, string $penjualId, string $noresi): void
    {
        DB::transaction(function () use ($order, $penjualId, $noresi) {
            $locked = Order::where('id_order', $order->id_order)->lockForUpdate()->firstOrFail();

            if ($locked->penjual_id !== $penjualId) {
                throw new RuntimeException('Anda tidak berhak memproses pesanan milik showroom lain.');
            }
            if ($locked->status_transaksi !== 'Dibayar') {
                throw new RuntimeException('Pesanan harus berstatus Dibayar sebelum dapat dikirim.');
            }

            $shipping = Shipping::where('id_order', $locked->id_order)->lockForUpdate()->first();
            if (!$shipping) {
                throw new RuntimeException('Informasi pengiriman pesanan tidak ditemukan.');
            }
            if ($shipping->isPickup()) {
                throw new RuntimeException('Pesanan ambil di showroom tidak menggunakan status pengiriman.');
            }
            if (trim($noresi) === '') {
                throw new RuntimeException('Nomor resi wajib diisi untuk pengiriman ke alamat.');
            }

            $shipping->noresi = trim($noresi);
            $shipping->status = 'sedang dikirim';
            $shipping->save();

            $locked->update([
                'status' => 'shipped',
                'status_transaksi' => 'Dikirim',
            ]);

            if ($locked->id_user) {
                Notifikasi::kirim(
                    $locked->id_user,
                    'pesanan',
                    'Pesanan Dikirim — Order #' . $locked->id_order,
                    'Showroom telah mengirim unit Anda. Nomor resi: ' . $shipping->noresi . '.',
                    route('order.detail', $locked->id_order)
                );
            }
        });
    }

    /**
     * Showroom mencatat serah terima unit beserta bukti untuk konfirmasi customer.
     */
    public function markHandover(
        Order $order,
        string $penjualId,
        ?string $buktiPath,
        ?string $catatan
    ): void
    {
        DB::transaction(function () use ($order, $penjualId, $buktiPath, $catatan) {
            $locked = Order::where('id_order', $order->id_order)->lockForUpdate()->firstOrFail();

            if ($locked->penjual_id !== $penjualId) {
                throw new RuntimeException('Anda tidak berhak memproses pesanan milik showroom lain.');
            }

            $shipping = Shipping::where('id_order', $locked->id_order)->lockForUpdate()->first();
            if (!$shipping) {
                throw new RuntimeException('Informasi pengiriman pesanan tidak ditemukan.');
            }

            $isPickup = $shipping->isPickup();
            $expectedStatus = $isPickup ? 'Dibayar' : 'Dikirim';
            if ($locked->status_transaksi !== $expectedStatus) {
                throw new RuntimeException($isPickup
                    ? 'Serah terima hanya dapat dicatat setelah pembayaran terkonfirmasi.'
                    : 'Serah terima hanya dapat dicatat setelah pesanan berstatus Dikirim.');
            }
            if (!$isPickup && trim((string) $shipping->noresi) === '') {
                throw new RuntimeException('Nomor resi harus disimpan sebelum mencatat serah terima.');
            }

            $shipping->status = 'sampai';
            $shipping->save();
            $locked->update([
                'status' => 'shipped',
                'status_transaksi' => 'Serah Terima',
                'serah_terima_at' => now(),
                'bukti_serah_terima' => $buktiPath,
                'catatan_serah_terima' => $catatan,
            ]);

            if ($locked->id_user) {
                $isDirectPayment = Payment::where('id_order', $locked->id_order)
                    ->where('metode', 'tunai')
                    ->exists();
                Notifikasi::kirim(
                    $locked->id_user,
                    'pesanan',
                    'Unit Diserahterimakan — Order #' . $locked->id_order,
                    $isDirectPayment
                        ? 'Showroom telah mencatat serah terima unit. Silakan cek unit dan konfirmasi pesanan setelah diterima.'
                        : 'Showroom telah mencatat serah terima unit. Silakan cek unit dan konfirmasi penerimaan untuk menyelesaikan transaksi.',
                    route('order.detail', $locked->id_order)
                );
            }
        });
    }

    /**
     * Showroom confirms that it received an in-person payment from the buyer.
     */
    public function confirmShowroomPayment(Order $order, string $penjualId): void
    {
        DB::transaction(function () use ($order, $penjualId) {
            $locked = Order::where('id_order', $order->id_order)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->penjual_id !== $penjualId) {
                throw new RuntimeException('Anda tidak berhak memproses pesanan milik showroom lain.');
            }
            if (
                $locked->status_transaksi !== 'Menunggu Pembayaran'
                || ($locked->expired_at !== null && $locked->expired_at->lte(now()))
            ) {
                throw new RuntimeException('Pesanan tidak lagi menunggu pembayaran atau sudah kedaluwarsa.');
            }

            $payment = Payment::where('id_order', $locked->id_order)
                ->lockForUpdate()
                ->first();
            if (!$payment || $payment->metode !== 'tunai' || $payment->status !== 'pending') {
                throw new RuntimeException('Konfirmasi showroom hanya tersedia untuk pembayaran langsung yang masih menunggu.');
            }

            $payment->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);
            $locked->update([
                'status' => 'paid',
                'status_transaksi' => 'Dibayar',
                'dibayar_at' => now(),
            ]);

            if ($locked->id_user) {
                Notifikasi::kirim(
                    $locked->id_user,
                    'pesanan',
                    'Pembayaran Dikonfirmasi Showroom — Order #' . $locked->id_order,
                    'Showroom telah mengonfirmasi pembayaran langsung Anda. Silakan lanjutkan proses serah terima unit.',
                    route('order.detail', $locked->id_order)
                );
            }
        });
    }

    /**
     * Customer mengonfirmasi terima unit (atau Admin memutuskan cair ke showroom) -> dana pindah dari saldo_ditahan ke saldo_tersedia.
     */
    public function confirmAndReleaseEscrow(Order $order, string $actorId, ?string $keputusanAdmin = null): bool
    {
        return DB::transaction(function () use ($order, $actorId, $keputusanAdmin) {
            $locked = Order::with('orderItems.produk')
                ->where('id_order', $order->id_order)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status_transaksi === 'Selesai') {
                return false;
            }

            $idemKey = 'escrow_release_' . $locked->id_order;
            if ($locked->escrow_released_at !== null || SaldoLedger::where('idempotency_key', $idemKey)->exists()) {
                return false;
            }

            if ($locked->escrow_held_at === null) {
                $payment = Payment::where('id_order', $locked->id_order)
                    ->lockForUpdate()
                    ->first();

                if (
                    $keputusanAdmin === null
                    && $locked->status_transaksi === 'Serah Terima'
                    && $payment
                    && $payment->metode === 'tunai'
                    && $payment->status === 'paid'
                ) {
                    $locked->update([
                        'status' => 'completed',
                        'status_transaksi' => 'Selesai',
                        'dikonfirmasi_at' => now(),
                    ]);
                    Shipping::where('id_order', $locked->id_order)->update(['status' => 'sampai']);

                    foreach ($locked->orderItems as $item) {
                        $produk = Produk::where('id_produk', $item->id_produk)->lockForUpdate()->first();
                        if ($produk) {
                            $produk->update([
                                'status' => (int) $produk->stok > 0 ? 'Tersedia' : 'Terjual',
                                'status_iklan' => (int) $produk->stok > 0 ? 'Tayang' : 'Terjual',
                            ]);
                        }
                    }

                    if ($locked->penjual_id) {
                        Notifikasi::kirim(
                            $locked->penjual_id,
                            'pesanan',
                            'Pesanan Selesai — Order #' . $locked->id_order,
                            'Pembeli telah mengonfirmasi penerimaan unit. Pembayaran langsung sebelumnya telah dikonfirmasi showroom.',
                            route('penjual.pesanan.index')
                        );
                    }

                    return true;
                }

                throw new RuntimeException('Order belum memiliki dana yang ditahan di escrow.');
            }

            $allowedStatuses = $keputusanAdmin === null
                ? ['Serah Terima']
                : ['Dibayar', 'Dikirim', 'Serah Terima', 'Sengketa'];
            if (!in_array($locked->status_transaksi, $allowedStatuses, true)) {
                throw new RuntimeException('Status pesanan tidak valid untuk penyelesaian transaksi.');
            }

            $profile = ShowroomProfile::where('id_user', $locked->penjual_id)->lockForUpdate()->firstOrFail();
            $danaBersih = (float) $locked->dana_bersih_penjual;

            $ditahanSebelum = (float) $profile->saldo_ditahan;
            $ditahanSesudah = max(0.0, round($ditahanSebelum - $danaBersih, 2));
            $tersediaSebelum = (float) $profile->saldo_tersedia;
            $tersediaSesudah = round($tersediaSebelum + $danaBersih, 2);

            $profile->update([
                'saldo_ditahan' => $ditahanSesudah,
                'saldo_tersedia' => $tersediaSesudah,
            ]);

            SaldoLedger::create([
                'id_user' => $locked->penjual_id,
                'id_order' => $locked->id_order,
                'tipe' => 'escrow_cair',
                'nominal' => $danaBersih,
                'saldo_tersedia_sebelum' => $tersediaSebelum,
                'saldo_tersedia_sesudah' => $tersediaSesudah,
                'saldo_ditahan_sebelum' => $ditahanSebelum,
                'saldo_ditahan_sesudah' => $ditahanSesudah,
                'keterangan' => $keputusanAdmin
                    ? 'Dana dilepas ke saldo showroom atas keputusan Admin (Order #' . $locked->id_order . ')'
                    : 'Pembeli konfirmasi terima unit — dana cair ke saldo showroom (Order #' . $locked->id_order . ')',
                'idempotency_key' => $idemKey,
                'created_by' => $actorId,
                'created_at' => now(),
            ]);

            $updateData = [
                'status' => 'completed',
                'status_transaksi' => 'Selesai',
                'dikonfirmasi_at' => now(),
                'escrow_released_at' => now(),
            ];
            if ($keputusanAdmin !== null) {
                $updateData['keputusan_admin'] = $keputusanAdmin;
                $updateData['diputuskan_oleh'] = $actorId;
                $updateData['diputuskan_at'] = now();
            }

            $locked->update($updateData);
            if ($keputusanAdmin === null) {
                Shipping::where('id_order', $locked->id_order)->update(['status' => 'sampai']);
            }

            foreach ($locked->orderItems as $item) {
                if ($item->produk) {
                    $produk = Produk::where('id_produk', $item->id_produk)->lockForUpdate()->first();
                    if (!$produk) {
                        continue;
                    }

                    $produk->update([
                        'status' => (int) $produk->stok > 0 ? 'Tersedia' : 'Terjual',
                        'status_iklan' => (int) $produk->stok > 0 ? 'Tayang' : 'Terjual',
                    ]);
                }
            }

            Notifikasi::kirim(
                $locked->penjual_id,
                'saldo',
                'Dana Masuk Saldo Showroom — Order #' . $locked->id_order,
                'Rp ' . number_format($danaBersih, 0, ',', '.') . ' telah masuk ke Saldo Tersedia dan siap diajukan pencairan.',
                route('penjual.saldo.index')
            );

            return true;
        });
    }

    /**
     * Pembeli membuka Sengketa sebelum konfirmasi selesai.
     */
    public function openDispute(Order $order, string $actorId, string $alasan, ?string $buktiPath): void
    {
        DB::transaction(function () use ($order, $actorId, $alasan, $buktiPath) {
            $locked = Order::where('id_order', $order->id_order)->lockForUpdate()->firstOrFail();
            $payment = Payment::where('id_order', $locked->id_order)->first();

            if ($locked->escrow_released_at !== null) {
                throw new RuntimeException('Sengketa tidak dapat dibuka karena transaksi sudah selesai dan dana sudah cair.');
            }
            if ($payment && $payment->metode === 'tunai') {
                throw new RuntimeException('Pembayaran langsung tidak ditahan oleh escrow SIMORA. Hubungi showroom untuk penyelesaian kendala.');
            }
            if (!in_array($locked->status_transaksi, ['Dibayar', 'Dikirim', 'Serah Terima'], true)) {
                throw new RuntimeException('Sengketa hanya dapat dibuka pada pesanan berstatus Dibayar, Dikirim, atau Serah Terima.');
            }

            $locked->update([
                'status_transaksi' => 'Sengketa',
                'sengketa_alasan' => $alasan,
                'sengketa_bukti' => $buktiPath,
                'sengketa_dibuka_oleh' => $actorId,
                'sengketa_dibuka_at' => now(),
            ]);
        });
    }

    /**
     * Refund oleh Admin SEBELUM dana cair ke saldo showroom.
     */
    public function processRefundByAdmin(Order $order, string $adminId, string $alasan, ?string $buktiPath): bool
    {
        return DB::transaction(function () use ($order, $adminId, $alasan, $buktiPath) {
            $locked = Order::with('orderItems.produk')
                ->where('id_order', $order->id_order)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->escrow_released_at !== null) {
                throw new RuntimeException('Refund ditolak: dana sudah cair ke saldo showroom.');
            }
            if (!in_array($locked->status_transaksi, ['Dibayar', 'Dikirim', 'Serah Terima', 'Sengketa'], true)) {
                throw new RuntimeException('Status pesanan tidak memenuhi syarat Refund.');
            }

            $idemKey = 'refund_' . $locked->id_order;
            if (SaldoLedger::where('idempotency_key', $idemKey)->exists()) {
                return false;
            }

            $payment = Payment::where('id_order', $locked->id_order)
                ->lockForUpdate()
                ->first();
            if (!$payment || $payment->status !== 'paid' || empty($payment->no_invoice)) {
                throw new RuntimeException('Refund gagal: pembayaran Midtrans belum terverifikasi atau datanya tidak lengkap.');
            }

            $refundAmount = (int) round((float) $locked->total);
            if ($refundAmount < 1) {
                throw new RuntimeException('Refund gagal: nominal pesanan tidak valid.');
            }

            $refundKey = 'simora_refund_' . preg_replace('/[^A-Za-z0-9_-]/', '_', $locked->id_order);
            $midtransTransactionId = $payment->midtrans_transaction_id ?: $payment->no_invoice;
            $refundResponse = $this->midtransRefundGateway->refund(
                $midtransTransactionId,
                $refundKey,
                $refundAmount,
                $alasan
            );

            $responseOrderId = (string) ($refundResponse->order_id ?? '');
            if (
                (string) ($refundResponse->status_code ?? '') !== '200'
                || (string) ($refundResponse->transaction_status ?? '') !== 'refund'
                || abs((float) ($refundResponse->refund_amount ?? 0) - $refundAmount) > 0.01
                || ($responseOrderId !== '' && $responseOrderId !== $payment->no_invoice)
                || (!empty($refundResponse->refund_key) && $refundResponse->refund_key !== $refundKey)
            ) {
                throw new RuntimeException('Midtrans belum mengonfirmasi refund penuh. Pesanan tetap dalam antrean sengketa.');
            }

            $payment->status = 'refunded';
            if (!empty($refundResponse->transaction_id)) {
                $payment->midtrans_transaction_id = $refundResponse->transaction_id;
            }
            $payment->save();

            $profile = ShowroomProfile::where('id_user', $locked->penjual_id)->lockForUpdate()->first();
            $danaDitahanOrder = (float) $locked->dana_bersih_penjual;
            $stockWasReserved = $locked->escrow_held_at !== null;

            if ($profile && $locked->escrow_held_at !== null) {
                $ditahanSebelum = (float) $profile->saldo_ditahan;
                $ditahanSesudah = max(0.0, round($ditahanSebelum - $danaDitahanOrder, 2));
                $tersedia = (float) $profile->saldo_tersedia;

                $profile->update(['saldo_ditahan' => $ditahanSesudah]);

                SaldoLedger::create([
                    'id_user' => $locked->penjual_id,
                    'id_order' => $locked->id_order,
                    'tipe' => 'refund_pembeli',
                    'nominal' => $danaDitahanOrder,
                    'saldo_tersedia_sebelum' => $tersedia,
                    'saldo_tersedia_sesudah' => $tersedia,
                    'saldo_ditahan_sebelum' => $ditahanSebelum,
                    'saldo_ditahan_sesudah' => $ditahanSesudah,
                    'keterangan' => 'Refund ke pembeli diproses Admin untuk Order #' . $locked->id_order . ': ' . Str::limit($alasan, 120),
                    'idempotency_key' => $idemKey,
                    'created_by' => $adminId,
                    'created_at' => now(),
                ]);
            }

            $locked->update([
                'status' => 'canceled',
                'status_transaksi' => 'Refund',
                'refund_alasan' => $alasan,
                'refund_bukti' => $buktiPath,
                'refund_at' => now(),
                'keputusan_admin' => 'Refund ke pembeli: ' . $alasan,
                'diputuskan_oleh' => $adminId,
                'diputuskan_at' => now(),
            ]);

            if ($stockWasReserved) {
                foreach ($locked->orderItems as $item) {
                    if ($item->produk) {
                        $produk = Produk::where('id_produk', $item->id_produk)->lockForUpdate()->first();
                        if (!$produk) {
                            continue;
                        }

                        $produk->update([
                            'stok' => (int) $produk->stok + (int) $item->quantity,
                            'status' => 'Tersedia',
                            'status_iklan' => 'Tayang',
                        ]);
                    }
                }
            }

            if ($locked->id_user) {
                Notifikasi::kirim(
                    $locked->id_user,
                    'pesanan',
                    'Refund Disetujui — Order #' . $locked->id_order,
                    'Admin telah memproses pengembalian dana untuk Order #' . $locked->id_order . '.',
                    route('order.detail', $locked->id_order)
                );
            }

            return true;
        });
    }

    /**
     * Penjual mengajukan pencairan dana (atomik: langsung potong saldo_tersedia agar tidak bisa pencairan ganda / melebihi saldo).
     */
    public function requestPayout(string $penjualId, float $nominal): PencairanDana
    {
        return DB::transaction(function () use ($penjualId, $nominal) {
            $profile = ShowroomProfile::where('id_user', $penjualId)->lockForUpdate()->firstOrFail();

            if (!$profile->hasBankAccount()) {
                throw new RuntimeException('Lengkapi data Rekening Bank showroom terlebih dahulu sebelum mengajukan pencairan.');
            }

            $nominal = round($nominal, 2);
            if ($nominal < 10000) {
                throw new RuntimeException('Nominal pencairan minimal Rp 10.000.');
            }

            $tersediaSebelum = (float) $profile->saldo_tersedia;
            if ($nominal > $tersediaSebelum) {
                throw new RuntimeException('Nominal pencairan melebihi Saldo Tersedia Anda (Rp ' . number_format($tersediaSebelum, 0, ',', '.') . ').');
            }

            $tersediaSesudah = round($tersediaSebelum - $nominal, 2);
            $ditahan = (float) $profile->saldo_ditahan;

            $profile->update(['saldo_tersedia' => $tersediaSesudah]);

            $kode = 'WD' . date('ymd') . strtoupper(Str::random(4));
            $pencairan = PencairanDana::create([
                'kode_pencairan' => $kode,
                'id_user' => $penjualId,
                'nominal' => $nominal,
                'nama_bank' => $profile->nama_bank,
                'nomor_rekening' => $profile->nomor_rekening,
                'atas_nama_rekening' => $profile->atas_nama_rekening,
                'status' => 'menunggu',
            ]);

            SaldoLedger::create([
                'id_user' => $penjualId,
                'pencairan_id' => $pencairan->id,
                'tipe' => 'pencairan_ajukan',
                'nominal' => -$nominal,
                'saldo_tersedia_sebelum' => $tersediaSebelum,
                'saldo_tersedia_sesudah' => $tersediaSesudah,
                'saldo_ditahan_sebelum' => $ditahan,
                'saldo_ditahan_sesudah' => $ditahan,
                'keterangan' => 'Pengajuan pencairan ' . $kode . ' ke ' . $profile->nama_bank . ' ' . $profile->nomor_rekening,
                'idempotency_key' => 'payout_req_' . $pencairan->id,
                'created_by' => $penjualId,
                'created_at' => now(),
            ]);

            return $pencairan;
        });
    }

    /**
     * Admin menyetujui pencairan dana dan mengunggah bukti transfer.
     */
    public function approvePayoutByAdmin(PencairanDana $pencairan, string $adminId, string $buktiPath, ?string $catatan): void
    {
        DB::transaction(function () use ($pencairan, $adminId, $buktiPath, $catatan) {
            $locked = PencairanDana::where('id', $pencairan->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== 'menunggu') {
                throw new RuntimeException('Pengajuan pencairan ini sudah diproses sebelumnya.');
            }

            $profile = ShowroomProfile::where('id_user', $locked->id_user)->lockForUpdate()->firstOrFail();

            $locked->update([
                'status' => 'selesai',
                'bukti_transfer' => $buktiPath,
                'catatan_admin' => $catatan,
                'diproses_oleh' => $adminId,
                'diproses_at' => now(),
            ]);

            SaldoLedger::create([
                'id_user' => $locked->id_user,
                'pencairan_id' => $locked->id,
                'tipe' => 'pencairan_selesai',
                'nominal' => 0,
                'saldo_tersedia_sebelum' => $profile->saldo_tersedia,
                'saldo_tersedia_sesudah' => $profile->saldo_tersedia,
                'saldo_ditahan_sebelum' => $profile->saldo_ditahan,
                'saldo_ditahan_sesudah' => $profile->saldo_ditahan,
                'keterangan' => 'Pencairan ' . $locked->kode_pencairan . ' (Rp ' . number_format((float) $locked->nominal, 0, ',', '.') . ') selesai ditransfer Admin.',
                'idempotency_key' => 'payout_done_' . $locked->id,
                'created_by' => $adminId,
                'created_at' => now(),
            ]);

            Notifikasi::kirim(
                $locked->id_user,
                'saldo',
                'Pencairan Dana Selesai — ' . $locked->kode_pencairan,
                'Dana sebesar Rp ' . number_format((float) $locked->nominal, 0, ',', '.') . ' telah ditransfer ke rekening Anda.',
                route('penjual.saldo.index')
            );
        });
    }

    /**
     * Admin menolak pencairan dana -> kembalikan nominal ke saldo_tersedia showroom.
     */
    public function rejectPayoutByAdmin(PencairanDana $pencairan, string $adminId, string $alasan): void
    {
        DB::transaction(function () use ($pencairan, $adminId, $alasan) {
            $locked = PencairanDana::where('id', $pencairan->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== 'menunggu') {
                throw new RuntimeException('Pengajuan pencairan ini sudah diproses sebelumnya.');
            }

            $profile = ShowroomProfile::where('id_user', $locked->id_user)->lockForUpdate()->firstOrFail();
            $tersediaSebelum = (float) $profile->saldo_tersedia;
            $tersediaSesudah = round($tersediaSebelum + (float) $locked->nominal, 2);

            $profile->update(['saldo_tersedia' => $tersediaSesudah]);

            $locked->update([
                'status' => 'ditolak',
                'catatan_admin' => $alasan,
                'diproses_oleh' => $adminId,
                'diproses_at' => now(),
            ]);

            SaldoLedger::create([
                'id_user' => $locked->id_user,
                'pencairan_id' => $locked->id,
                'tipe' => 'pencairan_ditolak',
                'nominal' => (float) $locked->nominal,
                'saldo_tersedia_sebelum' => $tersediaSebelum,
                'saldo_tersedia_sesudah' => $tersediaSesudah,
                'saldo_ditahan_sebelum' => $profile->saldo_ditahan,
                'saldo_ditahan_sesudah' => $profile->saldo_ditahan,
                'keterangan' => 'Pencairan ' . $locked->kode_pencairan . ' ditolak Admin (saldo dikembalikan): ' . Str::limit($alasan, 100),
                'idempotency_key' => 'payout_reject_' . $locked->id,
                'created_by' => $adminId,
                'created_at' => now(),
            ]);
        });
    }
}
