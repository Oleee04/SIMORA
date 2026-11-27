{{-- =====================================================================
     PILIHAN TAMPILAN SAAT PERTAMA KALI MEMBUKA WEBSITE
     ===================================================================== --}}
@if (!($hasChosenUiMode ?? true))
<div class="ui-mode-overlay ui-mode-overlay--open" id="uiModeWelcomeModal" role="dialog" aria-modal="true" aria-labelledby="uiModeWelcomeTitle">
    <div class="ui-mode-dialog ui-mode-dialog--welcome">
        <div class="ui-mode-header">
            <span class="ui-mode-pill">Selamat Datang di SIMORA</span>
            <h2 id="uiModeWelcomeTitle" class="ui-mode-title">Pilih Tampilan Website yang Nyaman untuk Anda</h2>
            <p class="ui-mode-subtitle">
                Anda bebas memilih tampilan sesuai kenyamanan. Seluruh fitur, data motor, dan proses pembelian tetap sama di kedua tampilan.
            </p>
        </div>

        <div class="ui-mode-cards">
            {{-- Pilihan 1: Tampilan Modern --}}
            <form action="{{ route('ui.mode.update') }}" method="POST" class="ui-mode-card-form">
                @csrf
                <input type="hidden" name="mode" value="modern">
                <input type="hidden" name="redirect_to" value="{{ request()->fullUrl() }}">
                <div class="ui-mode-card ui-mode-card--modern">
                    <div class="ui-mode-card-top">
                        <span class="ui-mode-icon ui-mode-icon--modern" aria-hidden="true">
                            <i class="fa fa-cube"></i>
                        </span>
                        <span class="ui-mode-tag">Interaktif 3D</span>
                    </div>

                    <h3 class="ui-mode-card-title">Tampilan Modern</h3>
                    <p class="ui-mode-card-desc">
                        Pengalaman showroom 3D interaktif lengkap dengan animasi, efek visual modern, dan inspeksi motor 360°.
                    </p>

                    <ul class="ui-mode-features">
                        <li><i class="fa fa-check"></i> Virtual Showroom 3D interaktif</li>
                        <li><i class="fa fa-check"></i> Animasi &amp; efek visual modern</li>
                        <li><i class="fa fa-check"></i> Semua fitur katalog &amp; transaksi lengkap</li>
                    </ul>

                    <button type="submit" class="ui-mode-btn ui-mode-btn--modern">
                        Pilih Tampilan Modern <i class="fa fa-arrow-right"></i>
                    </button>
                </div>
            </form>

            {{-- Pilihan 2: Tampilan Sederhana --}}
            <form action="{{ route('ui.mode.update') }}" method="POST" class="ui-mode-card-form">
                @csrf
                <input type="hidden" name="mode" value="simple">
                <input type="hidden" name="redirect_to" value="{{ request()->fullUrl() }}">
                <div class="ui-mode-card ui-mode-card--simple">
                    <div class="ui-mode-card-top">
                        <span class="ui-mode-icon ui-mode-icon--simple" aria-hidden="true">
                            <i class="fa fa-eye"></i>
                        </span>
                        <span class="ui-mode-tag ui-mode-tag--simple">Mudah Dibaca</span>
                    </div>

                    <h3 class="ui-mode-card-title">Tampilan Sederhana</h3>
                    <p class="ui-mode-card-desc">
                        Desain minimalis dengan tulisan lebih besar, tombol lebih jelas, navigasi langsung, dan minim animasi — ramah bagi semua pengguna termasuk orang tua.
                    </p>

                    <ul class="ui-mode-features">
                        <li><i class="fa fa-check"></i> Ukuran tulisan lebih besar &amp; kontras jelas</li>
                        <li><i class="fa fa-check"></i> Tombol besar &amp; menu mudah dipahami</li>
                        <li><i class="fa fa-check"></i> Tanpa animasi berat &amp; langsung ke daftar motor</li>
                    </ul>

                    <button type="submit" class="ui-mode-btn ui-mode-btn--simple">
                        Pilih Tampilan Sederhana <i class="fa fa-arrow-right"></i>
                    </button>
                </div>
            </form>
        </div>

        <p class="ui-mode-footnote">
            <i class="fa fa-cog"></i> Anda dapat mengganti tampilan kapan saja melalui menu <strong>Pengaturan</strong> di bagian atas halaman.
        </p>
    </div>
