<footer id="footer">
    <div class="container">
        <div class="footer-main">

            <div class="footer-about">
                <div class="footer-brand">
                    <img src="{{ asset('image/simora-logo-dark.svg') }}" alt="SIMORA Logo" class="simora-logo-dark" style="width:auto;height:48px;padding:0;background:transparent;">
                    <img src="{{ asset('image/simora-logo-light.svg') }}" alt="SIMORA Logo" class="simora-logo-light" style="width:auto;height:48px;padding:0;background:transparent;">
                </div>

                <p class="footer-desc">
                    SIMORA membantu pelanggan menemukan motor bekas berkualitas
                    dengan informasi yang jelas, harga transparan, dan proses pembelian yang aman.
                </p>

                <ul class="footer-social">
                    <li>
                        <a href="https://www.facebook.com/iwan0910?mibextid=ZbWKwL" target="_blank" rel="noopener noreferrer" aria-label="Facebook SIMORA">
                            <i class="fa fa-facebook"></i>
                        </a>
                    </li>

                    <li>
                        <a href="https://www.instagram.com/simora_showroom" target="_blank" rel="noopener noreferrer" aria-label="Instagram SIMORA">
                            <i class="fa fa-instagram"></i>
                        </a>
                    </li>

                    <li>
                        <a href="https://wa.me/6281234567890?text=Halo%20SIMORA%2C%20saya%20ingin%20bertanya%20tentang%20motor" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp SIMORA">
                            <i class="fa fa-whatsapp"></i>
                        </a>
                    </li>

                    <li>
                        <a href="https://www.tiktok.com/@simora_showroom" target="_blank" rel="noopener noreferrer" aria-label="TikTok SIMORA">
                            <i class="fa fa-music"></i>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="footer-col">
                <h4 class="footer-title">Informasi Pembelian</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('produk.all') }}">Katalog Motor</a></li>
                    <li><a href="{{ route('jual.motor') }}">Jual Motor Anda</a></li>
                    <li><a href="{{ route('order.cart') }}">Keranjang Pembelian</a></li>
                    <li><a href="{{ route('order.history') }}">Riwayat Transaksi</a></li>
                    <li><a href="{{ route('lokasi') }}">Konsultasi Admin</a></li>
                    <li><a href="{{ route('about') }}">Tentang PT Bismillah S.Kom</a></li>
                    <li><a href="#" data-open-ui-settings>Pengaturan Tampilan</a></li>
                </ul>
            </div>

            <div class="footer-contact-box">
                <h4 class="footer-title">Lokasi PT Bismillah S.Kom</h4>

                <ul class="footer-contact">
                    <li>
                        <i class="fa fa-phone"></i>
                        <span>0812-3456-7890</span>
                    </li>
                    <li>
                        <i class="fa fa-envelope"></i>
                        <span>info@simora.id</span>
                    </li>
                    <li>
                        <i class="fa fa-map-marker"></i>
                        <span>
                            Jl. Klp. 3 No.22, RT.6/RW.7, Lenteng Agung, Kec. Jagakarsa,
                            Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12620
                        </span>
                    </li>
                </ul>

                <div class="footer-map">
                    <iframe
                        title="Peta Lokasi PT Bismillah S.Kom"
                        src="https://www.google.com/maps?q=Jl.%20Klp.%203%20No.22%2C%20RT.6%2FRW.7%2C%20Lenteng%20Agung%2C%20Kec.%20Jagakarsa%2C%20Kota%20Jakarta%20Selatan%2C%20Daerah%20Khusus%20Ibukota%20Jakarta%2012620&output=embed"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>

                <a
                    class="maps-btn"
                    href="https://www.google.com/maps/search/?api=1&query=Jl.%20Klp.%203%20No.22%2C%20RT.6%2FRW.7%2C%20Lenteng%20Agung%2C%20Kec.%20Jagakarsa%2C%20Kota%20Jakarta%20Selatan%2C%20Daerah%20Khusus%20Ibukota%20Jakarta%2012620"
                    target="_blank"
                    rel="noopener noreferrer">
                    Buka Google Maps <i class="fa fa-external-link"></i>
                </a>
            </div>

        </div>

        <div class="footer-bottom">
            <div>
                &copy; {{ date('Y') }} SIMORA — PT Bismillah S.Kom. All Rights Reserved.
            </div>

            <div>
                <a href="#">Privasi</a>
                <a href="#">Ketentuan</a>
            </div>
        </div>
    </div>
</footer>

