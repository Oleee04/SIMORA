<section class="simple-hero" aria-label="Selamat datang di SIMORA">
    <div class="container">
        <div class="simple-hero-box">
            <div class="simple-hero-content">
                <span class="simple-hero-label">Marketplace &amp; Showroom Motor Bekas</span>
                <h1 class="simple-hero-title">
                    Jual Beli Motor Bekas <span>Lebih Mudah.</span>
                </h1>
                <p class="simple-hero-desc">
                    Temukan motor bekas dari pengguna maupun unit showroom dengan informasi harga, tahun, dan jarak tempuh yang jelas. Iklan direview admin sebelum tayang.
                </p>

                <div class="simple-hero-actions">
                    <a href="{{ route('produk.all') }}" class="simple-btn simple-btn-primary">
                        <i class="fa fa-motorcycle"></i> Lihat Semua Motor
                    </a>
                    <a href="{{ route('jual.motor') }}" class="simple-btn simple-btn-secondary">
                        <i class="fa fa-tag"></i> Jual Motor
                    </a>
                    <a href="{{ route('cara-beli') }}" class="simple-btn simple-btn-outline">
                        <i class="fa fa-book"></i> Panduan Cara Beli
                    </a>
                </div>
            </div>

            <div class="simple-hero-summary" aria-label="Ringkasan Data SIMORA">
                <div class="simple-summary-item">
                    <span class="simple-summary-icon"><i class="fa fa-motorcycle"></i></span>
                    <div>
                        <strong>{{ $motorTersedia ?? 0 }} Unit</strong>
                        <span>Motor Tersedia</span>
                    </div>
                </div>
                <div class="simple-summary-item">
                    <span class="simple-summary-icon"><i class="fa fa-users"></i></span>
                    <div>
                        <strong>{{ $pelangganTerdaftar ?? 0 }} Pengguna</strong>
                        <span>Terdaftar di SIMORA</span>
                    </div>
                </div>
                <div class="simple-summary-item">
                    <span class="simple-summary-icon"><i class="fa fa-shopping-cart"></i></span>
                    <div>
                        <strong>{{ $motorTerjual ?? 0 }} Unit</strong>
                        <span>Sudah Terjual</span>
                    </div>
                </div>
                <div class="simple-summary-item">
                    <span class="simple-summary-icon"><i class="fa fa-check-circle"></i></span>
                    <div>
                        <strong>{{ $transaksiSelesai ?? 0 }} Transaksi</strong>
                        <span>Tercatat Selesai</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
