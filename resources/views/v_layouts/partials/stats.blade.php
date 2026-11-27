<section class="stats-section">
    <div class="container">
        <div class="stats-strip">
            <div class="stats-strip-inner">

                <div class="stats-intro">
                    <div class="stats-label">Statistik Showroom</div>
                    <h2 class="stats-title">
                        Dipercaya Pelanggan <span>SIMORA</span>
                    </h2>
                </div>

                <div class="stats-item">
                    <div class="stats-icon">
                        <i class="fa fa-motorcycle"></i>
                    </div>
                    <div>
                        <h3 class="stats-number">{{ $motorTerjual ?? 0 }}+</h3>
                        <p class="stats-text">Motor Terjual</p>
                    </div>
                </div>

                <div class="stats-item">
                    <div class="stats-icon">
                        <i class="fa fa-users"></i>
                    </div>
                    <div>
                        <h3 class="stats-number">{{ $pelangganTerdaftar ?? 0 }}+</h3>
                        <p class="stats-text">Pelanggan</p>
                    </div>
                </div>

                <div class="stats-item">
                    <div class="stats-icon">
                        <i class="fa fa-check-circle"></i>
                    </div>
                    <div>
                        <h3 class="stats-number">{{ $motorTersedia ?? 0 }}+</h3>
                        <p class="stats-text">Motor Tersedia</p>
                    </div>
                </div>

                <div class="stats-item">
                    <div class="stats-icon">
                        <i class="fa fa-lock"></i>
                    </div>
                    <div>
                        <h3 class="stats-number">{{ $transaksiSelesai ?? 0 }}+</h3>
                        <p class="stats-text">Transaksi Selesai</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

