@extends('v_layouts.app')

@section('content')

<style>
    .cart-page {
        padding: 0 0 26px;
    }

    .cart-header {
        margin-bottom: 16px;
    }

    .cart-label {
        margin-bottom: 6px;
        color: #e50914;
        font-size: 12px;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: .7px;
    }

    .cart-title {
        margin: 0;
        color: #111;
        font-size: 30px;
        font-weight: 900;
        line-height: 1.15;
        letter-spacing: -.8px;
    }

    .cart-title span {
        color: #e50914;
    }

    .cart-subtitle {
        margin: 8px 0 0;
        color: #777;
        font-size: 14px;
        line-height: 1.6;
        max-width: 560px;
    }

    .cart-alert {
        border-radius: 12px;
        border: none;
        padding: 13px 15px;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 16px;
    }

    .cart-box {
        background: #fff;
        border: 1px solid #eeeeee;
        border-radius: 18px;
        box-shadow: 0 10px 26px rgba(0, 0, 0, .045);
        overflow: hidden;
    }

    .cart-toolbar {
        padding: 13px 18px;
        background: #fafafa;
        border-bottom: 1px solid #eeeeee;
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
        color: #111;
        font-size: 13px;
        font-weight: 900;
        cursor: pointer;
        margin: 0;
    }

    .cart-checkbox {
        width: 17px;
        height: 17px;
        accent-color: #e50914;
        cursor: pointer;
        flex: 0 0 auto;
    }

    .cart-selected-info {
        color: #777;
        font-size: 13px;
        font-weight: 700;
    }

    .cart-selected-info strong {
        color: #111;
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
        padding: 13px 14px;
        border: 1px solid #eeeeee;
        border-radius: 16px;
        margin-bottom: 12px;
        transition: .22s ease;
        background: #fff;
    }

    .cart-item:last-child {
        margin-bottom: 0;
    }

    .cart-item:hover {
        border-color: rgba(229, 9, 20, .22);
        box-shadow: 0 8px 20px rgba(0, 0, 0, .055);
        transform: translateY(-1px);
    }

    .cart-check-area {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .cart-image {
        height: 86px;
        background: #fafafa;
        border: 1px solid #eeeeee;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 9px;
        overflow: hidden;
    }

    .cart-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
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
        background: #111;
        color: #fff;
    }

    .badge-ready {
        background: #eaf9ef;
        color: #14823a;
    }

    .badge-sold {
        background: #fff0f1;
        color: #e50914;
    }

    .cart-name {
        margin: 0 0 7px;
        color: #111;
        font-size: 17px;
        font-weight: 900;
        line-height: 1.25;
        letter-spacing: -.3px;
    }

    .cart-price-mobile {
        display: none;
        margin: 0 0 8px;
        color: #e50914;
        font-size: 18px;
        font-weight: 900;
    }

    .cart-specs {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0;
        margin: 0;
        color: #555;
        font-size: 12px;
        font-weight: 700;
    }

    .cart-specs span {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 0 8px;
        border-right: 1px solid #dddddd;
        line-height: 1.5;
    }

    .cart-specs span:first-child {
        padding-left: 0;
    }

    .cart-specs span:last-child {
        border-right: none;
    }

    .cart-specs i {
        color: #222;
        font-size: 11px;
    }

    .cart-condition {
        margin-top: 8px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border-radius: 999px;
        background: #fff7f7;
        border: 1px solid rgba(229, 9, 20, .13);
        color: #444;
        font-size: 12px;
        font-weight: 700;
        width: fit-content;
    }

    .cart-condition i {
        color: #e50914;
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
        color: #e50914;
        font-size: 19px;
        font-weight: 900;
        text-align: right;
        white-space: nowrap;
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
        background: #f7f7f7;
        border: 1px solid #eeeeee;
        color: #444;
        font-size: 12px;
        font-weight: 900;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    .unit-info i {
        color: #e50914;
        font-size: 12px;
    }

    .cart-actions {
        display: flex;
        gap: 6px;
        align-items: center;
    }

    .btn-detail-cart,
    .btn-remove-cart {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        border: 1px solid #eeeeee;
        background: #fff;
        color: #111 !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: .22s ease;
        font-size: 12px;
    }

    .btn-detail-cart:hover {
        background: #111;
        border-color: #111;
        color: #fff !important;
    }

    .btn-remove-cart {
        color: #e50914 !important;
    }

    .btn-remove-cart:hover {
        background: #e50914;
        border-color: #e50914;
        color: #fff !important;
    }

    .cart-footer {
        padding: 16px 18px;
        border-top: 1px solid #eeeeee;
        background: #fafafa;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        flex-wrap: wrap;
    }

    .cart-total-info span {
        display: block;
        color: #777;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .cart-total-info strong {
        display: block;
        color: #e50914;
        font-size: 24px;
        font-weight: 900;
        line-height: 1;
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
        border: 1px solid #dddddd;
        background: #fff;
        color: #111 !important;
        font-size: 13px;
        font-weight: 900;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: .22s ease;
    }

    .btn-continue-cart:hover {
        background: #111;
        border-color: #111;
        color: #fff !important;
        transform: translateY(-1px);
    }

    .btn-checkout-cart {
        height: 44px;
        padding: 0 20px;
        border: none;
        border-radius: 12px;
        background: linear-gradient(135deg, #ff111c 0%, #e50914 100%);
        color: #fff;
        font-size: 13px;
        font-weight: 900;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 10px 20px rgba(229, 9, 20, .20);
        transition: .22s ease;
    }

    .btn-checkout-cart:hover {
        background: linear-gradient(135deg, #d90812 0%, #b70710 100%);
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 12px 26px rgba(229, 9, 20, .28);
    }

    .btn-checkout-cart:disabled {
        background: #bdbdbd;
        box-shadow: none;
        cursor: not-allowed;
        transform: none;
    }

    .cart-note {
        width: 100%;
        margin: 0;
        color: #777;
        font-size: 12px;
        line-height: 1.6;
    }

    .cart-note i {
        color: #e50914;
        margin-right: 5px;
    }

    .empty-cart {
        text-align: center;
        padding: 60px 22px;
        background: #fff;
        border: 1px dashed #dddddd;
        border-radius: 20px;
    }

    .empty-cart-icon {
        width: 70px;
        height: 70px;
        margin: 0 auto 16px;
        border-radius: 50%;
        background: #fff1f2;
        color: #e50914;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
    }

    .empty-cart h3 {
        margin: 0 0 8px;
        color: #111;
        font-size: 23px;
        font-weight: 900;
    }

    .empty-cart p {
        margin: 0 0 20px;
        color: #777;
        font-size: 14px;
        line-height: 1.7;
    }

    .btn-empty-shop {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 46px;
        padding: 0 20px;
        border-radius: 13px;
        background: #e50914;
        color: #fff !important;
        font-size: 14px;
        font-weight: 900;
        transition: .22s ease;
    }

    .btn-empty-shop:hover {
        background: #b70710;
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
                        $qty = 1;
                        $subtotal = $produk->harga;
                        $totalHarga += $subtotal;
                        $totalUnit += 1;
                    @endphp

                    <div class="cart-item">
                        <div class="cart-check-area">
                            <input
                                type="checkbox"
                                class="cart-checkbox cart-check-item"
                                value="{{ $produk->id_produk }}"
                                data-price="{{ $subtotal }}"
                                data-qty="1"
                                checked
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
                                Rp {{ number_format($produk->harga, 0, ',', '.') }}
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
                                Rp {{ number_format($produk->harga, 0, ',', '.') }}
                            </p>

                            <div class="cart-side-bottom">
                                <div class="unit-info">
                                    <i class="fa fa-check-circle"></i>
                                    1 Unit
                                </div>

                                <div class="cart-actions">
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
                    total += parseInt(checkbox.dataset.price || 0);
                    count += 1;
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
                });
            }

            if (checkoutButton) {
                checkoutButton.disabled = count === 0;
            }

            if (checkAll) {
                checkAll.checked = count === itemChecks.length;
            }
        }

        if (checkAll) {
            checkAll.addEventListener('change', function () {
                itemChecks.forEach(function (checkbox) {
                    checkbox.checked = checkAll.checked;
                });

                updateSelectedCart();
            });
        }

        itemChecks.forEach(function (checkbox) {
            checkbox.addEventListener('change', updateSelectedCart);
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