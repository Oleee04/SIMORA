@extends('layouts.app')

@section('content')

<style>
    .checkout-page {
        max-width: 1120px;
        margin: 0 auto;
        padding: 6px 0 32px;
    }

    .checkout-header {
        margin-bottom: 18px;
    }

    .checkout-label {
        margin-bottom: 5px;
        color: #e50914;
        font-size: 11px;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: .9px;
    }

    .checkout-title {
        margin: 0;
        color: #111;
        font-size: 28px;
        font-weight: 900;
        line-height: 1.12;
        letter-spacing: -.8px;
    }

    .checkout-title span {
        color: #e50914;
    }

    .checkout-subtitle {
        margin: 8px 0 0;
        color: #777;
        font-size: 13px;
        line-height: 1.6;
        max-width: 620px;
    }

    .checkout-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 360px;
        gap: 18px;
        align-items: start;
    }

    .checkout-main {
        display: grid;
        gap: 14px;
    }

    .checkout-card {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 14px;
        box-shadow: 0 10px 24px rgba(0, 0, 0, .035);
        overflow: hidden;
    }

    .checkout-card-head {
        padding: 14px 16px 12px;
        border-bottom: 1px solid #eeeeee;
        background: #fff;
    }

    .checkout-card-head h3 {
        margin: 0;
        color: #111;
        font-size: 15px;
        font-weight: 900;
        letter-spacing: -.25px;
    }

    .checkout-card-head p {
        margin: 4px 0 0;
        color: #777;
        font-size: 11.5px;
        font-weight: 600;
        line-height: 1.45;
    }

    .checkout-card-body {
        padding: 15px 16px 16px;
    }

    .method-grid,
    .payment-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 11px;
    }

    .method-option,
    .payment-option {
        position: relative;
        cursor: pointer;
        margin: 0;
        display: block;
    }

    .method-option input,
    .payment-option input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .method-box,
    .payment-box {
        min-height: 102px;
        border: 1px solid #e3e3e3;
        border-radius: 13px;
        padding: 13px;
        background: #fff;
        transition: .2s ease;
        position: relative;
    }

    .method-box:hover,
    .payment-box:hover {
        border-color: #e50914;
        box-shadow: 0 8px 18px rgba(229, 9, 20, .06);
    }

    .method-option input:checked + .method-box,
    .payment-option input:checked + .payment-box {
        border-color: #e50914;
        background: #fffafa;
        box-shadow: 0 0 0 3px rgba(229, 9, 20, .075);
    }

    .method-icon,
    .payment-icon {
        width: 31px;
        height: 31px;
        border-radius: 10px;
        background: #fff1f2;
        color: #e50914;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 9px;
        font-size: 13px;
    }

    .method-box strong,
    .payment-info strong {
        display: block;
        color: #111;
        font-size: 12.5px;
        font-weight: 900;
        margin-bottom: 5px;
        padding-right: 22px;
    }

    .method-box span,
    .payment-info span {
        display: block;
        color: #6f6f6f;
        font-size: 11.2px;
        font-weight: 600;
        line-height: 1.45;
    }

    .payment-check {
        position: absolute;
        right: 10px;
        top: 10px;
        width: 21px;
        height: 21px;
        border-radius: 50%;
        background: #e50914;
        color: #fff;
        display: none;
        align-items: center;
        justify-content: center;
        font-size: 9px;
    }

    .payment-option input:checked + .payment-box .payment-check {
        display: flex;
    }

    .payment-option.disabled {
        cursor: not-allowed;
    }

    .payment-option.disabled .payment-box {
        background: #f7f7f7;
        border-color: #e3e3e3;
        opacity: .55;
        box-shadow: none;
    }

    .payment-option.disabled .payment-box:hover {
        border-color: #e3e3e3;
        box-shadow: none;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px 14px;
        max-width: 620px;
        margin-right: auto;
    }

    .form-group-custom {
        margin-bottom: 0;
    }

    .form-group-custom.full {
        grid-column: 1 / -1;
        max-width: 620px;
    }

    .form-group-custom label {
        display: block;
        margin-bottom: 6px;
        color: #333;
        font-size: 11.5px;
        font-weight: 900;
    }

    .checkout-control {
        width: 100%;
        max-width: 100%;
        min-height: 40px;
        border: 1px solid #dcdcdc;
        border-radius: 10px;
        padding: 0 12px;
        background: #fff;
        color: #111;
        font-size: 12.5px;
        font-weight: 700;
        outline: none;
        transition: .2s ease;
    }

    textarea.checkout-control {
        min-height: 74px;
        padding-top: 10px;
        resize: vertical;
        line-height: 1.55;
    }

    .checkout-control:focus {
        border-color: #e50914;
        box-shadow: 0 0 0 3px rgba(229, 9, 20, .075);
    }

    .checkout-control[readonly] {
        background: #fafafa;
        color: #555;
        cursor: not-allowed;
    }

    .checkout-control.is-invalid {
        border-color: #e50914 !important;
        box-shadow: 0 0 0 3px rgba(229, 9, 20, .08) !important;
    }

    .field-error {
        display: none;
        margin-top: 5px;
        font-size: 11.5px;
        font-weight: 700;
        color: #e50914;
    }

    .field-error.show {
        display: block;
    }

    .shipping-zone-box {
        display: none;
    }

    .shipping-zone-box.active {
        display: block;
    }

    .info-note {
        margin: 12px 0 0;
        padding: 10px 11px;
        border: 1px solid #eeeeee;
        border-radius: 11px;
        background: #fafafa;
        color: #666;
        font-size: 11.5px;
        line-height: 1.5;
        font-weight: 600;
    }

    .info-note i {
        color: #e50914;
        margin-right: 6px;
    }

    .summary-card {
        position: sticky;
        top: 92px;
    }

    .summary-product-list {
        display: grid;
        gap: 10px;
        margin-bottom: 14px;
    }

    .summary-product {
        display: grid;
        grid-template-columns: 68px 1fr;
        gap: 11px;
        align-items: center;
        padding: 10px;
        border: 1px solid #eeeeee;
        border-radius: 13px;
        background: #fff;
    }

    .summary-product-img {
        height: 60px;
        border: 1px solid #eeeeee;
        border-radius: 11px;
        background: #fafafa;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 6px;
        overflow: hidden;
    }

    .summary-product-img img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .summary-product-info h4 {
        margin: 0 0 4px;
        color: #111;
        font-size: 12.5px;
        font-weight: 900;
        line-height: 1.3;
    }

    .summary-product-info p {
        margin: 0 0 5px;
        color: #777;
        font-size: 10.7px;
        font-weight: 700;
        line-height: 1.4;
    }

    .summary-product-info strong {
        color: #e50914;
        font-size: 12.5px;
        font-weight: 900;
    }

    .summary-line {
        height: 1px;
        background: #eeeeee;
        margin: 14px 0;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        align-items: center;
        margin-bottom: 10px;
        color: #606060;
        font-size: 12.2px;
        font-weight: 700;
    }

    .summary-row strong {
        color: #111;
        font-weight: 900;
        text-align: right;
        white-space: nowrap;
    }

    .payment-summary-badge {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 11px 12px;
        margin: 13px 0 0;
        border-radius: 12px;
        background: #fafafa;
        border: 1px solid #e9e9e9;
        color: #111;
    }

    .payment-summary-badge span {
        display: block;
        color: #777;
        font-size: 10.5px;
        font-weight: 800;
        margin-bottom: 3px;
    }

    .payment-summary-badge strong {
        display: block;
        color: #111;
        font-size: 12.5px;
        font-weight: 900;
    }

    .payment-summary-badge i {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        background: #fff1f2;
        color: #e50914;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .summary-total {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 12px;
        margin-bottom: 14px;
    }

    .summary-total span {
        color: #111;
        font-size: 12.8px;
        font-weight: 900;
    }

    .summary-total strong {
        color: #e50914;
        font-size: 22px;
        font-weight: 900;
        line-height: 1;
        text-align: right;
        white-space: nowrap;
    }

    .summary-note {
        margin: -1px 0 13px;
        padding: 10px 11px;
        border-radius: 11px;
        background: #fff8f8;
        border: 1px solid #ffd9dc;
        color: #666;
        font-size: 11.2px;
        line-height: 1.5;
        font-weight: 600;
    }

    .summary-note i {
        color: #e50914;
        margin-right: 5px;
    }

    .btn-payment {
        width: 100%;
        height: 46px;
        border: none;
        border-radius: 12px;
        background: #e50914;
        color: #fff;
        font-size: 13px;
        font-weight: 900;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 12px 22px rgba(229, 9, 20, .18);
        transition: .2s ease;
    }

    .btn-payment:hover {
        background: #c90711;
        transform: translateY(-1px);
        box-shadow: 0 14px 26px rgba(229, 9, 20, .24);
    }

    .btn-payment:disabled {
        opacity: .75;
        cursor: not-allowed;
        transform: none;
    }

    .btn-back-cart {
        margin-top: 9px;
        width: 100%;
        height: 42px;
        border-radius: 12px;
        border: 1px solid #dedede;
        background: #fff;
        color: #111 !important;
        font-size: 12.5px;
        font-weight: 900;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        transition: .2s ease;
        text-decoration: none;
    }

    .btn-back-cart:hover {
        background: #111;
        color: #fff !important;
        border-color: #111;
        text-decoration: none;
    }

    .summary-price-agreed {
        display: block;
        color: #15803d;
        font-weight: 800;
    }

    .summary-price-original {
        display: block;
        color: #64748b;
        text-decoration: line-through;
    }

    html[data-theme="dark"] .simora-marketplace .checkout-page .checkout-card,
    html[data-theme="dark"] .simora-marketplace .checkout-page .checkout-card-body {
        background: #141418 !important;
        color: #e5e7eb !important;
        border-color: #303038 !important;
    }

    html[data-theme="dark"] .simora-marketplace .checkout-page .checkout-card-head {
        background: #1c1c22 !important;
        border-color: #303038 !important;
    }

    html[data-theme="dark"] .simora-marketplace .checkout-page .checkout-card-head h3,
    html[data-theme="dark"] .simora-marketplace .checkout-page .method-box strong,
    html[data-theme="dark"] .simora-marketplace .checkout-page .payment-info strong,
    html[data-theme="dark"] .simora-marketplace .checkout-page .summary-product-info h4,
    html[data-theme="dark"] .simora-marketplace .checkout-page .payment-summary-badge strong,
    html[data-theme="dark"] .simora-marketplace .checkout-page .summary-row strong,
    html[data-theme="dark"] .simora-marketplace .checkout-page .summary-total span {
        color: #f9fafb !important;
    }

    html[data-theme="dark"] .simora-marketplace .checkout-page .checkout-card-head p,
    html[data-theme="dark"] .simora-marketplace .checkout-page .method-box span,
    html[data-theme="dark"] .simora-marketplace .checkout-page .payment-info span,
    html[data-theme="dark"] .simora-marketplace .checkout-page .summary-product-info p,
    html[data-theme="dark"] .simora-marketplace .checkout-page .payment-summary-badge span,
    html[data-theme="dark"] .simora-marketplace .checkout-page .summary-row span,
    html[data-theme="dark"] .simora-marketplace .checkout-page .form-group-custom label {
        color: #cbd5e1 !important;
    }

    html[data-theme="dark"] .simora-marketplace .checkout-page .method-box,
    html[data-theme="dark"] .simora-marketplace .checkout-page .payment-box,
    html[data-theme="dark"] .simora-marketplace .checkout-page .summary-product,
    html[data-theme="dark"] .simora-marketplace .checkout-page .summary-product-img,
    html[data-theme="dark"] .simora-marketplace .checkout-page .payment-summary-badge,
    html[data-theme="dark"] .simora-marketplace .checkout-page .info-note {
        background: #1c1c22 !important;
        border-color: #383840 !important;
        color: #e5e7eb !important;
    }

    html[data-theme="dark"] .simora-marketplace .checkout-page .method-option input:checked + .method-box,
    html[data-theme="dark"] .simora-marketplace .checkout-page .payment-option input:checked + .payment-box {
        background: #271619 !important;
        border-color: #e50914 !important;
    }

    html[data-theme="dark"] .simora-marketplace .checkout-page .info-note {
        color: #cbd5e1 !important;
    }

    html[data-theme="dark"] .simora-marketplace .checkout-page .summary-note {
        background: #271619 !important;
        border-color: #71343a !important;
        color: #fecaca !important;
    }

    html[data-theme="dark"] .simora-marketplace .checkout-page .summary-line {
        background: #383840 !important;
    }

    html[data-theme="dark"] .simora-marketplace .checkout-page .checkout-control {
        background: #101014 !important;
        border-color: #45454f !important;
        color: #f9fafb !important;
        color-scheme: dark;
    }

    html[data-theme="dark"] .simora-marketplace .checkout-page .checkout-control[readonly] {
        background: #202027 !important;
        color: #cbd5e1 !important;
    }

    html[data-theme="dark"] .simora-marketplace .checkout-page .checkout-control option {
        background: #101014 !important;
        color: #f9fafb !important;
    }

    html[data-theme="dark"] .simora-marketplace .checkout-page .summary-price-agreed {
        color: #86efac !important;
    }

    html[data-theme="dark"] .simora-marketplace .checkout-page .summary-price-original {
        color: #9ca3af !important;
    }

    html[data-theme="dark"] .simora-marketplace .checkout-page .btn-back-cart {
        background: #25252c !important;
        border-color: #45454f !important;
        color: #f9fafb !important;
    }

    @media (max-width: 991px) {
        .checkout-layout {
            grid-template-columns: 1fr;
        }

        .summary-card {
            position: static;
        }
    }

    @media (max-width: 767px) {
        .checkout-page {
            padding-bottom: 24px;
        }

        .checkout-title {
            font-size: 24px;
        }

        .method-grid,
        .payment-grid,
        .form-grid {
            grid-template-columns: 1fr;
            max-width: 100%;
        }

        .form-group-custom.full {
            max-width: 100%;
        }

        .checkout-card-body {
            padding: 14px;
        }

        .summary-product {
            grid-template-columns: 66px 1fr;
        }

        .summary-product-img {
            height: 58px;
        }

        .summary-total strong {
            font-size: 19px;
        }
    }
