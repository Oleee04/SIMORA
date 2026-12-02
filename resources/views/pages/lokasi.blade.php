@extends('layouts.app')

@section('content')

<style>
    .contact-page {
        max-width: 1120px;
        margin: 0 auto;
        padding: 16px 0 34px;
    }

    .contact-header {
        max-width: 760px;
        margin-bottom: 24px;
    }

    .contact-title {
        position: relative;
        margin: 0 0 12px;
        color: #f8fafc !important;
        font-size: clamp(30px, 4vw, 42px);
        font-weight: 900;
        line-height: 1.2;
        letter-spacing: -1px;
    }

    .contact-title::before {
        content: '';
        display: block;
        width: 42px;
        height: 4px;
        margin-bottom: 16px;
        border-radius: 999px;
        background: #e50914;
    }

    .contact-title span {
        color: #e50914;
    }

    .contact-subtitle {
        max-width: 700px;
        margin: 0;
        color: #cbd5e1 !important;
        font-size: 15.5px;
        font-weight: 600;
        line-height: 1.65;
    }

    .contact-main {
        display: grid;
        grid-template-columns: 370px minmax(0, 1fr);
        gap: 20px;
        align-items: stretch;
        margin-top: 24px;
    }

    .contact-info-list {
        display: grid;
        grid-template-rows: repeat(4, minmax(0, 1fr));
        gap: 12px;
    }

    .contact-card {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        min-height: 92px;
        padding: 16px 18px;
        border: 1px solid rgba(255, 255, 255, .08);
        border-radius: 16px;
        background: #fff;
        transition: .22s ease;
    }

    .contact-card:hover {
        border-color: rgba(229, 9, 20, .28);
        box-shadow: 0 12px 24px rgba(0, 0, 0, .09);
        transform: translateY(-2px);
    }

    .contact-icon {
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        border-radius: 12px;
        background: #fff3f4;
        color: #e50914;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .contact-card h3 {
        margin: 0 0 4px;
        color: #111;
        font-size: 15px;
        font-weight: 900;
        line-height: 1.25;
    }

    .contact-card p {
        margin: 0;
        color: #555;
        font-size: 13.5px;
        font-weight: 600;
        line-height: 1.45;
    }

    .contact-card .contact-highlight {
        color: #e50914;
        font-weight: 800;
    }

    .map-card {
        display: flex;
        flex-direction: column;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, .08);
        border-radius: 16px;
        background: #fff;
    }

    .map-frame {
        position: relative;
        flex: 1 1 auto;
        min-height: 388px;
        overflow: hidden;
        background: #f5f5f5;
    }

    .map-frame iframe {
        width: 100%;
        height: 100%;
        border: 0;
        display: block;
    }

    .map-footer {
        padding: 12px;
        border-top: 1px solid #efefef;
        background: #fff;
    }

    .btn-map {
        width: 100%;
        height: 46px;
        border: 1px solid #e50914;
        border-radius: 11px;
        background: #fff;
        color: #e50914 !important;
        font-size: 14px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        text-decoration: none;
        transition: .22s ease;
    }

    .btn-map:hover {
        background: #e50914;
        color: #fff !important;
    }

    .contact-cta {
        margin-top: 20px;
        padding: 18px 20px;
        border: 1px solid rgba(255, 255, 255, .08);
        border-radius: 16px;
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .cta-left {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .cta-icon {
        width: 48px;
        height: 48px;
        flex: 0 0 48px;
        border-radius: 14px;
        background: #fff3f4;
        color: #e50914;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
    }

    .cta-text h3 {
        margin: 0 0 3px;
        color: #111;
        font-size: 16px;
        font-weight: 900;
    }

    .cta-text p {
        margin: 0;
        color: #666;
        font-size: 13.5px;
        font-weight: 600;
        line-height: 1.45;
    }

    .btn-whatsapp {
        min-width: 190px;
        height: 46px;
        padding: 0 22px;
        border: none;
        border-radius: 12px;
        background: #e50914;
        color: #fff !important;
        font-size: 14px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        text-decoration: none;
        transition: .22s ease;
        box-shadow: 0 10px 20px rgba(229, 9, 20, .16);
    }

    .btn-whatsapp:hover {
        background: #cf0812;
        transform: translateY(-1px);
        box-shadow: 0 13px 24px rgba(229, 9, 20, .21);
    }

    html[data-theme="light"] .contact-title {
        color: #0f172a !important;
    }

    html[data-theme="light"] .contact-subtitle {
        color: #475569 !important;
    }

    html[data-theme="light"] .contact-card,
    html[data-theme="light"] .map-card,
    html[data-theme="light"] .map-footer,
    html[data-theme="light"] .contact-cta {
        background: #ffffff;
    }

    .contact-card h3,
    .contact-card p,
    .cta-text h3,
    .cta-text p {
        color: #111827 !important;
    }

    .contact-card .contact-highlight {
        color: #e50914 !important;
    }

    @media (max-width: 991px) {
        .contact-info-list {
            grid-template-rows: auto;
        }

        .contact-main {
            grid-template-columns: 1fr;
        }

        .map-frame {
            flex: none;
            height: 360px;
            min-height: 360px;
        }

        .contact-cta {
            display: block;
        }

        .btn-whatsapp {
            width: 100%;
            margin-top: 18px;
        }
    }

    @media (max-width: 576px) {
        .contact-title {
            font-size: 28px;
        }

        .contact-subtitle {
            font-size: 14px;
        }

        .contact-card {
            padding: 17px;
        }

        .contact-icon {
            width: 42px;
            height: 42px;
            flex-basis: 42px;
            font-size: 18px;
        }

        .map-frame {
            height: 280px;
        }

        .contact-cta {
            padding: 18px;
        }

        .cta-left {
            align-items: flex-start;
        }

        .cta-icon {
            width: 48px;
            height: 48px;
            flex-basis: 48px;
            font-size: 22px;
        }

        .cta-text h3 {
            font-size: 16px;
        }
    }
</style>

<div class="contact-page">

    <div class="contact-header">
        <h2 class="contact-title">
            Hubungi <span>PT Bismillah S.Kom</span>
        </h2>

        <p class="contact-subtitle">
            Punya pertanyaan seputar stok motor, harga, atau proses pembelian?
            Hubungi kami melalui kontak berikut atau datang langsung ke kantor PT Bismillah S.Kom.
        </p>
    </div>

    <div class="contact-main">

        <div class="contact-info-list">

            <div class="contact-card">
                <div class="contact-icon">
                    <i class="fa fa-whatsapp"></i>
                </div>
                <div>
                    <h3>WhatsApp</h3>
                    <p class="contact-highlight">0812-3456-7890</p>
                    <p>Chat admin untuk respon lebih cepat.</p>
                </div>
            </div>

            <div class="contact-card">
                <div class="contact-icon">
                    <i class="fa fa-phone"></i>
                </div>
                <div>
                    <h3>Telepon</h3>
                    <p class="contact-highlight">021-1234-5678</p>
                    <p>Hubungi kami saat jam operasional.</p>
                </div>
            </div>

            <div class="contact-card">
                <div class="contact-icon">
                    <i class="fa fa-map-marker"></i>
                </div>
                <div>
                    <h3>Alamat PT Bismillah S.Kom</h3>
                    <p>
                        Jl. Klp. 3 No.22, RT.7, Lenteng Agung,<br>
                        Kec. Jagakarsa, Kota Jakarta Selatan,<br>
                        Daerah Khusus Ibukota Jakarta 12620, Indonesia
                    </p>
                </div>
            </div>

            <div class="contact-card">
                <div class="contact-icon">
                    <i class="fa fa-clock-o"></i>
                </div>
                <div>
                    <h3>Jam Operasional</h3>
                    <p>Senin - Minggu</p>
                    <p class="contact-highlight">08.00 - 20.00 WIB</p>
                </div>
            </div>

        </div>

        <div class="map-card">
            <div class="map-frame">
                <iframe 
                    src="https://www.google.com/maps?q=Jl.%20Klp.%203%20No.22%2C%20RT.7%2C%20Lenteng%20Agung%2C%20Kec.%20Jagakarsa%2C%20Kota%20Jakarta%20Selatan%2C%20Daerah%20Khusus%20Ibukota%20Jakarta%2012620&output=embed"
                    allowfullscreen
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

            <div class="map-footer">
                <a href="https://www.google.com/maps/search/?api=1&query=Jl.%20Klp.%203%20No.22%2C%20RT.7%2C%20Lenteng%20Agung%2C%20Kec.%20Jagakarsa%2C%20Kota%20Jakarta%20Selatan%2C%20Daerah%20Khusus%20Ibukota%20Jakarta%2012620" target="_blank" class="btn-map">
                    <i class="fa fa-external-link"></i>
                    Lihat di Google Maps
                </a>
            </div>
        </div>

    </div>

    <div class="contact-cta">
        <div class="cta-left">
            <div class="cta-icon">
                <i class="fa fa-whatsapp"></i>
            </div>

            <div class="cta-text">
                <h3>Butuh bantuan cepat?</h3>
                <p>
                    Chat admin melalui WhatsApp untuk menanyakan ketersediaan motor
                    dan informasi pembelian dengan lebih cepat.
                </p>
            </div>
        </div>

        <a href="https://wa.me/6281234567890" target="_blank" class="btn-whatsapp">
            <i class="fa fa-whatsapp"></i>
            Chat via WhatsApp
        </a>
    </div>

</div>

@endsection