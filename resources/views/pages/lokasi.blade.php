@extends('layouts.app')

@section('content')

<style>
    .contact-page {
        padding: 10px 0 28px;
    }

    .contact-header {
        margin-bottom: 28px;
    }

    .contact-title {
        position: relative;
        margin: 0 0 10px;
        color: #111;
        font-size: 34px;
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
        max-width: 620px;
        margin: 0;
        color: #666;
        font-size: 15px;
        font-weight: 600;
        line-height: 1.7;
    }

    .contact-main {
        display: grid;
        grid-template-columns: 420px minmax(0, 1fr);
        gap: 22px;
        align-items: stretch;
        margin-top: 28px;
    }

    .contact-info-list {
        display: grid;
        gap: 14px;
    }

    .contact-card {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        padding: 19px 20px;
        border: 1px solid #ececec;
        border-radius: 18px;
        background: #fff;
        transition: .22s ease;
    }

    .contact-card:hover {
        border-color: rgba(229, 9, 20, .18);
        box-shadow: 0 12px 24px rgba(0, 0, 0, .05);
        transform: translateY(-2px);
    }

    .contact-icon {
        width: 46px;
        height: 46px;
        flex: 0 0 46px;
        border-radius: 14px;
        background: #fff3f4;
        color: #e50914;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .contact-card h3 {
        margin: 1px 0 5px;
        color: #111;
        font-size: 16px;
        font-weight: 900;
    }

    .contact-card p {
        margin: 0;
        color: #555;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.55;
    }

    .contact-card .contact-highlight {
        color: #e50914;
        font-weight: 800;
    }

    .map-card {
        overflow: hidden;
        border: 1px solid #ececec;
        border-radius: 20px;
        background: #fff;
    }

    .map-frame {
        position: relative;
        height: 388px;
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
        padding: 14px;
        border-top: 1px solid #efefef;
        background: #fff;
    }

    .btn-map {
        width: 100%;
        height: 48px;
        border: 1px solid #e50914;
        border-radius: 13px;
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
        margin-top: 22px;
        padding: 22px 24px;
        border: 1px solid #ececec;
        border-radius: 20px;
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .cta-left {
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .cta-icon {
        width: 54px;
        height: 54px;
        flex: 0 0 54px;
        border-radius: 16px;
        background: #fff3f4;
        color: #e50914;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
    }

    .cta-text h3 {
        margin: 0 0 5px;
        color: #111;
        font-size: 18px;
        font-weight: 900;
    }

    .cta-text p {
        margin: 0;
        color: #666;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.55;
    }

    .btn-whatsapp {
        min-width: 205px;
        height: 50px;
        padding: 0 22px;
        border: none;
        border-radius: 14px;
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

    @media (max-width: 991px) {
        .contact-main {
            grid-template-columns: 1fr;
        }

        .map-frame {
            height: 360px;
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