</style>

<div class="checkout-page">

    <div class="checkout-header">
        <div class="checkout-label">Checkout</div>
        <h2 class="checkout-title">Checkout <span>Motor</span></h2>
        <p class="checkout-subtitle">
            Lengkapi data pengambilan atau pengiriman, lalu pilih metode pembayaran yang sesuai.
        </p>
    </div>

    <form action="{{ route('order.setshipping') }}" method="POST" id="checkoutForm" novalidate>
        @csrf

        <div class="checkout-layout">

            <div class="checkout-main">

                <div class="checkout-card">
                    <div class="checkout-card-head">
                        <h3>Metode Pengiriman</h3>
                        <p>Pilih cara pengambilan atau pengiriman unit.</p>
                    </div>

                    <div class="checkout-card-body">
                        <div class="method-grid">
                            <label class="method-option">
                                <input type="radio" name="metode_pengiriman" value="pickup" checked>
                                <div class="method-box">
                                    <div class="method-icon">
                                        <i class="fa fa-home"></i>
                                    </div>
                                    <strong>Ambil di Showroom</strong>
                                    <span>Unit diambil langsung di SIMORA tanpa biaya pengiriman.</span>
                                </div>
                            </label>

                            <label class="method-option">
                                <input type="radio" name="metode_pengiriman" value="ekspedisi">
                                <div class="method-box">
                                    <div class="method-icon">
                                        <i class="fa fa-truck"></i>
                                    </div>
                                    <strong>Kirim via Ekspedisi</strong>
                                    <span>Pengiriman luar kota atau luar pulau berdasarkan zona tujuan.</span>
                                </div>
                            </label>
                        </div>

                        <div class="info-note" id="methodNote">
                            <i class="fa fa-info-circle"></i>
                            Ambil di showroom menggunakan alamat SIMORA dan tidak dikenakan biaya pengiriman.
                        </div>
                    </div>
                </div>

                <div class="checkout-card">
                    <div class="checkout-card-head">
                        <h3>Data Pengiriman</h3>
                        <p>Lengkapi data penerima dan alamat tujuan.</p>
                    </div>

                    <div class="checkout-card-body">
                        <div class="form-grid">
                            <div class="form-group-custom">
                                <label for="namaPenerima">Nama Penerima</label>
                                <input
                                    type="text"
                                    name="nama_penerima"
                                    id="namaPenerima"
                                    class="checkout-control"
                                    value="{{ Auth::user()->nama ?? '' }}"
                                    placeholder="Masukkan nama penerima"
                                >
                                <span class="field-error" id="errorNamaPenerima">Nama penerima harus diisi.</span>
                            </div>

                            <div class="form-group-custom">
                                <label for="noHp">Nomor HP</label>
                                <input
                                    type="text"
                                    name="no_hp"
                                    id="noHp"
                                    class="checkout-control"
                                    value="{{ Auth::user()->hp ?? '' }}"
                                    placeholder="Masukkan nomor HP"
                                >
                                <span class="field-error" id="errorNoHp">Nomor HP harus diisi.</span>
                            </div>

                            <div class="form-group-custom shipping-zone-box" id="zonaBox">
                                <label for="zonaPengiriman">Zona Pengiriman</label>
                                <select id="zonaPengiriman" class="checkout-control">
                                    <option value="">Pilih Zona</option>
                                    <option value="Jabodetabek" data-ongkir="300000" data-estimasi="1-2 hari">Jabodetabek - Rp 300.000</option>
                                    <option value="Pulau Jawa" data-ongkir="750000" data-estimasi="3-5 hari">Pulau Jawa - Rp 750.000</option>
                                    <option value="Sumatera" data-ongkir="1200000" data-estimasi="5-7 hari">Sumatera - Rp 1.200.000</option>
                                    <option value="Kalimantan" data-ongkir="1500000" data-estimasi="7-10 hari">Kalimantan - Rp 1.500.000</option>
                                    <option value="Sulawesi" data-ongkir="1800000" data-estimasi="7-12 hari">Sulawesi - Rp 1.800.000</option>
                                    <option value="Bali/NTB/NTT" data-ongkir="1700000" data-estimasi="5-10 hari">Bali/NTB/NTT - Rp 1.700.000</option>
                                    <option value="Maluku/Papua" data-ongkir="2500000" data-estimasi="10-14 hari">Maluku/Papua - Rp 2.500.000</option>
                                </select>
                                <span class="field-error" id="errorZona">Zona pengiriman harus dipilih.</span>
                            </div>

                            <div class="form-group-custom">
                                <label for="provinsiInput">Provinsi</label>
                                <input
                                    type="text"
                                    name="provinsi"
                                    id="provinsiInput"
                                    class="checkout-control"
                                    value="DKI Jakarta"
                                    readonly
                                >
                                <span class="field-error" id="errorProvinsi">Provinsi harus diisi.</span>
                            </div>

                            <div class="form-group-custom">
                                <label for="kotaInput">Kota/Kabupaten</label>
                                <input
                                    type="text"
                                    name="kota"
                                    id="kotaInput"
                                    class="checkout-control"
                                    value="Jakarta Selatan"
                                    readonly
                                >
                                <span class="field-error" id="errorKota">Kota/Kabupaten harus diisi.</span>
                            </div>

                            <div class="form-group-custom">
                                <label for="kodePosInput">Kode Pos</label>
                                <input
                                    type="text"
                                    name="kode_pos"
                                    id="kodePosInput"
                                    class="checkout-control"
                                    value="12620"
                                    readonly
                                >
                                <span class="field-error" id="errorKodePos">Kode pos harus diisi.</span>
                            </div>

                            <div class="form-group-custom full">
                                <label for="alamatInput">Alamat Lengkap</label>
                                <textarea
                                    name="alamat"
                                    id="alamatInput"
                                    class="checkout-control"
                                    readonly
                                >Jl. Klp. 3 No.22, RT.6/RW.7, Lenteng Agung, Kec. Jagakarsa, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12620</textarea>
                                <span class="field-error" id="errorAlamat">Alamat lengkap harus diisi.</span>
                            </div>
                        </div>

                        <input type="hidden" name="kurir" id="kurirInput" value="Ambil di Showroom">
                        <input type="hidden" name="layanan" id="layananInput" value="Pengambilan Unit">
                        <input type="hidden" name="ongkir" id="ongkirInput" value="0">
                        <input type="hidden" name="estimasi" id="estimasiInput" value="Sesuai jadwal showroom">
                    </div>
                </div>

                <div class="checkout-card">
                    <div class="checkout-card-head">
                        <h3>Metode Pembayaran</h3>
                        <p>Pilih pembayaran Midtrans melalui SIMORA atau bayar langsung saat mengambil unit di showroom. Pembayaran langsung hanya tersedia untuk pengambilan di showroom.</p>
                    </div>

                    <div class="checkout-card-body">
                        <div class="payment-grid" style="grid-template-columns:1fr;">

                            <label class="payment-option" id="tunaiOptionLabel" style="display:none;">
                                <input type="radio" name="metode_pembayaran" value="tunai" id="tunaiPayment" disabled>
                                <div class="payment-box">
                                    <div class="payment-icon">
                                        <i class="fa fa-money"></i>
                                    </div>

                                    <div class="payment-info">
                                        <strong>Bayar Langsung di Showroom</strong>
                                        <span>Showroom akan mengonfirmasi pembayaran setelah menerima uang.</span>
                                    </div>

                                    <div class="payment-check">
                                        <i class="fa fa-check"></i>
                                    </div>
                                </div>
                            </label>

                            <label class="payment-option">
                                <input type="radio" name="metode_pembayaran" value="midtrans" id="midtransPayment" checked>
                                <div class="payment-box">
                                    <div class="payment-icon">
                                        <i class="fa fa-credit-card"></i>
                                    </div>

                                    <div class="payment-info">
                                        <strong>Non Tunai</strong>
                                        <span>Bayar melalui transfer bank, QRIS, e-wallet, atau metode lain.</span>
                                    </div>

                                    <div class="payment-check">
                                        <i class="fa fa-check"></i>
                                    </div>
                                </div>
                            </label>

                        </div>

                        <div class="info-note" id="paymentNote">
                            <i class="fa fa-info-circle"></i>
                            Jika memilih pengiriman ekspedisi, pembayaran wajib menggunakan Midtrans.
                        </div>
                    </div>
                </div>

            </div>

            <div class="checkout-summary">
                <div class="checkout-card summary-card">
                    <div class="checkout-card-head">
                        <h3>Ringkasan Pesanan</h3>
                        <p>Detail motor dan total pembayaran.</p>
                    </div>

                    <div class="checkout-card-body">

                        <div class="summary-product-list">
                            @foreach($produkList as $produk)
                                @php
                                    $quantity = max(1, (int) ($checkoutCart[$produk->id_produk] ?? 1));
                                    $hasAgreedPrice = isset($negotiatedPrices[$produk->id_produk]);
                                    $unitPrice = $hasAgreedPrice ? (float) $negotiatedPrices[$produk->id_produk] : (float) $produk->harga;
                                @endphp
                                <div class="summary-product">
                                    <div class="summary-product-img">
                                        @php
                                            $fotoPath = ($produk && $produk->foto) ? public_path('storage/img-produk/thumb_md_' . $produk->foto) : null;
                                            $fotoOrigPath = ($produk && $produk->foto) ? public_path('storage/img-produk/' . $produk->foto) : null;
                                            if ($fotoPath && file_exists($fotoPath)) {
                                                $chkImgSrc = asset('storage/img-produk/thumb_md_' . $produk->foto);
                                            } elseif ($fotoOrigPath && file_exists($fotoOrigPath)) {
                                                $chkImgSrc = asset('storage/img-produk/' . $produk->foto);
                                            } else {
                                                $chkImgSrc = asset('image/no-image.png');
                                            }
                                        @endphp
                                        <img src="{{ $chkImgSrc }}" alt="{{ $produk->nama_motor }}" onerror="this.onerror=null;this.src='{{ asset('image/no-image.png') }}';">
                                    </div>

                                    <div class="summary-product-info">
                                        <h4>{{ $produk->nama_motor }}</h4>
                                        <p>
                                            {{ $produk->merk ?? '-' }} •
                                            {{ $produk->tahun ?? '-' }} •
                                            {{ $produk->tipe ?? '-' }} •
                                            {{ $produk->kapasitas_mesin ?? '-' }} CC
                                        </p>
                                        @if ($hasAgreedPrice)
                                            <small class="summary-price-agreed">Harga disepakati</small>
                                        @endif
                                        <strong>{{ $quantity }} unit × Rp {{ number_format($unitPrice, 0, ',', '.') }}</strong>
                                        @if ($hasAgreedPrice)
                                            <small class="summary-price-original">Harga iklan Rp {{ number_format($produk->harga, 0, ',', '.') }}</small>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="summary-line"></div>

                        <div class="summary-row">
                            <span>Total Unit</span>
                            <strong>{{ collect($checkoutCart)->sum() }} Motor</strong>
                        </div>

                        <div class="summary-row">
                            <span>Subtotal Motor</span>
                            <strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
                        </div>

                        <div class="summary-row">
                            <span>Biaya Pengiriman</span>
                            <strong id="ongkirText">Rp 0</strong>
                        </div>

                        <div class="payment-summary-badge">
                            <div>
                                <span>Metode Pembayaran</span>
                                <strong id="paymentSummaryText">Pembayaran Non-Tunai SIMORA</strong>
                            </div>
                            <i class="fa fa-credit-card" id="paymentSummaryIcon"></i>
                        </div>

                        <div class="summary-line"></div>

                        <div class="summary-total">
                            <span>Total Bayar</span>
                            <strong id="grandTotalText">Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
                        </div>

                        <div class="summary-note" id="summaryNote">
                            <i class="fa fa-shield"></i>
                            Setelah klik tombol bayar, jendela pembayaran non-tunai akan muncul di halaman ini.
                        </div>

                        <button type="submit" class="btn-payment" id="paymentButton">
                            Bayar Sekarang <i class="fa fa-arrow-right"></i>
                        </button>

                        <a href="{{ route('order.cart') }}" class="btn-back-cart">
                            <i class="fa fa-arrow-left"></i> Kembali ke Keranjang
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </form>

