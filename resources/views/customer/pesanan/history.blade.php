@extends('layouts.app')

@section('content')

<style>
    .history-page {
        --hp-surface: #141418;
        --hp-surface-2: #1b1b22;
        --hp-surface-hover: #22222b;
        --hp-border: rgba(255, 255, 255, 0.09);
        --hp-text: #f8fafc;
        --hp-text-sub: #cbd5e1;
        --hp-text-muted: #94a3b8;
        --hp-shadow: 0 14px 32px rgba(0, 0, 0, .35);
        --hp-red-soft: rgba(225, 29, 46, .14);
        --hp-red-border: rgba(225, 29, 46, .32);
        --hp-paid-bg: rgba(22, 163, 74, .16);
        --hp-paid-text: #4ade80;
        --hp-warn-bg: rgba(245, 158, 11, .16);
        --hp-warn-text: #fbbf24;
        --hp-send-bg: rgba(249, 115, 22, .16);
        --hp-send-text: #fb923c;
        --hp-cancel-bg: rgba(225, 29, 46, .16);
        --hp-cancel-text: #ff5b69;
        --hp-default-bg: rgba(148, 163, 184, .14);
        --hp-default-text: #cbd5e1;
        --hp-line: rgba(255, 255, 255, 0.16);
        max-width: 1120px;
        margin: 0 auto;
        padding: 8px 0 36px;
    }

    html[data-theme="light"] .history-page {
        --hp-surface: #ffffff;
        --hp-surface-2: #f8fafc;
        --hp-surface-hover: #f1f5f9;
        --hp-border: #e5e7eb;
        --hp-text: #0f172a;
        --hp-text-sub: #334155;
        --hp-text-muted: #64748b;
        --hp-shadow: 0 10px 24px rgba(15, 23, 42, .05);
        --hp-red-soft: #fff1f2;
        --hp-red-border: rgba(225, 29, 46, .2);
        --hp-paid-bg: #ecfff3;
        --hp-paid-text: #159447;
        --hp-warn-bg: #fff8e6;
        --hp-warn-text: #b77900;
        --hp-send-bg: #fff4e8;
        --hp-send-text: #d36b00;
        --hp-cancel-bg: #fff1f2;
        --hp-cancel-text: #e11d2e;
        --hp-default-bg: #f1f5f9;
        --hp-default-text: #475569;
        --hp-line: #d7d7d7;
    }

    .history-header {
        margin-bottom: 18px;
    }

    .history-label {
        margin-bottom: 5px;
        color: #e11d2e;
        font-size: 11px;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: .9px;
    }

    .history-title {
        margin: 0;
        color: var(--hp-text) !important;
        font-size: 28px;
        font-weight: 900;
        line-height: 1.15;
        letter-spacing: -.8px;
    }

    .history-title span {
        color: #e11d2e;
    }

    .history-subtitle {
        margin: 8px 0 0;
        color: var(--hp-text-muted);
        font-size: 13.5px;
        line-height: 1.6;
        max-width: 660px;
    }

    .history-alert {
        border: 1px solid rgba(22, 163, 74, .35);
        background: var(--hp-paid-bg);
        color: var(--hp-paid-text);
        border-radius: 12px;
        padding: 11px 14px;
        margin-bottom: 14px;
        font-size: 12.5px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .history-error {
        border: 1px solid var(--hp-red-border);
        background: var(--hp-cancel-bg);
        color: var(--hp-cancel-text);
        border-radius: 12px;
        padding: 11px 14px;
        margin-bottom: 14px;
        font-size: 12.5px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .history-warning {
        border: 1px solid rgba(245, 158, 11, .35);
        background: var(--hp-warn-bg);
        color: var(--hp-warn-text);
        border-radius: 12px;
        padding: 11px 14px;
        margin-bottom: 14px;
        font-size: 12.5px;
        font-weight: 700;
    }

    .history-alert .close,
    .history-error .close,
    .history-warning .close {
        border: none;
        background: transparent;
        color: inherit;
        font-size: 20px;
        line-height: 1;
        opacity: .75;
    }

    .history-tabs-wrap {
        background: var(--hp-surface);
        border: 1px solid var(--hp-border);
        border-radius: 15px;
        box-shadow: var(--hp-shadow);
        margin-bottom: 16px;
        overflow-x: auto;
    }

    .history-tabs {
        display: flex;
        align-items: center;
        min-width: max-content;
    }

    .history-tab {
        border: none;
        background: transparent;
        color: var(--hp-text-muted);
        font-size: 13px;
        font-weight: 800;
        padding: 14px 20px;
        cursor: pointer;
        position: relative;
        transition: .18s ease;
        white-space: nowrap;
    }

    .history-tab:hover {
        color: var(--hp-text);
        background: var(--hp-surface-2);
    }

    .history-tab.active {
        color: #ff4757;
    }

    html[data-theme="light"] .history-tab.active {
        color: #e11d2e;
    }

    .history-tab.active::after {
        content: "";
        position: absolute;
        left: 16px;
        right: 16px;
        bottom: 0;
        height: 3px;
        border-radius: 999px 999px 0 0;
        background: #e11d2e;
    }

    .history-list {
        display: grid;
        gap: 14px;
    }

    .order-card {
        background: var(--hp-surface);
        border: 1px solid var(--hp-border);
        border-radius: 16px;
        box-shadow: var(--hp-shadow);
        overflow: hidden;
        transition: .18s ease;
    }

    .order-card:hover {
        border-color: var(--hp-red-border);
        transform: translateY(-1px);
    }

    .order-card.is-hidden {
        display: none;
    }

    .order-card-head {
        padding: 13px 16px;
        border-bottom: 1px solid var(--hp-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        background: var(--hp-surface-2);
    }

    .order-meta {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .order-icon {
        width: 36px;
        height: 36px;
        border-radius: 11px;
        background: var(--hp-red-soft);
        border: 1px solid var(--hp-red-border);
        color: #e11d2e;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        flex-shrink: 0;
    }

    .order-meta strong {
        display: block;
        color: var(--hp-text);
        font-size: 13.5px;
        font-weight: 900;
        margin-bottom: 2px;
    }

    .order-meta span {
        display: block;
        color: var(--hp-text-muted);
        font-size: 11.5px;
        font-weight: 600;
    }

    .order-status-group {
        display: flex;
        align-items: center;
        gap: 7px;
        flex-wrap: wrap;
    }

    .badge-soft {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .badge-paid {
        background: var(--hp-paid-bg);
        color: var(--hp-paid-text);
    }

    .badge-pending,
    .badge-not-sent {
        background: var(--hp-warn-bg);
        color: var(--hp-warn-text);
    }

    .badge-sending {
        background: var(--hp-send-bg);
        color: var(--hp-send-text);
    }

    .badge-arrived {
        background: var(--hp-paid-bg);
        color: var(--hp-paid-text);
    }

    .badge-canceled {
        background: var(--hp-cancel-bg);
        color: var(--hp-cancel-text);
    }

    .badge-default {
        background: var(--hp-default-bg);
        color: var(--hp-default-text);
    }

    .order-card-body {
        padding: 14px 16px;
    }

    .order-product {
        display: grid;
        grid-template-columns: 76px minmax(0, 1fr) auto;
        gap: 14px;
        align-items: center;
    }

    .product-img {
        height: 62px;
        border: 1px solid var(--hp-border);
        border-radius: 12px;
        background: var(--hp-surface-2);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 4px;
        overflow: hidden;
    }

    .product-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 8px;
        display: block;
    }

    .product-info h4 {
        margin: 0 0 5px;
        color: var(--hp-text) !important;
        font-size: 14px;
        font-weight: 900;
        line-height: 1.35;
    }

    .product-info p {
        margin: 0;
        color: var(--hp-text-muted);
        font-size: 12px;
        font-weight: 600;
        line-height: 1.45;
    }

    .order-price {
        text-align: right;
        min-width: 145px;
    }

    .order-price span {
        display: block;
        color: var(--hp-text-muted);
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .order-price strong {
        display: block;
        color: #ff4757;
        font-size: 15.5px;
        font-weight: 900;
        white-space: nowrap;
    }

    html[data-theme="light"] .order-price strong {
        color: #e11d2e;
    }

    .mini-track {
        margin-top: 12px;
        padding: 12px;
        border-radius: 12px;
        background: var(--hp-surface-2);
        border: 1px solid var(--hp-border);
        display: flex;
        align-items: center;
        justify-content: flex-end;
    }

    .mini-progress {
        width: 100%;
        max-width: 300px;
        display: flex;
        align-items: center;
        justify-content: flex-end;
    }

    .mini-dot {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: var(--hp-surface);
        border: 1.5px solid var(--hp-line);
        color: var(--hp-text-muted);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        flex: 0 0 26px;
        transition: .2s ease;
    }

    .mini-dot.active {
        background: #e11d2e;
        border-color: #e11d2e;
        color: #ffffff;
        box-shadow: none;
    }

    .mini-line {
        height: 2px;
        background: var(--hp-line);
        flex: 1;
        min-width: 34px;
        margin: 0 10px;
        border-radius: 999px;
    }

    .mini-line.active {
        background: rgba(225, 29, 46, .8);
    }

    .order-card-foot {
        padding: 12px 16px;
        border-top: 1px solid var(--hp-border);
        background: var(--hp-surface-2);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .payment-method {
        color: var(--hp-text-muted);
        font-size: 12px;
        font-weight: 700;
    }

    .payment-method strong {
        color: var(--hp-text);
        font-weight: 900;
    }

    .history-foot-note {
        display: inline-block;
        margin-left: 4px;
        color: var(--hp-text-sub);
        font-weight: 700;
    }

    .order-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .btn-history {
        min-height: 35px;
        padding: 0 13px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        text-decoration: none !important;
        transition: .18s ease;
        border: 1px solid transparent;
    }

    .btn-invoice {
        background: linear-gradient(135deg, #ff2436 0%, #dc2626 100%);
        color: #fff !important;
        box-shadow: 0 8px 18px rgba(225, 29, 46, .24);
    }

    .btn-invoice:hover {
        background: #c90711;
        color: #fff !important;
        transform: translateY(-1px);
    }

    .btn-detail {
        background: var(--hp-surface);
        color: var(--hp-text) !important;
        border-color: var(--hp-border);
    }

    .btn-detail:hover {
        background: var(--hp-surface-hover);
        color: var(--hp-text) !important;
        border-color: #e11d2e;
        transform: translateY(-1px);
    }

    .btn-sync {
        background: var(--hp-warn-bg);
        color: var(--hp-warn-text) !important;
        border-color: rgba(245, 158, 11, .35);
        cursor: pointer;
    }

    .btn-sync:hover {
        filter: brightness(1.08);
    }

    .empty-history {
        background: var(--hp-surface);
        border: 1px solid var(--hp-border);
        border-radius: 18px;
        box-shadow: var(--hp-shadow);
        padding: 52px 24px;
        text-align: center;
    }

    .empty-icon {
        width: 66px;
        height: 66px;
        border-radius: 18px;
        background: var(--hp-red-soft);
        border: 1px solid var(--hp-red-border);
        color: #e11d2e;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        margin-bottom: 16px;
    }

    .empty-history h4 {
        margin: 0 0 8px;
        color: var(--hp-text) !important;
        font-size: 18px;
        font-weight: 900;
    }

    .empty-history p {
        margin: 0;
        color: var(--hp-text-muted);
        font-size: 13.5px;
        font-weight: 500;
        line-height: 1.6;
    }

    @media (max-width: 767px) {
        .history-title {
            font-size: 24px;
        }

        .order-product {
            grid-template-columns: 66px minmax(0, 1fr);
        }

        .order-price {
            grid-column: 1 / -1;
            text-align: left;
            min-width: unset;
            padding-left: 78px;
            margin-top: -4px;
        }

        .mini-progress {
            max-width: none;
            width: 100%;
            min-width: 0;
        }

        .mini-line {
            min-width: 18px;
            margin: 0 8px;
        }

        .order-card-foot {
            align-items: stretch;
        }

        .order-actions {
            width: 100%;
        }

        .btn-history {
            flex: 1;
        }
    }
</style>

<div class="history-page">

    <div class="history-header">
        <div class="history-label">History</div>
        <h2 class="history-title">History <span>Pesanan</span></h2>
        <p class="history-subtitle">
            Pantau status pembayaran, konfirmasi showroom, dan proses pengiriman pesanan motor Anda.
        </p>
    </div>

    @if(session('success'))
        <div class="history-alert">
            <span>
                <i class="fa fa-check-circle"></i>
                {{ session('success') }}
            </span>
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="history-error">
            <span>
                <i class="fa fa-exclamation-circle"></i>
                {{ session('error') }}
            </span>
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if(session('warning'))
        <div class="history-warning">{{ session('warning') }}</div>
    @endif

    @php
        $allCount = $orders->count();

        $notSentCount = $orders->filter(function ($order) {
            $shippingStatus = optional($order->shipping)->status ?? 'belum dikirim';

            return $shippingStatus === 'belum dikirim'
                && !in_array($order->status, ['completed', 'canceled', 'cancelled'])
                && !in_array($order->status_transaksi, ['Dikirim', 'Serah Terima', 'Selesai'], true);
        })->count();

        $sendingCount = $orders->filter(function ($order) {
            $shippingStatus = optional($order->shipping)->status ?? 'belum dikirim';

            return $shippingStatus === 'sedang dikirim'
                || $order->status === 'shipped';
        })->count();

        $doneCount = $orders->filter(function ($order) {
            return ($order->status_transaksi ?? null) === 'Selesai'
                || $order->status === 'completed';
        })->count();

        $cancelCount = $orders->filter(function ($order) {
            $shippingStatus = optional($order->shipping)->status ?? 'belum dikirim';

            return $shippingStatus === 'dibatalkan'
                || in_array($order->status, ['canceled', 'cancelled']);
        })->count();
    @endphp

    <div class="history-tabs-wrap">
        <div class="history-tabs">
            <button type="button" class="history-tab active" data-filter="all">
                Semua ({{ $allCount }})
            </button>
            <button type="button" class="history-tab" data-filter="belum-dikirim">
                Belum Dikirim ({{ $notSentCount }})
            </button>
            <button type="button" class="history-tab" data-filter="dikirim">
                Dikirim ({{ $sendingCount }})
            </button>
            <button type="button" class="history-tab" data-filter="selesai">
                Selesai ({{ $doneCount }})
            </button>
            <button type="button" class="history-tab" data-filter="dibatalkan">
                Dibatalkan ({{ $cancelCount }})
            </button>
        </div>
    </div>

    @if($orders->count() > 0)
        <div class="history-list" id="historyList">
            @foreach($orders as $order)
                @php
                    $shipping = $order->shipping;
                    $payment = $order->payment;

                    $shippingStatus = strtolower(optional($shipping)->status ?? 'belum dikirim');
                    $paymentStatus = strtolower(optional($payment)->status ?? 'pending');
                    $paymentMethod = strtolower(optional($payment)->metode ?? '-');
                    $transactionStatus = $order->status_transaksi ?? '';
                    $isDirectPayment = in_array($paymentMethod, ['tunai', 'cash'], true);

                    $paymentMethodText = match($paymentMethod) {
                        'cash' => 'Tunai di Showroom',
                        'tunai' => 'Tunai di Showroom',
                        'midtrans' => 'Non Tunai via Midtrans',
                        'non tunai' => 'Non Tunai via Midtrans',
                        'bca' => 'BCA Virtual Account',
                        'bri' => 'BRI Virtual Account',
                        'bni' => 'BNI Virtual Account',
                        'mandiri' => 'Mandiri Virtual Account',
                        'permata' => 'Permata Virtual Account',
                        'qris' => 'QRIS',
                        'gopay' => 'GoPay',
                        'shopeepay' => 'ShopeePay',
                        'bank_transfer' => 'Bank Transfer',
                        default => strtoupper($paymentMethod),
                    };

                    $firstItem = $order->orderItems->first();
                    $produk = optional($firstItem)->produk;

                    $isCanceled = in_array($order->status, ['canceled', 'cancelled'])
                        || $shippingStatus === 'dibatalkan';

                    if ($isCanceled) {
                        $filterStatus = 'dibatalkan';
                        $progressLevel = 0;
                    } elseif ($transactionStatus === 'Selesai' || $order->status === 'completed') {
                        $filterStatus = 'selesai';
                        $progressLevel = 3;
                    } elseif (in_array($transactionStatus, ['Dikirim', 'Serah Terima'], true)
                        || $shippingStatus === 'sedang dikirim'
                        || $order->status === 'shipped') {
                        $filterStatus = 'dikirim';
                        $progressLevel = 2;
                    } else {
                        $filterStatus = 'belum-dikirim';
                        $progressLevel = 1;
                    }

                    $paymentBadgeClass = $paymentStatus === 'paid' ? 'badge-paid' : 'badge-pending';
                    $paymentText = $isDirectPayment
                        ? ($paymentStatus === 'paid' ? 'Dikonfirmasi showroom' : 'Menunggu konfirmasi showroom')
                        : ($paymentStatus === 'paid' ? 'Lunas' : 'Menunggu pembayaran');

                    $shippingBadgeClass = match($shippingStatus) {
                        'belum dikirim' => 'badge-not-sent',
                        'sedang dikirim' => 'badge-sending',
                        'sampai' => 'badge-arrived',
                        'dibatalkan' => 'badge-canceled',
                        default => 'badge-default',
                    };

                    $shippingText = match($shippingStatus) {
                        'belum dikirim' => 'Belum Dikirim',
                        'sedang dikirim' => 'Sedang Dikirim',
                        'sampai' => $transactionStatus === 'Selesai' ? 'Selesai' : 'Menunggu Konfirmasi',
                        'dibatalkan' => 'Dibatalkan',
                        default => ucfirst($shippingStatus),
                    };

                    $shippingMethod = strtolower(optional($shipping)->metode_pengiriman ?? '');
                    $shippingType = strtolower(optional($shipping)->jenis_pengiriman ?? '');
                    $shippingAddress = optional($shipping)->alamat_pengiriman;

                    $isPickup = $shippingMethod === 'pickup'
                        || $shippingMethod === 'ambil di showroom'
                        || $shippingType === 'pickup'
                        || $shippingType === 'ambil di showroom'
                        || empty($shippingAddress);
                @endphp

                <div class="order-card" data-status="{{ $filterStatus }}">
                    <div class="order-card-head">
                        <div class="order-meta">
                            <div class="order-icon">
                                <i class="fa fa-shopping-bag"></i>
                            </div>
                            <div>
                                <strong>{{ $order->id_order }}</strong>
                                <span>
                                    {{ $order->created_at->format('d M Y') }}
                                    •
                                    {{ $order->created_at->format('H:i') }} WIB
                                </span>
                            </div>
                        </div>

                        <div class="order-status-group">
                            <span class="badge-soft {{ $paymentBadgeClass }}">
                                <i class="fa fa-credit-card"></i> {{ $paymentText }}
                            </span>
                            <span class="badge-soft {{ $shippingBadgeClass }}">
                                <i class="fa fa-truck"></i> {{ $shippingText }}
                            </span>
                        </div>
                    </div>

                    <div class="order-card-body">
                        <div class="order-product">
                            <div class="product-img">
                                @php
                                    $fotoPath = ($produk && $produk->foto) ? public_path('storage/img-produk/thumb_md_' . $produk->foto) : null;
                                    $fotoOrigPath = ($produk && $produk->foto) ? public_path('storage/img-produk/' . $produk->foto) : null;
                                    if ($fotoPath && file_exists($fotoPath)) {
                                        $imgSrc = asset('storage/img-produk/thumb_md_' . $produk->foto);
                                    } elseif ($fotoOrigPath && file_exists($fotoOrigPath)) {
                                        $imgSrc = asset('storage/img-produk/' . $produk->foto);
                                    } else {
                                        $imgSrc = asset('image/no-image.png');
                                    }
                                @endphp
                                <img src="{{ $imgSrc }}" alt="{{ $produk->nama_motor ?? 'Motor' }}" onerror="this.onerror=null;this.src='{{ asset('image/no-image.png') }}';">
                            </div>

                            <div class="product-info">
                                <h4>{{ $produk->nama_motor ?? 'Motor tidak ditemukan' }}</h4>
                                <p>
                                    {{ $produk->merk ?? '-' }}
                                    •
                                    {{ $produk->tahun ?? '-' }}
                                    •
                                    {{ $produk->tipe ?? '-' }}

                                    @if($produk && $produk->kapasitas_mesin)
                                        • {{ $produk->kapasitas_mesin }} CC
                                    @endif

                                    @if($order->orderItems->count() > 1)
                                        <br>+{{ $order->orderItems->count() - 1 }} motor lainnya
                                    @endif
                                </p>
                            </div>

                            <div class="order-price">
                                <span>Total Bayar</span>
                                <strong>Rp {{ number_format($order->total ?? 0, 0, ',', '.') }}</strong>
                            </div>
                        </div>

                        <div class="mini-track">
                            <div class="mini-progress">
                                <span class="mini-dot {{ $progressLevel >= 1 ? 'active' : '' }}" title="Pesanan Dibuat">
                                    <i class="fa fa-file-text-o"></i>
                                </span>

                                <span class="mini-line {{ $progressLevel >= 2 ? 'active' : '' }}"></span>

                                <span class="mini-dot {{ $progressLevel >= 2 ? 'active' : '' }}" title="Dikirim">
                                    <i class="fa fa-truck"></i>
                                </span>

                                <span class="mini-line {{ $progressLevel >= 3 ? 'active' : '' }}"></span>

                                <span class="mini-dot {{ $progressLevel >= 3 ? 'active' : '' }}" title="Selesai">
                                    <i class="fa fa-check"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="order-card-foot">
                        <div class="payment-method">
                            Metode Pembayaran:
                            <strong>{{ $paymentMethodText }}</strong>

                            @if($isDirectPayment)
                                <span class="history-foot-note">• Pembayaran langsung; tidak melalui escrow SIMORA</span>
                            @elseif($isPickup)
                                <span class="history-foot-note">• Ambil di Showroom</span>
                            @else
                                <span class="history-foot-note">• Dikirim ke Alamat</span>
                            @endif
                        </div>

                        <div class="order-actions">
                            @if($payment && $payment->no_invoice && !$isDirectPayment && !in_array($paymentStatus, ['paid', 'refunded'], true))
                                <form action="{{ route('order.forcePaid', $order->id_order) }}" method="POST" style="display:flex;margin:0;">
                                    @csrf
                                    <button type="submit" class="btn-history btn-sync">
                                        <i class="fa fa-refresh"></i> Cek Status Pembayaran
                                    </button>
                                </form>
                            @endif

                            <a href="{{ route('order.invoice', $order->id_order) }}" class="btn-history btn-invoice">
                                <i class="fa fa-file-text-o"></i> Invoice
                            </a>

                            @if(Route::has('order.detail'))
                                <a href="{{ route('order.detail', $order->id_order) }}" class="btn-history btn-detail">
                                    <i class="fa fa-eye"></i> Detail
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="empty-history" id="emptyFilteredHistory" style="display:none; margin-top: 14px;">
            <div class="empty-icon">
                <i class="fa fa-search"></i>
            </div>
            <h4>Pesanan tidak tersedia</h4>
            <p>
                Pesanan dengan status yang kamu pilih belum tersedia.
            </p>
        </div>
    @else
        <div class="empty-history">
            <div class="empty-icon">
                <i class="fa fa-shopping-cart"></i>
            </div>
            <h4>Belum ada pesanan</h4>
            <p>
                Pesanan motor yang sudah kamu buat akan tampil di halaman ini.
            </p>
        </div>
    @endif

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tabs = document.querySelectorAll('.history-tab');
        const cards = document.querySelectorAll('.order-card');
        const emptyFilteredHistory = document.getElementById('emptyFilteredHistory');

        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                const filter = this.dataset.filter;
                let visibleCount = 0;

                tabs.forEach(function (item) {
                    item.classList.remove('active');
                });

                this.classList.add('active');

                cards.forEach(function (card) {
                    const status = card.dataset.status;

                    if (filter === 'all' || status === filter) {
                        card.classList.remove('is-hidden');
                        visibleCount++;
                    } else {
                        card.classList.add('is-hidden');
                    }
                });

                if (emptyFilteredHistory) {
                    emptyFilteredHistory.style.display = visibleCount === 0 ? 'block' : 'none';
                }
            });
        });
    });
</script>

@endsection