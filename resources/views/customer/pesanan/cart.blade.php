@extends('layouts.app')

@section('content')

<style>
    .cart-page {
        --cp-surface: #141418;
        --cp-surface-2: #1b1b22;
        --cp-surface-hover: #1f1f27;
        --cp-border: rgba(255, 255, 255, 0.09);
        --cp-border-dashed: rgba(255, 255, 255, 0.16);
        --cp-text: #f8fafc;
        --cp-text-sub: #cbd5e1;
        --cp-text-muted: #94a3b8;
        --cp-shadow: 0 14px 32px rgba(0, 0, 0, .35);
        --cp-red-soft: rgba(225, 29, 46, .14);
        --cp-red-border: rgba(225, 29, 46, .32);
        --cp-ready-bg: rgba(22, 163, 74, .16);
        --cp-ready-text: #4ade80;
        --cp-sold-bg: rgba(225, 29, 46, .16);
        --cp-sold-text: #ff5b69;
        padding: 0 0 26px;
    }

    html[data-theme="light"] .cart-page {
        --cp-surface: #ffffff;
        --cp-surface-2: #f8fafc;
        --cp-surface-hover: #f1f5f9;
        --cp-border: #e5e7eb;
        --cp-border-dashed: #cbd5e1;
        --cp-text: #0f172a;
        --cp-text-sub: #334155;
        --cp-text-muted: #64748b;
        --cp-shadow: 0 10px 26px rgba(15, 23, 42, .06);
        --cp-red-soft: #fff1f2;
        --cp-red-border: rgba(225, 29, 46, .18);
        --cp-ready-bg: #eaf9ef;
        --cp-ready-text: #14823a;
        --cp-sold-bg: #fff0f1;
        --cp-sold-text: #e11d2e;
    }

    .cart-header {
        margin-bottom: 18px;
    }

    .cart-label {
        margin-bottom: 6px;
        color: #e11d2e;
        font-size: 12px;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: .8px;
    }

    .cart-title {
        margin: 0;
        color: var(--cp-text) !important;
        font-size: 30px;
        font-weight: 900;
        line-height: 1.15;
        letter-spacing: -.8px;
    }

    .cart-title span {
        color: #e11d2e;
    }

    .cart-subtitle {
        margin: 8px 0 0;
        color: var(--cp-text-muted);
        font-size: 14px;
        line-height: 1.6;
        max-width: 560px;
    }

    .cart-alert {
        border-radius: 12px;
        border: 1px solid transparent;
        padding: 13px 15px;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 16px;
    }

    .cart-alert.alert-success {
        background: #14532d !important;
        border-color: #22c55e !important;
        color: #f0fdf4 !important;
    }

    .cart-alert.alert-danger {
        background: #7f1d1d !important;
        border-color: #f87171 !important;
        color: #fef2f2 !important;
    }

    .cart-page .cart-alert.alert-success strong {
        color: #f0fdf4 !important;
    }

    .cart-page .cart-alert.alert-danger strong {
        color: #fef2f2 !important;
    }

    .cart-alert .close {
        color: inherit;
        opacity: .8;
        text-shadow: none;
    }

    .cart-alert .close:hover,
    .cart-alert .close:focus {
        color: inherit;
        opacity: 1;
    }

    html[data-theme="light"] .cart-alert.alert-success {
        background: #ecfdf5 !important;
        border-color: #a7f3d0 !important;
        color: #166534 !important;
    }

    html[data-theme="light"] .cart-alert.alert-danger {
        background: #fef2f2 !important;
        border-color: #fecaca !important;
        color: #b91c1c !important;
    }

    html[data-theme="light"] .cart-page .cart-alert.alert-success strong {
        color: #166534 !important;
    }

    html[data-theme="light"] .cart-page .cart-alert.alert-danger strong {
        color: #b91c1c !important;
    }

    .cart-box {
        background: var(--cp-surface);
        border: 1px solid var(--cp-border);
        border-radius: 18px;
        box-shadow: var(--cp-shadow);
        overflow: hidden;
    }

    .cart-toolbar {
        padding: 13px 18px;
        background: var(--cp-surface-2);
        border-bottom: 1px solid var(--cp-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
    }

    .check-all-wrap {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: var(--cp-text);
        font-size: 13px;
        font-weight: 800;
        cursor: pointer;
        margin: 0;
    }

    .cart-checkbox {
        width: 17px;
        height: 17px;
        accent-color: #e11d2e;
        cursor: pointer;
        flex: 0 0 auto;
    }

    .cart-selected-info {
        color: var(--cp-text-muted);
        font-size: 13px;
        font-weight: 700;
    }

    .cart-selected-info strong {
        color: var(--cp-text);
        font-weight: 900;
    }

    .cart-list {
        padding: 14px;
    }

    .cart-item {
        display: grid;
        grid-template-columns: 28px 104px 1fr 176px;
        gap: 14px;
        align-items: center;
        padding: 14px;
        border: 1px solid var(--cp-border);
        border-radius: 16px;
        margin-bottom: 12px;
        transition: .22s ease;
        background: var(--cp-surface-2);
    }

    .cart-item:last-child {
        margin-bottom: 0;
    }

    .cart-item:hover {
        border-color: var(--cp-red-border);
        background: var(--cp-surface-hover);
        transform: translateY(-1px);
    }

    .cart-check-area {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .cart-image {
        height: 86px;
        background: var(--cp-surface);
        border: 1px solid var(--cp-border);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 6px;
        overflow: hidden;
    }

    .cart-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 10px;
        display: block;
    }

    .cart-info {
        min-width: 0;
    }

    .cart-topline {
        display: flex;
        align-items: center;
        gap: 7px;
        flex-wrap: wrap;
        margin-bottom: 7px;
    }

    .cart-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 9px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 900;
        text-transform: uppercase;
        line-height: 1;
    }

    .badge-merk {
        background: #e11d2e;
        color: #fff;
    }

    .badge-ready {
        background: var(--cp-ready-bg);
        color: var(--cp-ready-text);
    }

    .badge-sold {
        background: var(--cp-sold-bg);
        color: var(--cp-sold-text);
    }

    .cart-name {
        margin: 0 0 7px;
        color: var(--cp-text) !important;
        font-size: 17px;
        font-weight: 900;
        line-height: 1.25;
        letter-spacing: -.3px;
    }

    .cart-price-mobile {
        display: none;
        margin: 0 0 8px;
        color: #e11d2e;
        font-size: 18px;
        font-weight: 900;
    }

    .cart-specs {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0;
        margin: 0;
        color: var(--cp-text-sub);
        font-size: 12px;
        font-weight: 600;
    }

    .cart-specs span {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 0 8px;
        border-right: 1px solid var(--cp-border);
        line-height: 1.5;
    }

    .cart-specs span:first-child {
        padding-left: 0;
    }

    .cart-specs span:last-child {
        border-right: none;
    }

    .cart-specs i {
        color: var(--cp-text-muted);
        font-size: 11px;
    }

    .cart-condition {
        margin-top: 8px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 999px;
        background: var(--cp-red-soft);
        border: 1px solid var(--cp-red-border);
        color: var(--cp-text-sub);
        font-size: 12px;
        font-weight: 700;
        width: fit-content;
    }

    .cart-condition i {
        color: #e11d2e;
        font-size: 12px;
    }

    .cart-side {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        justify-content: center;
        gap: 12px;
    }

    .cart-price {
        margin: 0;
        color: #ff4757;
        font-size: 19px;
        font-weight: 900;
        text-align: right;
        white-space: nowrap;
    }

    .cart-price-original {
        display: block;
        color: var(--cp-text-muted);
        font-size: 11px;
        font-weight: 600;
        text-decoration: line-through;
    }

    .cart-price-agreed-label {
        display: block;
        color: #16a34a;
        font-size: 11px;
        font-weight: 800;
        text-align: right;
    }

    html[data-theme="light"] .cart-price {
        color: #e11d2e;
    }

    .cart-side-bottom {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        flex-wrap: wrap;
    }

    .unit-info {
        height: 34px;
        padding: 0 12px;
        border-radius: 999px;
        background: var(--cp-surface);
        border: 1px solid var(--cp-border);
        color: var(--cp-text-sub);
        font-size: 12px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    .unit-info i {
        color: #e11d2e;
        font-size: 12px;
    }

    .cart-actions {
        display: flex;
        gap: 6px;
        align-items: center;
        flex-wrap: wrap;
    }

    .cart-quantity-form {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin: 0;
        padding: 3px;
        border: 1px solid var(--cp-border);
        border-radius: 10px;
        background: var(--cp-surface);
    }

    .cart-quantity-form label {
        margin: 0 2px 0 5px;
        color: var(--cp-text-sub);
        font-size: 11px;
        font-weight: 700;
    }

    .cart-quantity-input {
        width: 58px;
        height: 30px;
        padding: 0 5px;
        border: 1px solid var(--cp-border);
        border-radius: 7px;
        background: var(--cp-surface-2);
        color: var(--cp-text);
        font-size: 13px;
        font-weight: 700;
        text-align: center;
    }

    .cart-quantity-form .btn-detail-cart {
        width: 30px;
        height: 30px;
    }

    .btn-detail-cart,
    .btn-remove-cart {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        border: 1px solid var(--cp-border);
        background: var(--cp-surface);
        color: var(--cp-text) !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: .22s ease;
        font-size: 12px;
    }

    .btn-detail-cart:hover {
        background: #e11d2e;
        border-color: #e11d2e;
        color: #fff !important;
    }

    .btn-remove-cart {
        color: #ff5b69 !important;
    }

    html[data-theme="light"] .btn-remove-cart {
        color: #e11d2e !important;
    }

    .btn-remove-cart:hover {
        background: #e11d2e;
        border-color: #e11d2e;
        color: #fff !important;
    }

    .cart-footer {
        padding: 16px 18px;
        border-top: 1px solid var(--cp-border);
        background: var(--cp-surface-2);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        flex-wrap: wrap;
    }

    .cart-total-info span {
        display: block;
        color: var(--cp-text-muted);
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .cart-total-info strong {
        display: block;
        color: #ff4757;
        font-size: 24px;
        font-weight: 900;
        line-height: 1;
    }

    html[data-theme="light"] .cart-total-info strong {
        color: #e11d2e;
    }

    .cart-footer-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-continue-cart {
        height: 44px;
        padding: 0 16px;
        border-radius: 12px;
        border: 1px solid var(--cp-border);
        background: var(--cp-surface);
        color: var(--cp-text) !important;
        font-size: 13px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: .22s ease;
    }

    .btn-continue-cart:hover {
        background: var(--cp-surface-hover);
        border-color: #e11d2e;
        color: var(--cp-text) !important;
        transform: translateY(-1px);
    }

    .btn-checkout-cart {
        height: 44px;
        padding: 0 20px;
        border: none;
        border-radius: 12px;
        background: linear-gradient(135deg, #ff2436 0%, #dc2626 100%);
        color: #fff;
        font-size: 13px;
        font-weight: 900;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 10px 20px rgba(225, 29, 46, .28);
        transition: .22s ease;
    }

    .btn-checkout-cart:hover {
        background: linear-gradient(135deg, #d90812 0%, #b70710 100%);
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 12px 26px rgba(225, 29, 46, .36);
    }

    .btn-checkout-cart:disabled {
        background: #475569;
        color: #cbd5e1;
        box-shadow: none;
        cursor: not-allowed;
        transform: none;
    }

    .cart-note {
        width: 100%;
        margin: 0;
        color: var(--cp-text-muted);
        font-size: 12px;
        line-height: 1.6;
    }

    .cart-note i {
        color: #e11d2e;
        margin-right: 5px;
    }

    .empty-cart {
        text-align: center;
        padding: 64px 24px;
        background: var(--cp-surface);
        border: 1px dashed var(--cp-border-dashed);
        border-radius: 20px;
        box-shadow: var(--cp-shadow);
    }

    .empty-cart-icon {
        width: 72px;
        height: 72px;
        margin: 0 auto 18px;
        border-radius: 50%;
        background: var(--cp-red-soft);
        border: 1px solid var(--cp-red-border);
        color: #e11d2e;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
    }

    .empty-cart h3 {
        margin: 0 0 8px;
        color: var(--cp-text) !important;
        font-size: 23px;
        font-weight: 900;
    }

    .empty-cart p {
        margin: 0 0 22px;
        color: var(--cp-text-muted);
        font-size: 14px;
        line-height: 1.7;
    }

    .btn-empty-shop {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 46px;
        padding: 0 22px;
        border-radius: 13px;
        background: linear-gradient(135deg, #ff2436 0%, #dc2626 100%);
        color: #fff !important;
        font-size: 14px;
        font-weight: 900;
        text-decoration: none !important;
        box-shadow: 0 10px 22px rgba(225, 29, 46, .28);
        transition: .22s ease;
    }

    .btn-empty-shop:hover {
        background: linear-gradient(135deg, #d90812 0%, #b70710 100%);
        transform: translateY(-1px);
    }

    @media (max-width: 991px) {
        .cart-item {
            grid-template-columns: 28px 104px 1fr;
        }

        .cart-side {
            grid-column: 3 / -1;
            align-items: flex-start;
        }

        .cart-price {
            display: none;
        }

        .cart-price-mobile {
            display: block;
        }

        .cart-side-bottom {
            justify-content: flex-start;
        }

        .cart-title {
            font-size: 28px;
        }
    }

    @media (max-width: 767px) {
        .cart-item {
            grid-template-columns: 26px 1fr;
            gap: 12px;
            padding: 13px;
        }

        .cart-image {
            grid-column: 2 / -1;
            height: 150px;
        }

        .cart-info,
        .cart-side {
            grid-column: 2 / -1;
        }

        .cart-title {
            font-size: 26px;
        }

        .cart-box {
            border-radius: 18px;
        }

        .cart-footer {
            align-items: flex-start;
        }

        .cart-footer-actions {
            width: 100%;
        }

        .btn-continue-cart,
        .btn-checkout-cart,
        .checkout-selected-form {
            width: 100%;
        }
    }
</style>

<div class="cart-page">

    <div class="cart-header">
        <div class="cart-label">Keranjang</div>
        <h2 class="cart-title">Keranjang <span>Belanja</span></h2>
        <p class="cart-subtitle">
            Pilih unit motor yang ingin dilanjutkan ke checkout.
        </p>
    </div>

    @if(session()->has('success'))
        <div class="alert alert-success alert-dismissible cart-alert" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <strong>{{ session('success') }}</strong>
        </div>
    @endif

    @if(session()->has('error'))
        <div class="alert alert-danger alert-dismissible cart-alert" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <strong>{{ session('error') }}</strong>
        </div>
    @endif

    @php
        $cart = session('cart', []);
        $totalHarga = 0;
        $totalBerat = 0;
        $totalUnit = 0;
    @endphp

    @if(count($cart) > 0)
        <div class="cart-box">

            <div class="cart-toolbar">
                <label class="check-all-wrap">
                    <input type="checkbox" id="checkAllCart" class="cart-checkbox" checked>
                    <span>Pilih Semua</span>
                </label>

                <div class="cart-selected-info">
                    Dipilih: <strong id="selectedCount">0</strong> motor
                </div>
            </div>

            <div class="cart-list">
                @foreach($produkList as $produk)
                    @php
                        $qty = min(max(1, (int) ($cart[$produk->id_produk] ?? 1)), max(1, (int) $produk->stok));
                        $hasAgreedPrice = isset($negotiatedPrices[$produk->id_produk]);
                        $unitPrice = $hasAgreedPrice ? (float) $negotiatedPrices[$produk->id_produk] : (float) $produk->harga;
                        $subtotal = $unitPrice * $qty;
                        $totalHarga += $subtotal;
                        $totalUnit += $qty;
                    @endphp

                    <div class="cart-item">
                        <div class="cart-check-area">
                            <input
                                type="checkbox"
                                class="cart-checkbox cart-check-item"
                                value="{{ $produk->id_produk }}"
                                data-price="{{ $subtotal }}"
                                data-unit-price="{{ $unitPrice }}"
                                data-qty="{{ $qty }}"
                                {{ $produk->status !== 'Tersedia' || $produk->status_iklan !== 'Tayang' || $produk->stok < 1 ? 'disabled' : '' }}
                                {{ $produk->status === 'Tersedia' && $produk->status_iklan === 'Tayang' && $produk->stok > 0 ? 'checked' : '' }}
                            >
                        </div>

                        <div class="cart-image">
                            @php
                                $fotoPath = ($produk && $produk->foto) ? public_path('storage/img-produk/thumb_md_' . $produk->foto) : null;
                                $fotoOrigPath = ($produk && $produk->foto) ? public_path('storage/img-produk/' . $produk->foto) : null;
                                if ($fotoPath && file_exists($fotoPath)) {
                                    $cartImgSrc = asset('storage/img-produk/thumb_md_' . $produk->foto);
                                } elseif ($fotoOrigPath && file_exists($fotoOrigPath)) {
                                    $cartImgSrc = asset('storage/img-produk/' . $produk->foto);
                                } else {
                                    $cartImgSrc = asset('image/no-image.png');
                                }
                            @endphp
                            <img src="{{ $cartImgSrc }}" alt="{{ $produk->nama_motor }}" onerror="this.onerror=null;this.src='{{ asset('image/no-image.png') }}';">
                        </div>

                        <div class="cart-info">
                            <div class="cart-topline">
                                <span class="cart-badge badge-merk">
                                    {{ $produk->merk ?? '-' }}
                                </span>

                                @if($produk->status == 'Tersedia')
                                    <span class="cart-badge badge-ready">
                                        {{ $produk->status }}
                                    </span>
                                @else
                                    <span class="cart-badge badge-sold">
                                        {{ $produk->status }}
                                    </span>
                                @endif
                            </div>

                            <h3 class="cart-name">
                                {{ $produk->nama_motor }}
                            </h3>

                            <p class="cart-price-mobile">
                                @if ($hasAgreedPrice)
                                    <span class="cart-price-agreed-label" style="text-align:left;">Harga disepakati</span>
                                    Rp {{ number_format($unitPrice, 0, ',', '.') }}
                                    <span class="cart-price-original">Harga iklan Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
                                @else
                                    Rp {{ number_format($unitPrice, 0, ',', '.') }}
                                @endif
                            </p>

                            <div class="cart-specs">
                                <span>
                                    <i class="fa fa-calendar"></i>
                                    {{ $produk->tahun ?? '-' }}
                                </span>

                                <span>
                                    <i class="fa fa-sliders"></i>
                                    {{ $produk->tipe ?? '-' }}
                                </span>

                                <span>
                                    <i class="fa fa-cogs"></i>
                                    {{ $produk->kapasitas_mesin ?? '-' }} CC
                                </span>

                                <span>
                                    <i class="fa fa-dashboard"></i>
                                    {{ $produk->km ? number_format($produk->km, 0, ',', '.') . ' KM' : '-' }}
                                </span>
                            </div>

                            <div class="cart-condition">
                                <i class="fa fa-check-circle"></i>
                                <span>Kondisi: <strong>{{ $produk->kondisi ?? '-' }}</strong></span>
                            </div>
                        </div>

                        <div class="cart-side">
                            <p class="cart-price">
                                @if ($hasAgreedPrice)
                                    <span class="cart-price-agreed-label">Harga disepakati</span>
                                    Rp {{ number_format($unitPrice, 0, ',', '.') }}
                                    <span class="cart-price-original">Harga iklan Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
                                @else
                                    Rp {{ number_format($unitPrice, 0, ',', '.') }}
                                @endif
                            </p>

                            <div class="cart-side-bottom">
                                <div class="unit-info">
                                    <i class="fa fa-check-circle"></i>
                                    Stok: {{ $produk->stok }} unit
                                </div>

                                <div class="cart-actions">
                                    @if ($produk->status === 'Tersedia' && $produk->status_iklan === 'Tayang' && $produk->stok > 0)
                                        <form action="{{ route('order.updateCart', $produk->id_produk) }}" method="POST" class="cart-quantity-form">
                                            @csrf
                                            <label for="quantity-{{ $produk->id_produk }}">Jumlah</label>
                                            <input
                                                type="number"
                                                id="quantity-{{ $produk->id_produk }}"
                                                name="quantity"
                                                class="cart-quantity-input"
                                                min="1"
                                                max="{{ $produk->stok }}"
                                                value="{{ $qty }}"
                                                data-product-id="{{ $produk->id_produk }}"
                                                aria-label="Jumlah {{ $produk->nama_motor }}"
                                            >
                                            <button type="submit" class="btn-detail-cart" title="Perbarui jumlah">
                                                <i class="fa fa-refresh"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="cart-badge badge-sold">Stok tidak tersedia</span>
                                    @endif
                                    <a href="{{ route('produk.detail', $produk->id_produk) }}" class="btn-detail-cart" title="Detail Motor">
                                        <i class="fa fa-search-plus"></i>
                                    </a>

                                    <form action="{{ route('order.removeCart', $produk->id_produk) }}" method="post" onsubmit="return confirm('Yakin ingin menghapus motor ini dari keranjang?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-remove-cart" title="Hapus dari Keranjang">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="cart-footer">
                <div class="cart-total-info">
                    <span>Total Motor Dipilih</span>
                    <strong id="selectedTotalText">Rp 0</strong>
                </div>

                <div class="cart-footer-actions">
                    <a href="{{ route('produk.all') }}" class="btn-continue-cart">
                        <i class="fa fa-motorcycle"></i> Lihat Motor Lain
                    </a>

                    <form action="{{ route('order.checkout') }}" method="post" class="checkout-selected-form" id="checkoutSelectedForm" style="margin: 0;">
                        @csrf

                        <input type="hidden" name="total_price" id="selectedTotalInput" value="0">
                        <input type="hidden" name="total_weight" id="selectedWeightInput" value="0">

                        <div id="selectedItemsContainer"></div>

                        <button type="submit" class="btn-checkout-cart" id="checkoutButton">
                            Lanjut Checkout <i class="fa fa-arrow-right"></i>
                        </button>
                    </form>
                </div>

                <p class="cart-note">
                    <i class="fa fa-info-circle"></i>
                    Pengambilan atau pengiriman akan dipilih pada tahap checkout.
                </p>
            </div>

        </div>
    @else
        <div class="empty-cart">
            <div class="empty-cart-icon">
                <i class="fa fa-shopping-cart"></i>
            </div>

            <h3>Keranjang Masih Kosong</h3>
            <p>
                Belum ada motor yang ditambahkan ke keranjang.
                Pilih motor terlebih dahulu sebelum melanjutkan checkout.
            </p>

            <a href="{{ route('produk.all') }}" class="btn-empty-shop">
                <i class="fa fa-motorcycle"></i> Lihat Katalog Motor
            </a>
        </div>
    @endif

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const checkAll = document.getElementById('checkAllCart');
        const itemChecks = document.querySelectorAll('.cart-check-item');
        const selectedTotalText = document.getElementById('selectedTotalText');
        const selectedTotalInput = document.getElementById('selectedTotalInput');
        const selectedWeightInput = document.getElementById('selectedWeightInput');
        const selectedCount = document.getElementById('selectedCount');
        const checkoutButton = document.getElementById('checkoutButton');
        const checkoutForm = document.getElementById('checkoutSelectedForm');
        const selectedItemsContainer = document.getElementById('selectedItemsContainer');

        function formatRupiah(number) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(number);
        }

        function updateSelectedCart() {
            let total = 0;
            let count = 0;
            let selectedIds = [];

            itemChecks.forEach(function (checkbox) {
                if (checkbox.checked) {
                    const quantityInput = document.querySelector('.cart-quantity-input[data-product-id="' + checkbox.value + '"]');
                    const quantity = quantityInput ? Math.max(1, parseInt(quantityInput.value || 1, 10)) : 1;
                    const unitPrice = parseInt(checkbox.dataset.unitPrice || checkbox.dataset.price || 0, 10);
                    total += unitPrice * quantity;
                    count += quantity;
                    selectedIds.push(checkbox.value);
                }
            });

            if (selectedTotalText) {
                selectedTotalText.textContent = formatRupiah(total);
            }

            if (selectedTotalInput) {
                selectedTotalInput.value = total;
            }

            if (selectedWeightInput) {
                selectedWeightInput.value = 0;
            }

            if (selectedCount) {
                selectedCount.textContent = count;
            }

            if (selectedItemsContainer) {
                selectedItemsContainer.innerHTML = '';

                selectedIds.forEach(function (id) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'selected_items[]';
                    input.value = id;
                    selectedItemsContainer.appendChild(input);

                    const quantityInput = document.querySelector('.cart-quantity-input[data-product-id="' + id + '"]');
                    const quantity = quantityInput ? Math.max(1, parseInt(quantityInput.value || 1, 10)) : 1;
                    const quantityField = document.createElement('input');
                    quantityField.type = 'hidden';
                    quantityField.name = 'quantities[' + id + ']';
                    quantityField.value = quantity;
                    selectedItemsContainer.appendChild(quantityField);
                });
            }

            if (checkoutButton) {
                checkoutButton.disabled = count === 0;
            }

            if (checkAll) {
                const availableChecks = Array.from(itemChecks).filter(function (checkbox) {
                    return !checkbox.disabled;
                });
                checkAll.checked = availableChecks.length > 0 && availableChecks.every(function (checkbox) {
                    return checkbox.checked;
                });
            }
        }

        if (checkAll) {
            checkAll.addEventListener('change', function () {
                itemChecks.forEach(function (checkbox) {
                    if (!checkbox.disabled) {
                        checkbox.checked = checkAll.checked;
                    }
                });

                updateSelectedCart();
            });
        }

        itemChecks.forEach(function (checkbox) {
            checkbox.addEventListener('change', updateSelectedCart);
        });

        document.querySelectorAll('.cart-quantity-input').forEach(function (input) {
            input.addEventListener('input', updateSelectedCart);
        });

        if (checkoutForm) {
            checkoutForm.addEventListener('submit', function (event) {
                let hasSelected = false;

                itemChecks.forEach(function (checkbox) {
                    if (checkbox.checked) {
                        hasSelected = true;
                    }
                });

                if (!hasSelected) {
                    event.preventDefault();
                    alert('Pilih minimal satu motor untuk melanjutkan checkout.');
                }
            });
        }

        updateSelectedCart();
    });

    @if(count($cart) === 0)
    // Pemulihan otomatis jika keranjang server kosong tapi ada motor di struk 3D Showroom
    (function () {
        try {
            const raw = sessionStorage.getItem('mm_showroom_cart');
            if (raw) {
                const items = JSON.parse(raw);
                if (Array.isArray(items) && items.length > 0) {
                    const ids = items.map(function (item) { return item.id; }).filter(Boolean);
                    const syncKey = 'mm_synced_' + ids.slice().sort().join('_');
                    if (ids.length > 0 && !sessionStorage.getItem(syncKey)) {
                        sessionStorage.setItem(syncKey, '1');
                        window.location.replace("{{ route('order.syncShowroom') }}?ids=" + encodeURIComponent(ids.join(',')));
                    }
                }
            }
        } catch (e) {}
    })();
    @endif
</script>

@endsection