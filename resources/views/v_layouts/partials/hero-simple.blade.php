<section class="simple-hero" aria-label="Selamat datang di SIMORA">
    <div class="container">
        <div class="simple-hero-box">
            <div class="simple-hero-content">
                <span class="simple-hero-label">Showroom Motor Bekas Terpercaya</span>
                <h1 class="simple-hero-title">
                    Kualitas Terjamin, <span>Harga Bersahabat.</span>
                </h1>
                <p class="simple-hero-desc">
                    Temukan motor bekas berkualitas yang sudah melalui pengecekan mesin dan kelengkapan surat resmi. Proses pembelian jelas, aman, dan bisa dibantu langsung oleh admin kami.
                </p>

                <div class="simple-hero-actions">
                    <a href="{{ route('produk.all') }}" class="simple-btn simple-btn-primary">
                        <i class="fa fa-motorcycle"></i> Lihat Semua Motor
                    </a>
                    <a href="{{ route('jual.motor') }}" class="simple-btn simple-btn-secondary">
                        <i class="fa fa-tag"></i> Titip Jual Motor
                    </a>
                    <a href="{{ route('cara-beli') }}" class="simple-btn simple-btn-outline">
                        <i class="fa fa-book"></i> Panduan Cara Beli
                    </a>
                </div>
            </div>

            <div class="simple-hero-summary" aria-label="Ringkasan Showroom">
                <div class="simple-summary-item">
                    <span class="simple-summary-icon"><i class="fa fa-motorcycle"></i></span>
                    <div>
                        <strong>{{ $motorTersedia ?? 0 }}+ Unit</strong>
                        <span>Motor Tersedia</span>
                    </div>
                </div>
                <div class="simple-summary-item">
                    <span class="simple-summary-icon"><i class="fa fa-shield"></i></span>
                    <div>
                        <strong>100% Terverifikasi</strong>
                        <span>Surat Resmi &amp; Dicek</span>
                    </div>
                </div>
                <div class="simple-summary-item">
                    <span class="simple-summary-icon"><i class="fa fa-shopping-cart"></i></span>
                    <div>
                        <strong>{{ $motorTerjual ?? 0 }}+ Unit</strong>
                        <span>Sudah Terjual</span>
                    </div>
                </div>
                <div class="simple-summary-item">
                    <span class="simple-summary-icon"><i class="fa fa-phone"></i></span>
                    <div>
                        <strong>0812-3456-7890</strong>
                        <span>Bantuan Admin (08.00 - 20.00)</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
