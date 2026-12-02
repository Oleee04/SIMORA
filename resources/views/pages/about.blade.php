@extends('layouts.app')

@section('content')
@php
    $aboutImage = file_exists(public_path('frontend/banner/banner.jpg'))
        ? asset('frontend/banner/banner.jpg')
        : asset('image/hero-simora-dark.jpg');
@endphp

<style>
    html body .about-page,
    html[data-theme="light"] body .about-page,
    html:not([data-theme="light"]) body .about-page {
        background: #0a0a0c !important;
        border: 0 !important;
        box-shadow: none !important;
        color: #f8fafc;
    }

    .about-page {
        padding: 18px 0 54px;
    }

    .about-wrapper {
        max-width: 1120px;
        margin: 0 auto;
    }

    .about-hero {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 460px;
        gap: 44px;
        align-items: center;
        margin-bottom: 48px;
    }

    .about-badge {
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
        font-weight: 800;
    }

    .about-title {
        margin: 0;
        color: #f8fafc;
        font-size: 40px;
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -1px;
    }

    .about-title span {
        color: #d71920;
    }

    .about-tagline {
        margin: 14px 0 0;
        color: #f1f5f9;
        font-size: 17px;
        font-weight: 700;
        line-height: 1.45;
    }

    .about-desc {
        max-width: 650px;
        margin: 13px 0 0;
        color: #cbd5e1;
        font-size: 14.5px;
        font-weight: 500;
        line-height: 1.85;
    }

    .about-mini-info {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 24px;
    }

    .about-mini-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 12px;
        border-radius: 999px;
        background: #ffffff;
        border: 1px solid #eeeeee;
        color: #333333;
        font-size: 13px;
        font-weight: 700;
    }

    .about-mini-chip i {
        color: #d71920;
        font-size: 13px;
    }

    .about-image-card {
        border-radius: 24px;
        overflow: hidden;
        background: #f7f7f7;
        border: 1px solid #eeeeee;
        height: 320px;
        box-shadow: 0 18px 34px rgba(17, 24, 39, 0.08);
    }

    html[data-theme="light"] .about-page .about-title,
    html[data-theme="light"] .about-page .section-title,
    html:not([data-theme="light"]) .about-page .about-title,
    html:not([data-theme="light"]) .about-page .section-title {
        color: #f8fafc !important;
    }

    html[data-theme="light"] .about-page .about-tagline,
    html:not([data-theme="light"]) .about-page .about-tagline {
        color: #f1f5f9 !important;
    }

    html[data-theme="light"] .about-page .about-desc,
    html:not([data-theme="light"]) .about-page .about-desc {
        color: #cbd5e1 !important;
    }

    html[data-theme="light"] .about-page .about-badge,
    html[data-theme="light"] .about-page .about-mini-chip,
    html:not([data-theme="light"]) .about-page .about-badge,
    html:not([data-theme="light"]) .about-page .about-mini-chip {
        background: #ffffff;
        border-color: #e5e7eb;
        color: #111827 !important;
    }

    .about-image-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .section-head {
        position: relative;
        margin-bottom: 30px;
        padding-bottom: 0;
    }

    .section-label {
        margin-bottom: 10px;
        color: #d71920;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .section-title {
        position: relative;
        display: inline-block;
        margin: 0;
        padding-bottom: 14px;
        color: #f8fafc;
        font-size: 25px;
        font-weight: 800;
        line-height: 1.3;
        letter-spacing: -0.5px;
    }

    .section-title span {
        color: #d71920;
    }

    .about-page .section-title::before,
    .about-page .section-title::after {
        display: none !important;
        content: none !important;
    }

    .section-head::after {
        content: "";
        display: block;
        width: 90px;
        height: 3px;
        margin-top: 4px;
        border-radius: 999px;
        background: #d71920;
    }

    .value-section {
        margin-bottom: 50px;
    }

    .value-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(235px, 1fr));
        gap: 18px;
        margin-top: 4px;
    }

    .value-card {
        padding: 22px 20px;
        border: 1px solid #eeeeee;
        border-radius: 22px;
        background: #ffffff;
        min-height: 165px;
        transition: 0.22s ease;
    }

    .value-card:hover {
        transform: translateY(-2px);
        border-color: #ffd6d6;
        box-shadow: 0 14px 30px rgba(17, 24, 39, 0.055);
    }

    .value-icon {
        width: 50px;
        height: 50px;
        margin-bottom: 16px;
        border-radius: 16px;
        background: #fff1f1;
        color: #d71920;
        border: 1px solid #ffd6d6;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .value-card h3 {
        margin: 0 0 8px;
        color: #111111;
        font-size: 15.5px;
        font-weight: 800;
        line-height: 1.35;
    }

    .value-card p {
        margin: 0;
        color: #707070;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.7;
    }

    .vision-section {
        margin-top: 0;
    }

    .vision-mission {
        display: grid;
        grid-template-columns: 0.95fr 1.15fr;
        gap: 20px;
        margin-top: 4px;
    }

    .vision-box,
    .mission-box {
        border: 1px solid #eeeeee;
        border-radius: 22px;
        background: #ffffff;
        padding: 24px;
    }

    .vision-box {
        background: linear-gradient(135deg, #ffffff 0%, #fff8f8 100%);
    }

    .vm-head {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 15px;
    }

    .vm-icon {
        width: 46px;
        height: 46px;
        flex: 0 0 46px;
        border-radius: 15px;
        background: #fff1f1;
        color: #d71920;
        border: 1px solid #ffd6d6;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .vm-title {
        margin: 0;
        color: #111111;
        font-size: 18px;
        font-weight: 800;
        letter-spacing: -0.2px;
    }

    .vision-box p {
        margin: 0;
        color: #666666;
        font-size: 14px;
        font-weight: 500;
        line-height: 1.85;
    }

    .mission-list {
        margin: 0;
        padding: 0;
        list-style: none;
        display: grid;
        gap: 12px;
    }

    .mission-list li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        color: #555555;
        font-size: 14px;
        font-weight: 500;
        line-height: 1.7;
    }

    .mission-list i {
        margin-top: 5px;
        color: #d71920;
        font-size: 13px;
        flex: 0 0 auto;
    }

    .about-page .value-card,
    .about-page .vision-box,
    .about-page .mission-box,
    .about-page .about-image-card {
        background: #ffffff !important;
        border-color: #e5e7eb !important;
    }

    .about-page .value-card h3,
    .about-page .vm-title {
        color: #111827 !important;
    }

    .about-page .value-card p,
    .about-page .vision-box p,
    .about-page .mission-list li {
        color: #475569 !important;
    }

    @media (max-width: 991px) {
        .about-hero {
            grid-template-columns: 1fr;
            gap: 28px;
            margin-bottom: 42px;
        }

        .about-image-card {
            max-width: 680px;
            height: 300px;
        }

        .vision-mission {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 576px) {
        .about-page {
            padding: 8px 0 34px;
        }

        .about-hero {
            margin-bottom: 36px;
        }

        .about-title {
            font-size: 30px;
        }

        .about-tagline {
            font-size: 15px;
        }

        .about-desc {
            font-size: 13.5px;
        }

        .about-mini-info {
            align-items: stretch;
        }

        .about-mini-chip {
            width: 100%;
            justify-content: center;
        }

        .about-image-card {
            height: 230px;
            border-radius: 20px;
        }

        .section-head {
            margin-bottom: 24px;
        }

        .section-label {
            margin-bottom: 8px;
        }

        .section-title {
            font-size: 22px;
            padding-bottom: 12px;
        }

        .section-head::after {
            width: 76px;
            height: 3px;
            margin-top: 3px;
        }

        .value-section {
            margin-bottom: 36px;
        }

        .value-grid {
            grid-template-columns: 1fr;
            gap: 14px;
            margin-top: 2px;
        }

        .value-card {
            min-height: auto;
            padding: 20px 18px;
        }

        .vision-mission {
            gap: 14px;
            margin-top: 2px;
        }

        .vision-box,
        .mission-box {
            padding: 20px 18px;
            border-radius: 20px;
        }

        .vm-title {
            font-size: 17px;
        }

        .vision-box p,
        .mission-list li {
            font-size: 13.5px;
        }
    }
</style>

<div class="about-page">
    <div class="container">
        <div class="about-wrapper">

            <section class="about-hero">
                <div>
                    <div class="about-badge">
                        <i class="fa fa-circle-info"></i>
                        Tentang Kami
                    </div>

                    <h1 class="about-title">
                        SIMO<span>RA</span>
                    </h1>

                    <p class="about-tagline">
                        Lebih dari Sekadar Showroom Motor Bekas
                    </p>

                    <p class="about-desc">
                        SIMORA merupakan showroom motor bekas yang menyediakan berbagai pilihan kendaraan
                        dengan informasi yang jelas dan mudah diakses. Melalui website ini, pelanggan dapat melihat
                        stok motor, spesifikasi, kondisi, dan harga secara lebih praktis sebelum melakukan pembelian.
                    </p>

                    <div class="about-mini-info">
                        <div class="about-mini-chip">
                            <i class="fa fa-check-circle"></i>
                            Informasi Jelas
                        </div>

                        <div class="about-mini-chip">
                            <i class="fa fa-motorcycle"></i>
                            Stok Online
                        </div>

                        <div class="about-mini-chip">
                            <i class="fa fa-handshake-o"></i>
                            Pelayanan Terpercaya
                        </div>
                    </div>
                </div>

                <div class="about-image-card">
                    <img
                        src="{{ $aboutImage }}"
                        alt="Showroom SIMORA"
                        loading="eager"
                        decoding="async"
                        onerror="this.onerror=null;this.src='{{ asset('image/img-default.jpg') }}';">
                </div>
            </section>

            <section class="value-section">
                <div class="section-head">
                    <div class="section-label">Nilai Kami</div>
                    <h2 class="section-title">
                        Hal yang Kami <span>Utamakan</span>
                    </h2>
                </div>

                <div class="value-grid">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fa fa-shield"></i>
                        </div>

                        <h3>Kualitas Terjamin</h3>
                        <p>Informasi kondisi motor disajikan dengan jelas agar pelanggan lebih mudah memilih.</p>
                    </div>

                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fa fa-tags"></i>
                        </div>

                        <h3>Harga Transparan</h3>
                        <p>Harga ditampilkan secara jelas sesuai data motor yang tersedia.</p>
                    </div>

                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fa fa-lock"></i>
                        </div>

                        <h3>Transaksi Aman</h3>
                        <p>Proses pembelian dibuat lebih teratur mulai dari pemesanan hingga pembayaran.</p>
                    </div>

                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fa fa-handshake-o"></i>
                        </div>

                        <h3>Pelayanan Terpercaya</h3>
                        <p>Pelanggan dapat memperoleh informasi awal secara lebih cepat dan mandiri.</p>
                    </div>
                </div>
            </section>

            <section class="vision-section">
                <div class="section-head">
                    <div class="section-label">Arah Usaha</div>
                    <h2 class="section-title">
                        Visi <span>&</span> Misi
                    </h2>
                </div>

                <div class="vision-mission">
                    <div class="vision-box">
                        <div class="vm-head">
                            <div class="vm-icon">
                                <i class="fa fa-eye"></i>
                            </div>

                            <h2 class="vm-title">Visi Kami</h2>
                        </div>

                        <p>
                            Menjadi showroom motor bekas terpercaya yang memberikan informasi kendaraan secara jelas,
                            mudah diakses, dan membantu pelanggan dalam memilih motor sesuai kebutuhan.
                        </p>
                    </div>

                    <div class="mission-box">
                        <div class="vm-head">
                            <div class="vm-icon">
                                <i class="fa fa-bullseye"></i>
                            </div>

                            <h2 class="vm-title">Misi Kami</h2>
                        </div>

                        <ul class="mission-list">
                            <li>
                                <i class="fa fa-check-circle"></i>
                                <span>Menyediakan informasi motor bekas yang jelas, lengkap, dan mudah dipahami.</span>
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                <span>Memudahkan pelanggan dalam melihat stok motor yang tersedia secara online.</span>
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                <span>Mendukung proses pelayanan yang lebih cepat, rapi, dan efisien.</span>
                            </li>

                            <li>
                                <i class="fa fa-check-circle"></i>
                                <span>Membangun kepercayaan pelanggan melalui informasi yang transparan dan layanan yang baik.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

        </div>
    </div>
</div>

@endsection