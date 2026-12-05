@extends('layouts.app')

@section('content')

<style>
    body,
    .content-wrapper,
    .main-wrapper,
    .page-wrapper {
        background: #ffffff !important;
    }

    .order-detail-page {
        background: #ffffff;
        min-height: 100vh;
        padding: 34px 0 56px;
        font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
        color: #151515;
    }

    .order-detail-wrapper {
        max-width: 900px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }

    .page-title h4 {
        margin: 0;
        font-size: 26px;
        font-weight: 850;
        color: #111111;
        line-height: 1.25;
    }

    .page-title p {
        margin: 7px 0 0;
        font-size: 14px;
        color: #5f6368;
        font-weight: 500;
        line-height: 1.5;
    }

    .page-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-order {
        min-height: 42px;
        padding: 0 17px;
        border-radius: 12px;
        font-size: 13.5px;
        font-weight: 750;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none !important;
        border: 1px solid transparent;
        transition: .18s ease;
        cursor: pointer;
    }

    .btn-back {
        background: #ffffff;
        color: #222222 !important;
        border-color: #dddddd;
    }

    .btn-back:hover {
        background: #f5f5f5;
        color: #111111 !important;
    }

    .btn-invoice {
        background: #d71920;
        color: #ffffff !important;
        border-color: #d71920;
    }

    .btn-invoice:hover {
        background: #b9151b;
        border-color: #b9151b;
        color: #ffffff !important;
    }

    .detail-card {
        background: #ffffff;
        border-radius: 22px;
        border: 1px solid #e7e7e7;
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.04);
        overflow: hidden;
    }

    .detail-top {
        padding: 30px 32px;
        border-bottom: 1px solid #eeeeee;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        flex-wrap: wrap;
        background: #ffffff;
    }

    .order-label {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .5px;
        color: #64748b;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .order-number {
        margin: 0;
        font-size: 29px;
        font-weight: 900;
        color: #000000;
        line-height: 1.2;
    }

    .order-date {
        margin-top: 8px;
        font-size: 14px;
        color: #5f6368;
        font-weight: 500;
        line-height: 1.5;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 15px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 850;
        border: 1px solid transparent;
        white-space: nowrap;
    }

    .status-pill i {
        font-size: 7px;
    }

    .status-created {
        background: #f5f5f5;
        color: #555555;
        border-color: #e2e2e2;
    }

    .status-shipped {
        background: #fff1f1;
        color: #d71920;
        border-color: #ffd6d6;
    }

    .status-completed {
        background: #fff1f1;
        color: #d71920;
        border-color: #ffd6d6;
    }

    .status-canceled {
        background: #f3f3f3;
        color: #666666;
        border-color: #e2e2e2;
    }

    .status-paid {
        background: #ecfdf3;
        color: #137a3a;
        border-color: #9fdfb7;
    }

    .detail-body {
        padding: 30px 32px 34px;
        background: #ffffff;
    }

    .section {
        padding: 32px 0;
        border-bottom: 1px solid #eeeeee;
    }

    .section:first-child {
        padding-top: 0;
    }

    .section:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .section-title {
        position: relative;
        margin: 0 0 28px;
        padding-bottom: 0 !important;
        border-bottom: none !important;
        font-size: 17px;
        font-weight: 850;
        color: #111111;
        display: flex;
        align-items: center;
        gap: 10px;
        line-height: 1.4;
    }

    .section-title i {
        color: #d71920;
        font-size: 15px;
    }

    .section-title::before,
    .section-title::after,
    .detail-body h5::before,
    .detail-body h5::after,
    .detail-body .section-title::before,
    .detail-body .section-title::after {
        display: none !important;
        content: none !important;
        width: 0 !important;
        height: 0 !important;
        background: transparent !important;
        border: none !important;
    }

    .tracking-card {
        background: #ffffff;
        border: none;
        border-radius: 0;
        padding: 4px 0 6px;
    }

    .tracking-progress {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        position: relative;
        gap: 18px;
        padding: 8px 0 0;
    }

    .tracking-progress::before {
        content: "";
        position: absolute;
        top: 24px;
        left: 12%;
        right: 12%;
        height: 2px;
        background: #d9d9d9;
        border-radius: 999px;
        z-index: 0;
    }

    .tracking-progress::after {
        content: "";
        position: absolute;
        top: 24px;
        left: 12%;
        width: var(--progress-width);
        height: 2px;
        background: #555555;
        border-radius: 999px;
        z-index: 1;
    }

    .track-item {
        position: relative;
        z-index: 2;
        text-align: center;
    }

    .track-icon {
        width: 36px;
        height: 36px;
        margin: 0 auto 12px;
        border-radius: 50%;
        background: #ffffff;
        border: 2px solid #d9d9d9;
        color: #9a9a9a;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }

    .track-item.done .track-icon {
        border-color: #555555;
        color: #555555;
        background: #ffffff;
    }

    .track-item.active .track-icon {
        border-color: #d71920;
        color: #d71920;
        background: #ffffff;
    }

    .track-title {
        margin: 0;
        font-size: 14px;
        color: #111111;
        font-weight: 800;
        line-height: 1.4;
    }

    .track-desc {
        margin: 5px 0 0;
        font-size: 12.5px;
        color: #5f6368;
        font-weight: 500;
        line-height: 1.45;
    }

    .summary-clean {
        border-top: 1px solid #eeeeee;
    }

    .summary-item {
        padding: 26px 0;
        border-bottom: 1px solid #eeeeee;
    }

    .summary-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .summary-label {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
        color: #111111;
        font-size: 17px;
        font-weight: 850;
        line-height: 1.4;
    }

    .summary-label i {
        color: #d71920;
        font-size: 15px;
        width: 20px;
        text-align: center;
    }

    .summary-content {
        width: 100%;
        min-width: 0;
    }

    .info-list,
    .shipping-list {
        display: grid;
        gap: 12px;
    }

    .info-row,
    .shipping-row {
        display: grid;
        grid-template-columns: 170px 1fr;
        gap: 18px;
        align-items: flex-start;
        font-size: 14px;
        line-height: 1.65;
    }

    .shipping-price-row {
        grid-template-columns: 170px 1fr auto;
    }

    .info-row span,
    .shipping-row span {
        color: #5f6368;
        font-weight: 650;
    }

    .payment-confirmation {
        margin-top: 12px;
        padding: 14px 16px;
        border-radius: 12px;
        border: 1px solid #f2d18a;
        background: #fffbeb;
        color: #713f12;
        font-size: 13px;
        line-height: 1.6;
    }

    .payment-confirmation.is-paid {
        border-color: #a7e0b9;
        background: #f0fdf4;
        color: #14532d;
    }

    .payment-confirmation strong {
        display: block;
        margin-bottom: 4px;
        font-size: 13.5px;
    }

    .info-row strong,
    .shipping-row p {
        margin: 0;
        color: #151515;
        font-weight: 650;
        line-height: 1.7;
        word-break: break-word;
    }

    .shipping-price-row strong {
        color: #111111;
        font-size: 16px;
        font-weight: 850;
        text-align: right;
        white-space: nowrap;
        line-height: 1.5;
    }

    .product-item {
        display: grid;
        grid-template-columns: 96px 1fr auto;
        gap: 17px;
        align-items: center;
        padding: 16px 0;
        border-bottom: 1px dashed #dddddd;
    }

    .product-item:first-child {
        padding-top: 0;
    }

    .product-item:last-child {
        padding-bottom: 0;
        border-bottom: none;
    }

    .product-image {
        width: 96px;
        height: 74px;
        border-radius: 14px;
        border: 1px solid #eeeeee;
        background: #fafafa;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .product-name {
        margin: 0 0 6px;
        font-size: 17px;
        font-weight: 850;
        color: #111111;
        line-height: 1.35;
    }

    .product-meta {
        margin: 0;
        font-size: 14px;
        color: #747474;
        font-weight: 500;
        line-height: 1.6;
    }

    .product-side {
        min-width: 145px;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 10px;
    }

    .product-price {
        text-align: right;
        font-size: 16px;
        font-weight: 850;
        color: #111111;
        white-space: nowrap;
    }

    .btn-review {
        min-height: 36px;
        padding: 0 14px;
        border-radius: 10px;
        font-size: 12.5px;
        font-weight: 750;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        text-decoration: none !important;
        border: 1px solid transparent;
        transition: .18s ease;
        white-space: nowrap;
    }

    .btn-review-add {
        background: #d71920;
        color: #ffffff !important;
        border-color: #d71920;
    }

    .btn-review-add:hover {
        background: #b9151b;
        border-color: #b9151b;
        color: #ffffff !important;
    }

    .btn-review-done {
        background: #f5f5f5;
        color: #777777 !important;
        border-color: #dddddd;
        cursor: default;
    }

    .payment-list {
        max-width: 520px;
        margin-left: 0;
    }

    .payment-row {
        display: grid;
        grid-template-columns: 170px 1fr;
        gap: 18px;
        padding: 11px 0;
        font-size: 14px;
        line-height: 1.5;
    }

    .payment-row span:first-child {
        color: #777777;
        font-weight: 650;
    }

    .payment-row span:last-child {
        color: #111111;
        font-weight: 850;
        text-align: left;
        white-space: nowrap;
    }

    .grand-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        padding-top: 24px;
        margin-top: 8px;
        border-top: 1px solid #eeeeee;
    }

    .grand-total span:first-child {
        color: #111111;
        font-size: 17px;
        font-weight: 900;
    }

    .grand-total span:last-child {
        color: #d71920;
        font-size: 26px;
        font-weight: 950;
        text-align: right;
        white-space: nowrap;
    }

    @media (max-width: 768px) {
        .order-detail-wrapper {
            padding: 0 16px;
        }

        .page-actions {
            width: 100%;
        }

        .btn-order {
            flex: 1;
        }

        .detail-top,
        .detail-body {
            padding: 22px;
        }

        .tracking-progress {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .tracking-progress::before,
        .tracking-progress::after {
            display: none;
        }

        .track-item {
            display: grid;
            grid-template-columns: 38px 1fr;
            gap: 14px;
            text-align: left;
            align-items: center;
        }

        .track-icon {
            width: 36px;
            height: 36px;
            margin: 0;
        }

        .info-row,
        .shipping-row,
        .shipping-price-row,
        .payment-row {
            grid-template-columns: 1fr;
            gap: 3px;
        }

        .shipping-price-row strong {
            text-align: left;
        }

        .product-item {
            grid-template-columns: 85px 1fr;
            align-items: flex-start;
        }

        .product-image {
            width: 85px;
            height: 66px;
        }

        .product-side {
            grid-column: 2 / -1;
            align-items: flex-start;
            min-width: 0;
        }

        .product-price {
            text-align: left;
            min-width: 0;
        }

        .payment-list {
            max-width: 100%;
        }
    }

    @media (max-width: 480px) {
        .page-title h4 {
            font-size: 22px;
        }

        .page-title p {
            font-size: 13px;
        }

        .order-number {
            font-size: 23px;
        }

        .product-item {
            grid-template-columns: 1fr;
        }

        .product-image {
            width: 100%;
            height: 150px;
        }

        .product-side {
            grid-column: 1 / -1;
        }

        .grand-total {
            flex-direction: column;
            align-items: flex-start;
            gap: 6px;
        }

        .grand-total span:last-child {
            font-size: 23px;
            text-align: left;
            white-space: normal;
        }
    }
</style>

@php
    $shipping = $order->shipping;
    $payment = $order->payment;

    $paymentMethod = strtolower(optional($payment)->metode ?? '-');
    $paymentStatus = strtolower(optional($payment)->status ?? 'pending');
    $isDirectPayment = in_array($paymentMethod, ['tunai', 'cash'], true);
    $shippingStatus = strtolower(optional($shipping)->status ?? 'belum dikirim');

    $paymentMethodText = match($paymentMethod) {
        'cash' => 'Tunai',
        'tunai' => 'Tunai',
        'midtrans' => 'Midtrans',
        'non tunai' => 'Non Tunai',
        'bank_transfer' => 'Bank Transfer',
        'bca' => 'BCA VA',
        'bni' => 'BNI VA',
        'bri' => 'BRI VA',
        'mandiri' => 'Mandiri VA',
        'permata' => 'Permata VA',
        'qris' => 'QRIS',
        'gopay' => 'GoPay',
        'shopeepay' => 'ShopeePay',
        default => strtoupper($paymentMethod),
    };

    $shippingMethod = strtolower(optional($shipping)->metode_pengiriman ?? '');
    $shippingType = strtolower(optional($shipping)->jenis_pengiriman ?? '');
    $shippingAddress = optional($shipping)->alamat_pengiriman ?? optional($shipping)->alamat;

    $isPickup = $shippingMethod === 'pickup'
        || $shippingMethod === 'ambil di showroom'
        || $shippingType === 'pickup'
        || $shippingType === 'ambil di showroom'
        || empty($shippingAddress);

    $receiverName = optional($shipping)->nama_penerima
        ?? optional($order->customer)->nama
        ?? optional($order->user)->nama
        ?? optional($order->user)->name
        ?? '-';

    $receiverPhone = optional($shipping)->no_hp
        ?? optional($order->customer)->no_hp
        ?? optional($order->user)->no_hp
        ?? '-';

    $receiverEmail = optional($order->user)->email
        ?? optional($order->customer)->email
        ?? '-';

    $fullAddress = trim(
        (optional($shipping)->alamat ?? optional($shipping)->alamat_pengiriman ?? '') . ', ' .
        (optional($shipping)->kota ?? '') . ', ' .
        (optional($shipping)->kode_pos ?? '') . ', ' .
        (optional($shipping)->provinsi ?? ''),
        ' ,'
    );

    $subtotal = 0;

    foreach ($order->orderItems as $item) {
        $qty = $item->quantity ?? $item->qty ?? 1;
        $harga = $item->harga ?? optional($item->produk)->harga ?? 0;
        $subtotal += $harga * $qty;
    }

    $shippingCost = optional($shipping)->ongkir ?? 0;
    $totalPayment = $order->total ?? ($subtotal + $shippingCost);

    $transactionStatus = $order->status_transaksi ?? ucfirst($order->status);
    $isCanceled = in_array($order->status, ['canceled', 'cancelled'])
        || in_array($transactionStatus, ['Dibatalkan', 'Kedaluwarsa', 'Refund'], true)
        || $shippingStatus === 'dibatalkan';

    if ($isCanceled) {
        $statusText = $transactionStatus === 'Refund' ? 'Refund' : ($transactionStatus === 'Kedaluwarsa' ? 'Kedaluwarsa' : 'Dibatalkan');
        $statusClass = 'status-canceled';
        $progressLevel = 0;
    } elseif ($transactionStatus === 'Selesai' || $order->status === 'completed' || $shippingStatus === 'sampai') {
        $statusText = 'Selesai';
        $statusClass = 'status-completed';
        $progressLevel = 3;
    } elseif ($transactionStatus === 'Serah Terima' || $order->status === 'shipped' || $shippingStatus === 'sedang dikirim') {
        $statusText = $isPickup ? 'Siap Diambil' : 'Dikirim';
        $statusClass = 'status-shipped';
        $progressLevel = 2;
    } elseif ($transactionStatus === 'Dibayar') {
        $statusText = $isDirectPayment ? 'Dikonfirmasi Showroom' : 'Pembayaran Terkonfirmasi';
        $statusClass = 'status-paid';
        $progressLevel = 1;
    } elseif ($transactionStatus === 'Menunggu Pembayaran') {
        $statusText = $isDirectPayment ? 'Menunggu Konfirmasi Showroom' : 'Menunggu Pembayaran';
        $statusClass = 'status-created';
        $progressLevel = 1;
    } else {
        $statusText = 'Pesanan Dibuat';
        $statusClass = 'status-created';
        $progressLevel = 1;
    }

    $trackingWidth = match($progressLevel) {
        1 => '0%',
        2 => '38%',
        3 => '76%',
        default => '0%',
    };
@endphp

<div class="order-detail-page">
    <div class="order-detail-wrapper">

        <div class="page-header">
            <div class="page-title">
                <h4>Detail Pesanan</h4>
                <p>Rincian pesanan, pelanggan, produk, pengiriman, dan pembayaran.</p>
            </div>

            <div class="page-actions">
                <a href="{{ route('order.history') }}" class="btn-order btn-back">
                    <i class="fa fa-arrow-left"></i>
                    Kembali
                </a>

                @if(Route::has('order.invoice'))
                    <a href="{{ route('order.invoice', $order->id_order) }}" class="btn-order btn-invoice">
                        <i class="fa fa-file-text-o"></i>
                        Invoice
                    </a>
                @endif
            </div>
        </div>

        <div class="detail-card">

            <div class="detail-top">
                <div>
                    <div class="order-label">Nomor Pesanan</div>
                    <h3 class="order-number">#{{ $order->id_order }}</h3>
                    <div class="order-date">
                        Dibuat pada {{ $order->created_at->format('d M Y, H:i') }} WIB
                    </div>
                </div>

                <span class="status-pill {{ $statusClass }}">
                    <i class="fa fa-circle"></i>
                    {{ $statusText }}
                </span>
            </div>

            <div class="detail-body">

                <div class="section">
                    <h5 class="section-title">
                        <i class="fa fa-route"></i>
                        Tracking Pesanan
                    </h5>

                    <div class="tracking-card">
                        <div class="tracking-progress" style="--progress-width: {{ $trackingWidth }};">

                            <div class="track-item {{ $progressLevel > 1 ? 'done' : ($progressLevel == 1 ? 'active' : '') }}">
                                <div class="track-icon">
                                    <i class="fa fa-file-text-o"></i>
                                </div>
                                <div>
                                    <p class="track-title">Pesanan Dibuat</p>
                                    <p class="track-desc">Pesanan berhasil tercatat</p>
                                </div>
                            </div>

                            <div class="track-item {{ $progressLevel > 2 ? 'done' : ($progressLevel == 2 ? 'active' : '') }}">
                                <div class="track-icon">
                                    <i class="fa fa-truck"></i>
                                </div>
                                <div>
                                    <p class="track-title">{{ $isPickup ? 'Siap Diambil' : 'Dikirim' }}</p>
                                    <p class="track-desc">{{ $isPickup ? 'Unit siap di showroom' : 'Unit dalam proses pengiriman' }}</p>
                                </div>
                            </div>

                            <div class="track-item {{ $progressLevel >= 3 ? 'done' : '' }}">
                                <div class="track-icon">
                                    <i class="fa fa-check"></i>
                                </div>
                                <div>
                                    <p class="track-title">Selesai</p>
                                    <p class="track-desc">Pesanan telah selesai</p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="section">
                    <h5 class="section-title">
                        <i class="fa fa-list-alt"></i>
                        Ringkasan Pesanan
                    </h5>

                    <div class="summary-clean">

                        <div class="summary-item">
                            <div class="summary-label">
                                <i class="fa fa-user"></i>
                                Profil Pelanggan
                            </div>

                            <div class="summary-content">
                                <div class="info-list">
                                    <div class="info-row">
                                        <span>Nama</span>
                                        <strong>{{ $receiverName }}</strong>
                                    </div>

                                    <div class="info-row">
                                        <span>No. HP</span>
                                        <strong>{{ $receiverPhone }}</strong>
                                    </div>

                                    <div class="info-row">
                                        <span>Email</span>
                                        <strong>{{ $receiverEmail }}</strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="summary-item">
                            <div class="summary-label">
                                <i class="fa fa-motorcycle"></i>
                                Produk
                            </div>

                            <div class="summary-content">
                                @foreach ($order->orderItems as $item)
                                    @php
                                        $produk = $item->produk;
                                        $qty = $item->quantity ?? $item->qty ?? 1;
                                        $harga = $item->harga ?? optional($produk)->harga ?? 0;
                                        $itemTotal = $harga * $qty;

                                        $namaUnit = optional($produk)->nama_motor
                                            ?? optional($produk)->nama_produk
                                            ?? optional($produk)->nama
                                            ?? $item->nama_motor
                                            ?? $item->nama
                                            ?? 'Nama motor tidak tersedia';

                                        $detailUnit = trim(
                                            (optional($produk)->merk ?? '') . ' • ' .
                                            (optional($produk)->tipe ?? '') . ' • ' .
                                            (optional($produk)->tahun ?? ''),
                                            ' •'
                                        );
                                    @endphp

                                    <div class="product-item">
                                        <div class="product-image">
                                            @php
                                                $fotoPath = ($produk && $produk->foto) ? public_path('storage/img-produk/thumb_md_' . $produk->foto) : null;
                                                $fotoOrigPath = ($produk && $produk->foto) ? public_path('storage/img-produk/' . $produk->foto) : null;
                                                if ($fotoPath && file_exists($fotoPath)) {
                                                    $detailImgSrc = asset('storage/img-produk/thumb_md_' . $produk->foto);
                                                } elseif ($fotoOrigPath && file_exists($fotoOrigPath)) {
                                                    $detailImgSrc = asset('storage/img-produk/' . $produk->foto);
                                                } else {
                                                    $detailImgSrc = asset('image/no-image.png');
                                                }
                                            @endphp
                                            <img src="{{ $detailImgSrc }}" alt="{{ $namaUnit }}" onerror="this.onerror=null;this.src='{{ asset('image/no-image.png') }}';">
                                        </div>

                                        <div>
                                            <h6 class="product-name">{{ $namaUnit }}</h6>
                                            <p class="product-meta">
                                                {{ $detailUnit ?: 'Detail unit belum tersedia' }}<br>
                                                Rp {{ number_format($harga, 0, ',', '.') }} × {{ $qty }} unit
                                            </p>
                                        </div>

                                        <div class="product-side">
                                            <div class="product-price">
                                                Rp {{ number_format($itemTotal, 0, ',', '.') }}
                                            </div>

                                            @if($order->status === 'completed')
                                                @if(!$item->ulasan)
                                                    <a href="{{ route('ulasan.create', $item->id_orderItem) }}" class="btn-review btn-review-add">
                                                        <i class="fa fa-star-o"></i>
                                                        Beri Ulasan
                                                    </a>
                                                @else
                                                    <span class="btn-review btn-review-done">
                                                        <i class="fa fa-check"></i>
                                                        Sudah Diulas
                                                    </span>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="summary-item">
                            <div class="summary-label">
                                <i class="fa fa-truck"></i>
                                Pengiriman
                            </div>

                            <div class="summary-content">
                                <div class="shipping-list">
                                    <div class="shipping-row shipping-price-row">
                                        <span>Jenis Pengiriman</span>
                                        <p>{{ $isPickup ? 'Ambil di Showroom' : 'Pengiriman ke Alamat' }}</p>
                                        <strong>Rp {{ number_format($shippingCost, 0, ',', '.') }}</strong>
                                    </div>

                                    <div class="shipping-row">
                                        <span>Keterangan</span>
                                        <p>
                                            @if($isPickup)
                                                Pengambilan unit dilakukan langsung di Showroom SIMORA.
                                            @else
                                                {{ optional($shipping)->kurir ?? '-' }}
                                                @if(optional($shipping)->layanan)
                                                    ({{ optional($shipping)->layanan }})
                                                @endif
                                                @if(optional($shipping)->estimasi)
                                                    <br>Estimasi {{ optional($shipping)->estimasi }}
                                                @endif
                                            @endif
                                        </p>
                                    </div>

                                    <div class="shipping-row">
                                        <span>No. Resi</span>
                                        <p>{{ optional($shipping)->noresi ?? '-' }}</p>
                                    </div>

                                    <div class="shipping-row">
                                        <span>Alamat</span>
                                        <p>
                                            @if($isPickup)
                                                Showroom SIMORA
                                            @else
                                                {{ strip_tags($fullAddress) ?: '-' }}
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="summary-item">
                            <div class="summary-label">
                                <i class="fa fa-credit-card"></i>
                                Pembayaran
                            </div>

                            <div class="summary-content">
                                <div class="payment-list">
                                    <div class="payment-row">
                                        <span>Metode Pembayaran</span>
                                        <span>{{ $paymentMethodText }}</span>
                                    </div>
                                </div>

                                <div class="grand-total">
                                    <span>Total Bayar</span>
                                    <span>Rp {{ number_format($totalPayment, 0, ',', '.') }}</span>
                                </div>

                                @php $stTrx = $transactionStatus; @endphp
                                <div style="margin-top:16px;padding:16px;border-radius:12px;background:#f8fafc;border:1.5px solid #d6dde7;">
                                    <div style="font-size:14px;font-weight:800;color:#111;margin-bottom:8px;">
                                        Status Transaksi: <span style="color:{{ $stTrx === 'Dibayar' || $stTrx === 'Selesai' ? '#15803d' : '#b91c1c' }};">{{ $stTrx }}</span>
                                    </div>
                                    @if ($isDirectPayment)
                                        <div class="payment-confirmation {{ $paymentStatus === 'paid' ? 'is-paid' : '' }}">
                                            <strong>
                                                <i class="fa {{ $paymentStatus === 'paid' ? 'fa-check-circle' : 'fa-clock-o' }}"></i>
                                                {{ $paymentStatus === 'paid' ? 'Pembayaran dikonfirmasi showroom' : 'Menunggu konfirmasi pembayaran showroom' }}
                                            </strong>
                                            Pembayaran dilakukan langsung kepada showroom dan tidak ditahan di escrow SIMORA. Pastikan Anda membayar ke showroom saat mengambil unit.
                                            @if ($paymentStatus === 'paid' && optional($payment)->paid_at)
                                                <div style="margin-top:4px;">Dikonfirmasi pada {{ \Illuminate\Support\Carbon::parse($payment->paid_at)->format('d M Y, H:i') }} WIB.</div>
                                            @endif
                                        </div>
                                    @else
                                        <div style="font-size:12.5px;color:#334155;line-height:1.6;margin-bottom:8px;">
                                            @if ($order->escrow_held_at && !$order->escrow_released_at)
                                                Pembayaran terverifikasi dan dana ditahan di escrow SIMORA sampai unit diterima.
                                            @elseif ($order->escrow_released_at)
                                                Dana escrow telah diteruskan ke saldo showroom setelah transaksi selesai.
                                            @else
                                                Pembayaran akan diverifikasi otomatis melalui Midtrans.
                                            @endif
                                        </div>
                                    @endif
                                    @if ($order->bukti_serah_terima)
                                        <div style="font-size:12.5px;margin-bottom:8px;">
                                            <a href="{{ asset('storage/bukti-transaksi/' . $order->bukti_serah_terima) }}" target="_blank" style="color:#dc2626;font-weight:700;text-decoration:underline;">
                                                <i class="fa fa-image"></i> Lihat Bukti Serah Terima dari Showroom
                                            </a>
                                        </div>
                                    @endif
                                    @if ($order->sengketa_alasan)
                                        <div style="font-size:12.5px;color:#991b1b;font-weight:700;margin-bottom:8px;">
                                            Sengketa dibuka: {{ $order->sengketa_alasan }}
                                        </div>
                                    @endif
                                    @if ($order->keputusan_admin)
                                        <div style="font-size:12.5px;color:#111;font-weight:700;margin-bottom:8px;">
                                            Keputusan Admin untuk sengketa/refund: {{ $order->keputusan_admin }}
                                        </div>
                                    @endif

                                    @if (!($isAdmin ?? false) && in_array($stTrx, ['Dibayar', 'Serah Terima'], true) && $order->escrow_released_at === null)
                                        <div style="display:flex;flex-direction:column;gap:10px;margin-top:10px;">
                                            @if ($stTrx === 'Serah Terima')
                                                <form action="{{ route('order.konfirmasi_selesai', $order->id_order) }}" method="POST" style="margin:0;">
                                                    @csrf
                                                    <button type="submit" style="width:100%;padding:11px 14px;border:none;border-radius:10px;background:#16a34a;color:#fff;font-weight:800;font-size:13.5px;cursor:pointer;"
                                                        onclick="return confirm('Pastikan Anda sudah menerima motor dan surat-suratnya dengan baik. Dana akan diteruskan ke showroom. Lanjutkan?')">
                                                        <i class="fa fa-check-circle"></i> Konfirmasi Terima Unit (Selesaikan Transaksi)
                                                    </button>
                                                </form>
                                            @endif

                                            @if (!$isDirectPayment)
                                            <details style="background:#fff;border:1px solid #fecaca;border-radius:10px;padding:10px;">
                                                <summary style="font-size:12.5px;font-weight:800;color:#dc2626;cursor:pointer;">
                                                    <i class="fa fa-exclamation-triangle"></i> Ada kendala? Ajukan Sengketa ke Admin
                                                </summary>
                                                <form action="{{ route('order.sengketa', $order->id_order) }}" method="POST" enctype="multipart/form-data" style="margin-top:10px;display:flex;flex-direction:column;gap:8px;">
                                                    @csrf
                                                    <textarea name="alasan" rows="2" required minlength="10" placeholder="Jelaskan kendala unit/surat secara detail..." style="width:100%;padding:8px;border:1px solid #d1d5db;border-radius:8px;font-size:12.5px;"></textarea>
                                                    <input type="file" name="bukti" accept=".jpg,.jpeg,.png,.webp" style="font-size:12px;">
                                                    <button type="submit" style="padding:8px 12px;border:none;border-radius:8px;background:#dc2626;color:#fff;font-weight:700;font-size:12.5px;cursor:pointer;">
                                                        Kirim Sengketa (Tahan Dana)
                                                    </button>
                                                </form>
                                            </details>
                                            @else
                                                <div style="font-size:12px;color:#713f12;background:#fffbeb;border:1px solid #f2d18a;border-radius:9px;padding:9px;">
                                                    Untuk masalah pembayaran langsung, hubungi showroom. Pembayaran ini tidak ditahan oleh escrow SIMORA.
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

        </div>

    </div>
</div>

@endsection