</div>
@endif

{{-- =====================================================================
     MODAL PENGATURAN TAMPILAN (DAPAT DIBUKA KAPAN SAJA)
     ===================================================================== --}}
<div class="ui-mode-overlay" id="uiModeSettingsModal" role="dialog" aria-modal="true" aria-labelledby="uiModeSettingsTitle" aria-hidden="true">
    <div class="ui-mode-dialog ui-mode-dialog--settings">
        <div class="ui-mode-settings-head">
            <div>
                <span class="ui-mode-pill">Pengaturan Tampilan</span>
                <h2 id="uiModeSettingsTitle" class="ui-mode-title">Ubah Mode Tampilan Website</h2>
            </div>
            <button type="button" class="ui-mode-close-btn" id="uiModeSettingsCloseBtn" aria-label="Tutup pengaturan tampilan">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <p class="ui-mode-subtitle">
            Pilih tampilan yang paling nyaman untuk Anda. Perubahan langsung berlaku di seluruh halaman tanpa mengubah data atau fitur website.
        </p>

        <div class="ui-mode-cards">
            {{-- Opsi Modern --}}
            <form action="{{ route('ui.mode.update') }}" method="POST" class="ui-mode-card-form">
                @csrf
                <input type="hidden" name="mode" value="modern">
                <input type="hidden" name="redirect_to" value="{{ request()->fullUrl() }}">
                <div class="ui-mode-card ui-mode-card--modern {{ !($isSimpleMode ?? false) ? 'is-active' : '' }}">
                    <div class="ui-mode-card-top">
                        <span class="ui-mode-icon ui-mode-icon--modern" aria-hidden="true">
                            <i class="fa fa-cube"></i>
                        </span>
                        @if (!($isSimpleMode ?? false))
                            <span class="ui-mode-active-badge"><i class="fa fa-check-circle"></i> Aktif Saat Ini</span>
                        @else
                            <span class="ui-mode-tag">Interaktif 3D</span>
                        @endif
                    </div>

                    <h3 class="ui-mode-card-title">Tampilan Modern</h3>
                    <p class="ui-mode-card-desc">
                        Desain 3D Virtual Showroom dengan animasi, efek visual modern, dan elemen interaktif.
                    </p>

                    <button type="submit" class="ui-mode-btn ui-mode-btn--modern" {{ !($isSimpleMode ?? false) ? 'disabled' : '' }}>
                        @if (!($isSimpleMode ?? false))
                            <i class="fa fa-check"></i> Sedang Digunakan
                        @else
                            Gunakan Tampilan Modern <i class="fa fa-arrow-right"></i>
                        @endif
                    </button>
                </div>
            </form>

            {{-- Opsi Sederhana --}}
            <form action="{{ route('ui.mode.update') }}" method="POST" class="ui-mode-card-form">
                @csrf
                <input type="hidden" name="mode" value="simple">
                <input type="hidden" name="redirect_to" value="{{ request()->fullUrl() }}">
                <div class="ui-mode-card ui-mode-card--simple {{ ($isSimpleMode ?? false) ? 'is-active' : '' }}">
                    <div class="ui-mode-card-top">
                        <span class="ui-mode-icon ui-mode-icon--simple" aria-hidden="true">
                            <i class="fa fa-eye"></i>
                        </span>
                        @if (($isSimpleMode ?? false))
                            <span class="ui-mode-active-badge"><i class="fa fa-check-circle"></i> Aktif Saat Ini</span>
                        @else
                            <span class="ui-mode-tag ui-mode-tag--simple">Mudah Dibaca</span>
                        @endif
                    </div>

                    <h3 class="ui-mode-card-title">Tampilan Sederhana</h3>
                    <p class="ui-mode-card-desc">
                        Desain minimalis, tulisan lebih besar dan nyaman dibaca, tombol lebih jelas, serta minim animasi.
                    </p>

                    <button type="submit" class="ui-mode-btn ui-mode-btn--simple" {{ ($isSimpleMode ?? false) ? 'disabled' : '' }}>
                        @if (($isSimpleMode ?? false))
                            <i class="fa fa-check"></i> Sedang Digunakan
                        @else
                            Gunakan Tampilan Sederhana <i class="fa fa-arrow-right"></i>
                        @endif
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
