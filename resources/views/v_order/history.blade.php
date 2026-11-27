@extends('v_layouts.app')

@section('content')

<style>
    .history-page {
        max-width: 1120px;
        margin: 0 auto;
        padding: 8px 0 36px;
    }

    .history-header {
        margin-bottom: 18px;
    }

    .history-label {
        margin-bottom: 5px;
        color: #e50914;
        font-size: 11px;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: .9px;
    }

    .history-title {
        margin: 0;
        color: #111;
        font-size: 28px;
        font-weight: 900;
        line-height: 1.15;
        letter-spacing: -.8px;
    }

    .history-title span {
        color: #e50914;
    }

    .history-subtitle {
        margin: 8px 0 0;
        color: #777;
        font-size: 13px;
        line-height: 1.6;
        max-width: 660px;
    }

    .history-alert {
        border: 1px solid #d9f2e3;
        background: #f3fff7;
        color: #18723a;
        border-radius: 12px;
        padding: 11px 13px;
        margin-bottom: 14px;
        font-size: 12.5px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .history-error {
        border: 1px solid #ffd1d6;
        background: #fff5f6;
        color: #c90711;
        border-radius: 12px;
        padding: 11px 13px;
        margin-bottom: 14px;
        font-size: 12.5px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .history-alert .close,
    .history-error .close {
        border: none;
        background: transparent;
        font-size: 20px;
        line-height: 1;
        opacity: .7;
    }

    .history-tabs-wrap {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 15px;
        box-shadow: 0 10px 24px rgba(0, 0, 0, .035);
        margin-bottom: 14px;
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
        color: #555;
        font-size: 12.5px;
        font-weight: 900;
        padding: 14px 18px;
        cursor: pointer;
        position: relative;
        transition: .18s ease;
        white-space: nowrap;
    }

    .history-tab:hover {
        color: #e50914;
        background: #fffafa;
    }

    .history-tab.active {
        color: #e50914;
    }

    .history-tab.active::after {
        content: "";
        position: absolute;
        left: 16px;
        right: 16px;
        bottom: 0;
        height: 3px;
        border-radius: 999px 999px 0 0;
        background: #e50914;
    }

    .history-list {
        display: grid;
        gap: 12px;
    }

    .order-card {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, .03);
        overflow: hidden;
        transition: .18s ease;
    }

    .order-card:hover {
        box-shadow: 0 12px 26px rgba(0, 0, 0, .055);
        transform: translateY(-1px);
    }

    .order-card.is-hidden {
        display: none;
    }

    .order-card-head {
        padding: 12px 15px;
        border-bottom: 1px solid #eeeeee;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        background: #fff;
    }

    .order-meta {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .order-icon {
        width: 35px;
        height: 35px;
        border-radius: 11px;
        background: #fff1f2;
        color: #e50914;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        flex-shrink: 0;
    }

    .order-meta strong {
        display: block;
        color: #111;
        font-size: 13.2px;
        font-weight: 900;
        margin-bottom: 2px;
    }

    .order-meta span {
        display: block;
        color: #777;
        font-size: 11px;
        font-weight: 700;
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
        padding: 6px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 900;
        white-space: nowrap;
    }

    .badge-paid {
        background: #ecfff3;
        color: #159447;
    }

    .badge-pending {
        background: #fff8e6;
        color: #b77900;
    }

    .badge-not-sent {
        background: #fff8e6;
        color: #b77900;
    }

    .badge-sending {
        background: #fff4e8;
        color: #d36b00;
    }

    .badge-arrived {
        background: #ecfff3;
        color: #159447;
    }

    .badge-canceled {
        background: #fff1f2;
        color: #e50914;
    }

    .badge-default {
        background: #f2f2f2;
        color: #666;
    }

    .order-card-body {
        padding: 13px 15px;
    }

    .order-product {
        display: grid;
        grid-template-columns: 72px minmax(0, 1fr) auto;
        gap: 12px;
        align-items: center;
    }

    .product-img {
        height: 60px;
        border: 1px solid #eeeeee;
        border-radius: 12px;
        background: #fafafa;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 6px;
        overflow: hidden;
    }

    .product-img img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .product-info h4 {
        margin: 0 0 5px;
        color: #111;
        font-size: 13.3px;
        font-weight: 900;
        line-height: 1.35;
    }

    .product-info p {
        margin: 0;
        color: #777;
        font-size: 11.4px;
        font-weight: 700;
        line-height: 1.45;
    }

    .order-price {
        text-align: right;
        min-width: 145px;
    }

    .order-price span {
        display: block;
        color: #777;
        font-size: 11px;
        font-weight: 800;
        margin-bottom: 4px;
    }

    .order-price strong {
        display: block;
        color: #e50914;
        font-size: 15px;
        font-weight: 900;
        white-space: nowrap;
    }

    .mini-track {
            margin-top: 12px;
            padding: 12px;
            border-radius: 12px;
            background: #fafafa;
            border: 1px solid #eeeeee;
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
        background: #ffffff;
        border: 1.5px solid #d7d7d7;
        color: #777;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        flex: 0 0 26px;
        transition: .2s ease;
    }

    .mini-dot.active {
        background: #e50914;
        border-color: #e50914;
        color: #ffffff;
        box-shadow: none;
    }

    .mini-line {
        height: 2px;
        background: #d7d7d7;
        flex: 1;
        min-width: 34px;
        margin: 0 10px;
        border-radius: 999px;
    }

    .mini-line.active {
        background: rgba(229, 9, 20, .75);
    }

    .order-card-foot {
        padding: 12px 15px;
        border-top: 1px solid #eeeeee;
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .payment-method {
        color: #777;
        font-size: 11.8px;
        font-weight: 800;
    }

    .payment-method strong {
        color: #111;
        font-weight: 900;
    }

    .order-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .btn-history {
        min-height: 34px;
        padding: 0 12px;
        border-radius: 10px;
        font-size: 11.8px;
        font-weight: 900;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        text-decoration: none !important;
        transition: .18s ease;
        border: 1px solid transparent;
    }

    .btn-invoice {
        background: #e50914;
        color: #fff !important;
        box-shadow: 0 8px 18px rgba(229, 9, 20, .16);
    }

    .btn-invoice:hover {
        background: #c90711;
        color: #fff !important;
        transform: translateY(-1px);
    }

    .btn-detail {
        background: #fff;
        color: #111 !important;
        border-color: #dedede;
    }

    .btn-detail:hover {
        background: #111;
        color: #fff !important;
        border-color: #111;
        transform: translateY(-1px);
    }

    .empty-history {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 16px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, .03);
        padding: 44px 20px;
        text-align: center;
    }

    .empty-icon {
        width: 62px;
        height: 62px;
        border-radius: 18px;
        background: #fff1f2;
        color: #e50914;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 14px;
    }

    .empty-history h4 {
        margin: 0 0 6px;
        color: #111;
        font-size: 16px;
        font-weight: 900;
    }

    .empty-history p {
        margin: 0;
        color: #777;
        font-size: 12.8px;
        font-weight: 600;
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
            Pantau pesanan motor berdasarkan status pengiriman, mulai dari dibuat, dikirim, sampai selesai.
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

    @php
        $allCount = $orders->count();

        $notSentCount = $orders->filter(function ($order) {
            $shippingStatus = optional($order->shipping)->status ?? 'belum dikirim';

            return $shippingStatus === 'belum dikirim'
                && !in_array($order->status, ['completed', 'canceled', 'cancelled']);
        })->count();

        $sendingCount = $orders->filter(function ($order) {
            $shippingStatus = optional($order->shipping)->status ?? 'belum dikirim';

            return $shippingStatus === 'sedang dikirim'
                || $order->status === 'shipped';
        })->count();

        $doneCount = $orders->filter(function ($order) {
            $shippingStatus = optional($order->shipping)->status ?? 'belum dikirim';

            return $shippingStatus === 'sampai'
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
                    } elseif ($shippingStatus === 'sampai' || $order->status === 'completed') {
                        $filterStatus = 'selesai';
                        $progressLevel = 3;
                    } elseif ($shippingStatus === 'sedang dikirim' || $order->status === 'shipped') {
                        $filterStatus = 'dikirim';
                        $progressLevel = 2;
                    } else {
                        $filterStatus = 'belum-dikirim';
                        $progressLevel = 1;
                    }

                    $paymentBadgeClass = $paymentStatus === 'paid' ? 'badge-paid' : 'badge-pending';
                    $paymentText = $paymentStatus === 'paid' ? 'Lunas' : 'Menunggu';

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
                        'sampai' => 'Selesai',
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

                            @if($isPickup)
                                <span style="color:#999;"> • Ambil di Showroom</span>
                            @else
                                <span style="color:#999;"> • Dikirim ke Alamat</span>
                            @endif
                        </div>

                        <div class="order-actions">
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