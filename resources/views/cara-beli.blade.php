@extends('v_layouts.app')

@section('content')

<style>
    .cara-beli-page {
        padding: 10px 0 42px;
        background: #ffffff;
    }

    .cara-beli-wrapper {
        max-width: 980px;
        margin: 0 auto;
    }

    .cara-beli-header {
        max-width: 760px;
        margin: 0 auto 30px;
        text-align: center;
    }

    .cara-beli-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 13px;
        margin-bottom: 16px;
        border-radius: 999px;
        background: #fff1f1;
        border: 1px solid #ffd6d6;
        color: #d71920;
        font-size: 12.5px;
        font-weight: 700;
    }

    .cara-beli-title {
        margin: 0;
        color: #111111;
        font-size: 38px;
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -1px;
    }

    .cara-beli-title span {
        color: #d71920;
    }

    .cara-beli-subtitle {
        margin: 12px auto 0;
        max-width: 690px;
        color: #747474;
        font-size: 15px;
        font-weight: 500;
        line-height: 1.75;
    }

    .timeline-section {
        position: relative;
        margin-top: 10px;
    }

    .timeline-section::before {
        content: "";
        position: absolute;
        top: 26px;
        bottom: 26px;
        left: 30px;
        width: 2px;
        background: linear-gradient(
            180deg,
            rgba(215, 25, 32, 0.16),
            rgba(215, 25, 32, 0.05)
        );
        border-radius: 999px;
    }

    .timeline-item {
        position: relative;
        display: grid;
        grid-template-columns: 62px minmax(0, 1fr);
        gap: 18px;
        margin-bottom: 15px;
    }

    .timeline-item:last-child {
        margin-bottom: 0;
    }

    .timeline-marker {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: center;
        padding-top: 18px;
    }

    .timeline-number {
        width: 42px;
        height: 42px;
        border-radius: 15px;
        background: #d71920;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 800;
        box-shadow: 0 10px 22px rgba(215, 25, 32, 0.18);
    }

    .timeline-card {
        border: 1px solid #eeeeee;
        background: #ffffff;
        border-radius: 20px;
        padding: 18px 20px;
        display: grid;
        grid-template-columns: 54px minmax(0, 1fr);
        gap: 16px;
        align-items: flex-start;
        transition: 0.22s ease;
    }

    .timeline-card:hover {
        border-color: #ffd6d6;
        box-shadow: 0 14px 30px rgba(17, 24, 39, 0.055);
        transform: translateY(-1px);
    }

    .timeline-icon {
        width: 54px;
        height: 54px;
        border-radius: 16px;
        background: #fff1f1;
        color: #d71920;
        border: 1px solid #ffd6d6;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        flex-shrink: 0;
    }

    .timeline-content {
        min-width: 0;
    }

    .timeline-title {
        margin: 0 0 7px;
        color: #111111;
        font-size: 18px;
        font-weight: 800;
        line-height: 1.35;
        letter-spacing: -0.2px;
    }

    .timeline-desc {
        margin: 0;
        color: #666666;
        font-size: 14px;
        font-weight: 500;
        line-height: 1.75;
    }

    .timeline-desc ul {
        margin: 9px 0 0 18px;
        padding: 0;
    }

    .timeline-desc li {
        margin-bottom: 5px;
    }

    .timeline-desc li:last-child {
        margin-bottom: 0;
    }

    .timeline-desc li::marker {
        color: #d71920;
    }

    .timeline-desc strong {
        color: #222222;
        font-weight: 800;
    }

    .help-box {
        margin-top: 26px;
        padding: 18px 20px;
        border: 1px solid #eeeeee;
        border-radius: 20px;
        background: linear-gradient(135deg, #ffffff 0%, #fff8f8 100%);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        flex-wrap: wrap;
    }

    .help-left {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }

    .help-avatar {
        width: 54px;
        height: 54px;
        border-radius: 16px;
        background: #fff1f1;
        border: 1px solid #ffd6d6;
        color: #d71920;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
        flex-shrink: 0;
    }

    .help-text h3 {
        margin: 0 0 4px;
        color: #111111;
        font-size: 18px;
        font-weight: 800;
        letter-spacing: -0.15px;
    }

    .help-text p {
        margin: 0;
        color: #666666;
        font-size: 14px;
        font-weight: 500;
        line-height: 1.6;
    }

    .btn-chat-admin {
        min-width: 150px;
        min-height: 44px;
        padding: 0 18px;
        border-radius: 13px;
        border: 1px solid #d71920;
        background: #d71920;
        color: #ffffff !important;
        font-size: 14px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none !important;
        box-shadow: none;
        transition: 0.22s ease;
        white-space: nowrap;
    }

    .btn-chat-admin:hover {
        background: #b9151b;
        border-color: #b9151b;
        color: #ffffff !important;
        transform: translateY(-1px);
    }

    @media (max-width: 768px) {
        .cara-beli-title {
            font-size: 31px;
        }

        .cara-beli-subtitle {
            font-size: 14px;
        }

        .timeline-section::before {
            left: 27px;
        }

        .timeline-item {
            grid-template-columns: 56px minmax(0, 1fr);
            gap: 14px;
        }

        .timeline-marker {
            padding-top: 18px;
        }

        .timeline-number {
            width: 38px;
            height: 38px;
            border-radius: 13px;
            font-size: 12px;
        }

        .timeline-card {
            grid-template-columns: 48px minmax(0, 1fr);
            gap: 14px;
            padding: 16px;
            border-radius: 18px;
        }

        .timeline-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            font-size: 19px;
        }

        .timeline-title {
            font-size: 17px;
        }

        .timeline-desc {
            font-size: 13.5px;
        }
    }

    @media (max-width: 576px) {
        .cara-beli-page {
            padding: 4px 0 30px;
        }

        .cara-beli-header {
            margin-bottom: 24px;
        }

        .cara-beli-title {
            font-size: 27px;
        }

        .timeline-section::before {
            display: none;
        }

        .timeline-item {
            display: block;
            margin-bottom: 14px;
        }

        .timeline-marker {
            justify-content: flex-start;
            padding-top: 0;
            margin-bottom: 10px;
        }

        .timeline-card {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .timeline-icon {
            width: 46px;
            height: 46px;
        }

        .help-box {
            padding: 16px;
            align-items: flex-start;
        }

        .help-left {
            align-items: flex-start;
        }

        .help-avatar {
            width: 50px;
            height: 50px;
            border-radius: 15px;
            font-size: 21px;
        }

        .help-text h3 {
            font-size: 17px;
        }

        .help-text p {
            font-size: 13px;
        }

        .btn-chat-admin {
            width: 100%;
        }
    }
</style>

<div class="cara-beli-page">
    <div class="container">
        <div class="cara-beli-wrapper">

            <div class="cara-beli-header">
                <div class="cara-beli-badge">
                    <i class="fa fa-circle-info"></i>
                    Panduan Pembelian
                </div>

                <h1 class="cara-beli-title">
                    Cara Beli Motor di <span>SIMORA</span>
                </h1>

                <p class="cara-beli-subtitle">
                    Ikuti langkah mudah berikut untuk melakukan pemesanan motor bekas secara online, mulai dari memilih unit sampai pesanan diproses admin.
                </p>
            </div>

            <div class="timeline-section">

                <div class="timeline-item">
                    <div class="timeline-marker">
                        <div class="timeline-number">01</div>
                    </div>

                    <div class="timeline-card">
                        <div class="timeline-icon">
                            <i class="fa fa-motorcycle"></i>
                        </div>

                        <div class="timeline-content">
                            <h3 class="timeline-title">Pilih Motor</h3>

                            <div class="timeline-desc">
                                Pilih motor dari katalog dan lihat detail spesifikasi, kondisi, tahun, harga, serta informasi penting lainnya sebelum melakukan pemesanan.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-marker">
                        <div class="timeline-number">02</div>
                    </div>

                    <div class="timeline-card">
                        <div class="timeline-icon">
                            <i class="fa fa-shopping-cart"></i>
                        </div>

                        <div class="timeline-content">
                            <h3 class="timeline-title">Masukkan ke Keranjang</h3>

                            <div class="timeline-desc">
                                Tambahkan motor yang dipilih ke keranjang belanja sebelum melanjutkan ke proses checkout.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-marker">
                        <div class="timeline-number">03</div>
                    </div>

                    <div class="timeline-card">
                        <div class="timeline-icon">
                            <i class="fa fa-clipboard"></i>
                        </div>

                        <div class="timeline-content">
                            <h3 class="timeline-title">Checkout Pesanan</h3>

                            <div class="timeline-desc">
                                Pilih cara penerimaan motor: <strong>ambil di showroom</strong> atau <strong>kirim via ekspedisi</strong>.
                                <ul>
                                    <li><strong>Ambil di showroom:</strong> checkout tetap dilakukan melalui website, lalu motor diambil langsung di showroom.</li>
                                    <li><strong>Kirim via ekspedisi:</strong> isi alamat pengiriman untuk proses pengantaran motor.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-marker">
                        <div class="timeline-number">04</div>
                    </div>

                    <div class="timeline-card">
                        <div class="timeline-icon">
                            <i class="fa fa-credit-card"></i>
                        </div>

                        <div class="timeline-content">
                            <h3 class="timeline-title">Pilih Metode Pembayaran</h3>

                            <div class="timeline-desc">
                                Metode pembayaran menyesuaikan cara penerimaan motor.
                                <ul>
                                    <li><strong>Ambil di showroom:</strong> tersedia pembayaran <strong>tunai</strong> atau <strong>non-tunai</strong>.</li>
                                    <li><strong>Kirim via ekspedisi:</strong> hanya tersedia pembayaran <strong>non-tunai</strong>.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-marker">
                        <div class="timeline-number">05</div>
                    </div>

                    <div class="timeline-card">
                        <div class="timeline-icon">
                            <i class="fa fa-cube"></i>
                        </div>

                        <div class="timeline-content">
                            <h3 class="timeline-title">Pesanan Diproses</h3>

                            <div class="timeline-desc">
                                Admin memproses pesanan hingga motor siap diambil di showroom atau dikirim ke alamat pelanggan sesuai pilihan pengiriman.
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="help-box">
                <div class="help-left">
                    <div class="help-avatar">
                        <i class="fa fa-headphones"></i>
                    </div>

                    <div class="help-text">
                        <h3>Masih bingung?</h3>
                        <p>Hubungi admin untuk bantuan pembelian motor yang lebih cepat dan mudah.</p>
                    </div>
                </div>

                <a href="https://wa.me/6289514471233?text=Halo%20Admin%20SIMORA,%20saya%20ingin%20bertanya%20tentang%20cara%20pembelian%20motor."
                   class="btn-chat-admin"
                   target="_blank">
                    <i class="fa fa-whatsapp"></i>
                    Chat Admin
                </a>
            </div>

        </div>
    </div>
</div>

@endsection