</div>

<input type="hidden" id="checkoutSubtotalValue" value="{{ (int) $subtotal }}">

@push('scripts')

<script
    src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
    data-client-key="{{ config('midtrans.client_key') }}">
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const subtotalInput = document.getElementById('checkoutSubtotalValue');
        const subtotal = parseInt(subtotalInput ? subtotalInput.value : 0);

        const methodInputs = document.querySelectorAll('input[name="metode_pengiriman"]');
        const zonaBox = document.getElementById('zonaBox');
        const zonaSelect = document.getElementById('zonaPengiriman');

        const namaPenerima = document.getElementById('namaPenerima');
        const noHp = document.getElementById('noHp');
        const provinsiInput = document.getElementById('provinsiInput');
        const kotaInput = document.getElementById('kotaInput');
        const kodePosInput = document.getElementById('kodePosInput');
        const alamatInput = document.getElementById('alamatInput');

        const kurirInput = document.getElementById('kurirInput');
        const layananInput = document.getElementById('layananInput');
        const ongkirInput = document.getElementById('ongkirInput');
        const estimasiInput = document.getElementById('estimasiInput');

        const ongkirText = document.getElementById('ongkirText');
        const grandTotalText = document.getElementById('grandTotalText');
        const methodNote = document.getElementById('methodNote');
        const checkoutForm = document.getElementById('checkoutForm');

        const tunaiPayment = document.getElementById('tunaiPayment');
        const midtransPayment = document.getElementById('midtransPayment');
        const tunaiOptionLabel = document.getElementById('tunaiOptionLabel');
        const paymentButton = document.getElementById('paymentButton');
        const paymentNote = document.getElementById('paymentNote');
        const summaryNote = document.getElementById('summaryNote');
        const paymentSummaryText = document.getElementById('paymentSummaryText');
        const paymentSummaryIcon = document.getElementById('paymentSummaryIcon');

        const showroomAddress = 'Jl. Klp. 3 No.22, RT.6/RW.7, Lenteng Agung, Kec. Jagakarsa, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12620';

        function formatRupiah(number) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(number);
        }

        function showError(inputEl, errorId) {
            inputEl.classList.add('is-invalid');
            document.getElementById(errorId).classList.add('show');
        }

        function clearError(inputEl, errorId) {
            inputEl.classList.remove('is-invalid');
            document.getElementById(errorId).classList.remove('show');
        }

        function clearAllErrors() {
            const fields = [
                { el: namaPenerima, id: 'errorNamaPenerima' },
                { el: noHp, id: 'errorNoHp' },
                { el: zonaSelect, id: 'errorZona' },
                { el: provinsiInput, id: 'errorProvinsi' },
                { el: kotaInput, id: 'errorKota' },
                { el: kodePosInput, id: 'errorKodePos' },
                { el: alamatInput, id: 'errorAlamat' },
            ];
            fields.forEach(function (f) { clearError(f.el, f.id); });
        }

        function validateForm() {
            clearAllErrors();

            const selectedMethod = document.querySelector('input[name="metode_pengiriman"]:checked').value;
            let valid = true;

            if (!namaPenerima.value.trim()) {
                showError(namaPenerima, 'errorNamaPenerima');
                valid = false;
            }

            if (!noHp.value.trim()) {
                showError(noHp, 'errorNoHp');
                valid = false;
            }

            if (selectedMethod === 'ekspedisi') {
                if (!zonaSelect.value) {
                    showError(zonaSelect, 'errorZona');
                    valid = false;
                }

                if (!provinsiInput.value.trim()) {
                    showError(provinsiInput, 'errorProvinsi');
                    valid = false;
                }

                if (!kotaInput.value.trim()) {
                    showError(kotaInput, 'errorKota');
                    valid = false;
                }

                if (!kodePosInput.value.trim()) {
                    showError(kodePosInput, 'errorKodePos');
                    valid = false;
                }

                if (!alamatInput.value.trim()) {
                    showError(alamatInput, 'errorAlamat');
                    valid = false;
                }
            }

            return valid;
        }

        // Clear error saat user mulai mengetik
        namaPenerima.addEventListener('input', function () { clearError(namaPenerima, 'errorNamaPenerima'); });
        noHp.addEventListener('input', function () { clearError(noHp, 'errorNoHp'); });
        zonaSelect.addEventListener('change', function () { clearError(zonaSelect, 'errorZona'); });
        provinsiInput.addEventListener('input', function () { clearError(provinsiInput, 'errorProvinsi'); });
        kotaInput.addEventListener('input', function () { clearError(kotaInput, 'errorKota'); });
        kodePosInput.addEventListener('input', function () { clearError(kodePosInput, 'errorKodePos'); });
        alamatInput.addEventListener('input', function () { clearError(alamatInput, 'errorAlamat'); });

        function updateSummary(ongkir) {
            ongkirText.textContent = formatRupiah(ongkir);
            grandTotalText.textContent = formatRupiah(subtotal + ongkir);
            ongkirInput.value = ongkir;
        }

        function updatePaymentButton() {
            if (tunaiPayment.checked) {
                paymentButton.innerHTML = 'Buat Pesanan Tunai <i class="fa fa-arrow-right"></i>';
                paymentSummaryText.textContent = 'Tunai di Showroom';
                paymentSummaryIcon.className = 'fa fa-money';
                summaryNote.innerHTML = '<i class="fa fa-info-circle"></i> Pesanan menunggu konfirmasi showroom setelah Anda membayar. Pembayaran langsung tidak ditahan di escrow SIMORA.';
                paymentNote.innerHTML = '<i class="fa fa-exclamation-circle"></i> Bayar langsung kepada showroom saat mengambil unit. SIMORA tidak menahan atau memproses pengembalian dana untuk pembayaran ini.';
            } else {
                paymentButton.innerHTML = 'Bayar Sekarang <i class="fa fa-arrow-right"></i>';
                paymentSummaryText.textContent = 'Pembayaran Non-Tunai SIMORA';
                paymentSummaryIcon.className = 'fa fa-credit-card';
                summaryNote.innerHTML = '<i class="fa fa-shield"></i> Setelah klik tombol bayar, jendela pembayaran non-tunai akan muncul di halaman ini.';
                paymentNote.innerHTML = '<i class="fa fa-shield"></i> Pembayaran Midtrans diverifikasi otomatis dan dana ditahan di escrow hingga Anda mengonfirmasi unit diterima.';
            }
        }

        function enableTunaiPayment() {
            tunaiPayment.disabled = false;
            tunaiOptionLabel.style.display = '';
            tunaiOptionLabel.classList.remove('disabled');
            updatePaymentButton();
        }

        function disableTunaiPayment() {
            tunaiPayment.checked = false;
            tunaiPayment.disabled = true;
            tunaiOptionLabel.style.display = 'none';
            midtransPayment.checked = true;
            tunaiOptionLabel.classList.add('disabled');
            updatePaymentButton();
        }

        function setPickupMode() {
            zonaBox.classList.remove('active');
            zonaSelect.value = '';

            provinsiInput.value = 'DKI Jakarta';
            kotaInput.value = 'Jakarta Selatan';
            kodePosInput.value = '12620';
            alamatInput.value = showroomAddress;

            provinsiInput.readOnly = true;
            kotaInput.readOnly = true;
            kodePosInput.readOnly = true;
            alamatInput.readOnly = true;

            kurirInput.value = 'Ambil di Showroom';
            layananInput.value = 'Pengambilan Unit';
            estimasiInput.value = 'Sesuai jadwal showroom';

            updateSummary(0);
            clearAllErrors();

            methodNote.innerHTML = '<i class="fa fa-info-circle"></i> Ambil di showroom menggunakan alamat SIMORA dan tidak dikenakan biaya pengiriman.';

            enableTunaiPayment();
        }

        function setEkspedisiMode() {
            zonaBox.classList.add('active');

            provinsiInput.value = '';
            kotaInput.value = '';
            kodePosInput.value = '';
            alamatInput.value = '';

            provinsiInput.readOnly = false;
            kotaInput.readOnly = false;
            kodePosInput.readOnly = false;
            alamatInput.readOnly = false;

            kurirInput.value = 'Ekspedisi Motor';
            layananInput.value = '';
            estimasiInput.value = '';

            updateSummary(0);
            clearAllErrors();

            methodNote.innerHTML = '<i class="fa fa-info-circle"></i> Pilih zona pengiriman agar biaya ekspedisi otomatis masuk ke total pembayaran.';

            disableTunaiPayment();
        }

        methodInputs.forEach(function (input) {
            input.addEventListener('change', function () {
                if (this.value === 'pickup') {
                    setPickupMode();
                } else {
                    setEkspedisiMode();
                }
            });
        });

        tunaiPayment.addEventListener('change', updatePaymentButton);
        midtransPayment.addEventListener('change', updatePaymentButton);

        zonaSelect.addEventListener('change', function () {
            const selected = this.options[this.selectedIndex];
            const zona = selected.value;
            const ongkir = parseInt(selected.dataset.ongkir || 0);
            const estimasi = selected.dataset.estimasi || '';

            layananInput.value = zona ? 'Zona ' + zona : '';
            estimasiInput.value = estimasi;

            updateSummary(ongkir);
        });

        checkoutForm.addEventListener('submit', async function (event) {
            event.preventDefault();

            if (!validateForm()) {
                return;
            }

            paymentButton.disabled = true;
            paymentButton.innerHTML = 'Memproses...';

            try {
                const formData = new FormData(checkoutForm);

                const response = await fetch(checkoutForm.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const result = await response.json();

                if (!response.ok) {
                    throw result;
                }

                if (result.payment_type === 'tunai') {
                    window.location.href = result.redirect_url;
                    return;
                }

                if (result.payment_type === 'midtrans') {
                    if (typeof snap === 'undefined') {
                        alert('Midtrans Snap belum berhasil dimuat. Periksa client key atau koneksi internet.');
                        paymentButton.disabled = false;
                        updatePaymentButton();
                        return;
                    }

                    function detectPaymentMethod(midtransResult) {
                        if (!midtransResult) return 'midtrans';
                        if (midtransResult.va_numbers && midtransResult.va_numbers.length > 0) {
                            const bank = midtransResult.va_numbers[0].bank;
                            if (bank) return bank.toLowerCase();
                        }
                        if (midtransResult.permata_va_number) return 'permata';
                        if (midtransResult.payment_type === 'qris') return 'qris';
                        if (midtransResult.payment_type === 'gopay') return 'gopay';
                        if (midtransResult.payment_type === 'shopeepay') return 'shopeepay';
                        if (midtransResult.payment_type === 'bank_transfer') return 'bank_transfer';
                        if (midtransResult.payment_type) return midtransResult.payment_type;
                        return 'midtrans';
                    }

                    async function updatePaymentMethod(url, midtransResult) {
                        if (!url) return;
                        const metode = detectPaymentMethod(midtransResult);
                        await fetch(url, {
                            method: 'POST',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({ metode: metode })
                        });
                    }

                    snap.pay(result.snap_token, {
                        onSuccess: async function (midtransResult) {
                            await updatePaymentMethod(result.update_payment_method_url, midtransResult);
                            try {
                                await fetch(result.sync_payment_status_url, {
                                    method: 'POST',
                                    headers: {
                                        'X-Requested-With': 'XMLHttpRequest',
                                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                                        'Accept': 'application/json'
                                    }
                                });
                            } catch (error) {
                                console.warn('Status pembayaran akan diperbarui saat notifikasi Midtrans diterima.', error);
                            }
                            window.location.href = result.finish_url;
                        },
                        onPending: async function (midtransResult) {
                            await updatePaymentMethod(result.update_payment_method_url, midtransResult);
                            window.location.href = result.history_url;
                        },
                        onError: async function (midtransResult) {
                            await updatePaymentMethod(result.update_payment_method_url, midtransResult);
                            window.location.href = result.history_url;
                        },
                        onClose: function () {
                            paymentButton.disabled = false;
                            updatePaymentButton();
                        }
                    });

                    return;
                }

                alert('Metode pembayaran tidak dikenali.');
                paymentButton.disabled = false;
                updatePaymentButton();

            } catch (error) {
                console.log(error);

                if (error.errors) {
                    const firstError = Object.values(error.errors)[0];
                    alert(firstError[0]);
                } else if (error.message) {
                    alert(error.message);
                } else {
                    alert('Terjadi kesalahan saat memproses pembayaran.');
                }

                paymentButton.disabled = false;
                updatePaymentButton();
            }
        });

        setPickupMode();
        updatePaymentButton();
    });
</script>

@endpush

@endsection