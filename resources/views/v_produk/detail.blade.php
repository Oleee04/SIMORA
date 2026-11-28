@extends('v_layouts.app')

@section('content')
@php
    $showroomProfile = optional($row->user)->showroomProfile;
    $penjualNama = optional($showroomProfile)->nama_showroom ?: ($row->nama_penjual ?: (optional($row->user)->nama ?: 'Showroom SIMORA'));
    $penjualKota = optional($showroomProfile)->kota ?: ($row->kota_penjual ?: 'Indonesia');
    $penjualAlamat = optional($showroomProfile)->alamat ?: $penjualKota;
    $shareUrl = urlencode(route('produk.detail', $row->id_produk));
    $shareText = urlencode('Lihat motor ' . $row->nama_motor . ' (' . $row->tahun . ') Rp ' . number_format($row->harga, 0, ',', '.') . ' di SIMORA: ');
@endphp

<style>
    .dp-wrap { padding: 8px 0 36px; }
    .dp-grid {
        display: grid;
        grid-template-columns: 1.08fr 0.92fr;
        gap: 28px;
        align-items: start;
    }
    .dp-card {
        background: rgba(255, 255, 255, 0.88);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 24px;
        padding: 24px;
        box-shadow: 0 12px 34px -10px rgba(15, 23, 42, 0.08);
    }
    .dp-media-tabs {
        display: inline-flex;
        gap: 6px;
        margin-bottom: 14px;
        background: #f1f5f9;
        padding: 5px;
        border-radius: 999px;
        border: 1px solid rgba(15, 23, 42, 0.06);
    }
    .dp-tab-btn {
        border: none;
        background: transparent;
        color: #334155;
        font-weight: 700;
        font-size: 13px;
        padding: 8px 18px;
        border-radius: 999px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: background .18s ease, color .18s ease;
    }
    .dp-tab-btn.active {
        background: #dc2626;
        color: #ffffff;
        box-shadow: 0 6px 16px rgba(220, 38, 38, 0.25);
    }
    .dp-stage {
        position: relative;
        min-height: 430px;
        background: linear-gradient(180deg, #f8fafc 0%, #eef2f7 100%);
        border: 1px solid rgba(15, 23, 42, 0.06);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        padding: 18px;
    }
    .dp-stage img {
        max-width: 100%;
        max-height: 400px;
        object-fit: contain;
    }
    .dp-thumbs {
        display: flex;
        gap: 10px;
        margin-top: 12px;
        overflow-x: auto;
        padding-bottom: 4px;
    }
    .dp-thumb {
        width: 76px;
        height: 66px;
        border: 1.5px solid rgba(15, 23, 42, 0.08);
        border-radius: 14px;
        background: #fff;
        padding: 4px;
        cursor: pointer;
        flex: 0 0 auto;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: border-color .18s ease;
    }
    .dp-thumb.active { border-color: #dc2626; box-shadow: 0 4px 12px rgba(220, 38, 38, 0.16); }
    .dp-thumb img { max-width: 100%; max-height: 100%; object-fit: contain; }
    .dp-3d-wrap {
        display: none;
        position: relative;
        width: 100%;
        height: 430px;
        background: radial-gradient(circle at center, #ffffff 0%, #e2e8f0 100%);
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 20px;
        overflow: hidden;
    }
    .dp-3d-wrap.active { display: block; }
    .dp-3d-canvas { width: 100%; height: 100%; display: block; }
    .dp-3d-disclaimer {
        position: absolute;
        bottom: 12px;
        left: 12px;
        right: 12px;
        background: rgba(11, 15, 25, 0.78);
        backdrop-filter: blur(10px);
        color: #ffffff;
        font-size: 12.5px;
        font-weight: 700;
        padding: 8px 14px;
        border-radius: 12px;
        text-align: center;
        pointer-events: none;
    }
    .dp-3d-controls {
        position: absolute;
        top: 12px;
        right: 12px;
        display: flex;
        gap: 6px;
        z-index: 5;
    }
    .dp-3d-ctrl-btn {
        background: rgba(11, 15, 25, 0.80);
        backdrop-filter: blur(8px);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 10px;
        padding: 6px 11px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }
    .dp-3d-loading {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,0.85);
        backdrop-filter: blur(6px);
        font-weight: 700;
        color: #0f172a;
        z-index: 4;
    }
    .dp-title {
        margin: 6px 0 8px;
        font-family: 'Montserrat', 'Inter', sans-serif;
        font-size: 28px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.15;
        letter-spacing: -0.6px;
    }
    .dp-price {
        font-size: 30px;
        font-weight: 800;
        color: #dc2626;
        margin: 0 0 14px;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }
    .dp-swatches {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 8px;
    }
    .dp-swatch {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 14px;
        border-radius: 999px;
        border: 1px solid rgba(15, 23, 42, 0.12);
        background: #ffffff;
        color: #0f172a;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: border-color .18s ease, box-shadow .18s ease;
    }
    .dp-swatch.active {
        border-color: #dc2626;
        background: #fef2f2;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.14);
    }
    .dp-swatch-dot {
        width: 14px;
        height: 14px;
        border-radius: 50%;
        border: 1.5px solid rgba(15, 23, 42, 0.25);
        display: inline-block;
    }
    .dp-specs-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
        margin: 16px 0;
    }
    .dp-spec-box {
        background: #f8fafc;
        border: 1px solid rgba(15, 23, 42, 0.06);
        border-radius: 14px;
        padding: 11px 13px;
    }
    .dp-spec-box small { display: block; font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase; }
    .dp-spec-box strong { font-size: 14px; font-weight: 700; color: #0f172a; }
    .dp-surat-row {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin: 12px 0 18px;
    }
    .dp-surat-pill {
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        border: 1px solid rgba(15, 23, 42, 0.08);
    }
    .dp-surat-pill.ok { background: #dcfce7; color: #166534; border-color: #bbf7d0; }
    .dp-surat-pill.no { background: #f1f5f9; color: #64748b; }
    .dp-actions-primary {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-top: 16px;
    }
    .dp-btn-red {
        width: 100%;
        padding: 13px 16px;
        border: none;
        border-radius: 14px;
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: #ffffff;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        box-shadow: 0 10px 22px rgba(220, 38, 38, 0.25);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .dp-btn-black {
        width: 100%;
        padding: 13px 16px;
        border: none;
        border-radius: 14px;
        background: #0b0f19;
        color: #ffffff;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        box-shadow: 0 10px 22px rgba(15, 23, 42, 0.16);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .dp-btn-outline {
        padding: 9px 14px;
        border: 1px solid rgba(15, 23, 42, 0.12);
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.85);
        color: #0f172a !important;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    @media (max-width: 960px) {
        .dp-grid { grid-template-columns: 1fr; }
        .dp-specs-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .dp-actions-primary { grid-template-columns: 1fr; }
    }
</style>

<div class="dp-wrap">
    @if (session('success'))
        <div class="alert alert-success" style="border-radius:12px;font-weight:700;">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger" style="border-radius:12px;font-weight:700;">{{ session('error') }}</div>
    @endif

    <div class="dp-grid">
        {{-- KOLOM KIRI: TAB FOTO & TAB 3D (LAZY LOAD) --}}
        <div class="dp-card">
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
                <div class="dp-media-tabs" role="tablist">
                    <button type="button" class="dp-tab-btn active" id="tabFotoBtn" role="tab" aria-selected="true">
                        <i class="fa fa-camera"></i> Foto Asli
                    </button>
                    <button type="button" class="dp-tab-btn" id="tab3dBtn" role="tab" aria-selected="false"
                        style="{{ $activePayload['model_3d_url'] ? '' : 'display:none;' }}">
                        <i class="fa fa-cube"></i> 3D
                    </button>
                </div>
                <span class="mp-badge mp-badge--black" id="dpMerkBadge">{{ $activePayload['merk'] }}</span>
            </div>

            {{-- PANEL FOTO (TAMPIL LEBIH DULU) --}}
            <div id="panelFoto">
                <div class="dp-stage">
                    <img id="dpMainImg" src="{{ $activePayload['photos'][0] }}" alt="{{ $activePayload['nama_motor'] }}"
                         onerror="this.onerror=null;this.src='{{ asset('image/no-image.png') }}';">
                </div>
                <div class="dp-thumbs" id="dpThumbs">
                    @foreach ($activePayload['photos'] as $idx => $ph)
                        <div class="dp-thumb {{ $idx === 0 ? 'active' : '' }}" data-img="{{ $ph }}">
                            <img src="{{ $ph }}" alt="Foto {{ $idx + 1 }}" onerror="this.onerror=null;this.src='{{ asset('image/no-image.png') }}';">
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- PANEL 3D (LAZY LOAD SAAT TAB DIBUKA) --}}
            <div class="dp-3d-wrap" id="panel3d">
                <div class="dp-3d-loading" id="dp3dLoading">Memuat model 3D...</div>
                <div class="dp-3d-controls">
                    <button type="button" class="dp-3d-ctrl-btn" id="btn3dZoomIn" title="Perbesar">+</button>
                    <button type="button" class="dp-3d-ctrl-btn" id="btn3dZoomOut" title="Perkecil">−</button>
                    <button type="button" class="dp-3d-ctrl-btn" id="btn3dReset" title="Reset Sudut">Reset</button>
                </div>
                <canvas id="dp3dCanvas" class="dp-3d-canvas"></canvas>
                <div class="dp-3d-disclaimer">
                    <i class="fa fa-info-circle"></i> 3D hanya ilustrasi, kondisi asli lihat foto
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: HARGA, WARNA, SPESIFIKASI, SURAT, SHOWROOM, AKSI --}}
        <div class="dp-card">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;">
                <span style="font-size:12px;font-weight:900;color:#dc2626;text-transform:uppercase;letter-spacing:.7px;">
                    Unit Motor Bekas
                </span>
                <span class="mp-badge {{ $activePayload['status'] === 'Tersedia' ? 'mp-badge--black' : 'mp-badge--red' }}" id="dpStatusBadge">
                    {{ $activePayload['status'] }}
                </span>
            </div>

            <h1 class="dp-title" id="dpTitle">{{ $activePayload['nama_motor'] }}</h1>

            <div class="dp-price">
                <span id="dpPrice">{{ $activePayload['harga_formatted'] }}</span>
                <span id="dpNegoBadge" style="font-size:12px;font-weight:800;padding:4px 10px;border-radius:999px;background:#111111;color:#ffffff;">
                    {{ $activePayload['harga_nego'] ? 'Bisa Nego' : 'Harga Pas' }}
                </span>
            </div>

            {{-- PILIHAN WARNA (Hanya unit tersedia dengan model & showroom sama) --}}
            <div style="padding:14px;background:#f8fafc;border:1.5px solid #e5e7eb;border-radius:14px;margin-bottom:14px;">
                <div style="font-size:12.5px;font-weight:800;color:#111111;">
                    Pilihan Warna Tersedia (<span id="dpWarnaLabel">{{ $activePayload['warna'] }}</span>):
                </div>
                <div class="dp-swatches" id="dpSwatches">
                    @foreach ($variantPayloads as $vid => $vp)
                        <button type="button"
                                class="dp-swatch {{ $vid === $row->id_produk ? 'active' : '' }}"
                                data-unit-id="{{ $vid }}">
                            <span class="dp-swatch-dot" style="background:{{ $vp['warna_hex'] }};"></span>
                            {{ $vp['warna'] }}
                        </button>
                    @endforeach
                </div>
                @if (count($variantPayloads) > 1)
                    <div style="font-size:11.5px;color:#52525b;margin-top:6px;">
                        Memilih warna akan otomatis mengganti unit aktif (foto asli, harga, KM, surat, dan warna 3D).
                    </div>
                @endif
            </div>

            {{-- SPESIFIKASI --}}
            <div class="dp-specs-grid">
                <div class="dp-spec-box"><small>Tahun</small><strong id="dpTahun">{{ $activePayload['tahun'] }}</strong></div>
                <div class="dp-spec-box"><small>Jarak Tempuh</small><strong id="dpKm">{{ $activePayload['km_formatted'] }}</strong></div>
                <div class="dp-spec-box"><small>Kapasitas</small><strong id="dpCc">{{ $activePayload['kapasitas_mesin'] }} CC</strong></div>
                <div class="dp-spec-box"><small>Transmisi</small><strong id="dpTransmisi">{{ $activePayload['transmisi'] }}</strong></div>
                <div class="dp-spec-box"><small>Kondisi</small><strong id="dpKondisi">{{ $activePayload['kondisi'] }}</strong></div>
                <div class="dp-spec-box"><small>Kota</small><strong id="dpKota">{{ $activePayload['kota_penjual'] }}</strong></div>
            </div>

            {{-- KELENGKAPAN SURAT (Publik hanya lihat status, bukan nomor rangka/file dokumen) --}}
            <div style="font-size:12.5px;font-weight:800;color:#111111;">Kelengkapan Surat &amp; Pajak:</div>
            <div class="dp-surat-row">
                <span class="dp-surat-pill {{ $activePayload['ada_stnk'] ? 'ok' : 'no' }}" id="dpStnk">STNK: {{ $activePayload['ada_stnk'] ? 'Ada' : 'Tidak' }}</span>
                <span class="dp-surat-pill {{ $activePayload['ada_bpkb'] ? 'ok' : 'no' }}" id="dpBpkb">BPKB: {{ $activePayload['ada_bpkb'] ? 'Ada' : 'Tidak' }}</span>
                <span class="dp-surat-pill {{ $activePayload['ada_faktur'] ? 'ok' : 'no' }}" id="dpFaktur">Faktur: {{ $activePayload['ada_faktur'] ? 'Ada' : 'Tidak' }}</span>
                <span class="dp-surat-pill {{ $activePayload['status_pajak'] === 'Hidup' ? 'ok' : 'no' }}" id="dpPajak">Pajak: {{ $activePayload['status_pajak'] }}</span>
            </div>

            <div style="background:#f8fafc;border:1.5px solid #e5e7eb;border-radius:14px;padding:12px 14px;margin-bottom:14px;">
                <div style="font-size:12.5px;font-weight:800;color:#111111;margin-bottom:4px;">Deskripsi Kondisi</div>
                <p id="dpDeskripsi" style="margin:0;font-size:13.5px;color:#374151;line-height:1.6;">{{ $activePayload['deskripsi'] }}</p>
            </div>

            {{-- INFO SHOWROOM --}}
            <div style="background:#111111;color:#ffffff;border-radius:14px;padding:14px 16px;margin-bottom:14px;display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
                <div>
                    <div style="font-size:14.5px;font-weight:900;">
                        <a href="{{ route('penjual.profil', $row->id_user) }}" style="color:#ffffff;text-decoration:underline;">
                            {{ $penjualNama }}
                        </a>
                        @if (optional($row->user)->is_verified)
                            <span style="margin-left:6px;padding:2px 8px;border-radius:999px;background:#16a34a;color:#ffffff;font-size:11px;font-weight:800;">
                                <i class="fa fa-check-circle"></i> Terverifikasi
                            </span>
                        @endif
                    </div>
                    <div style="font-size:12px;color:#d4d4d8;margin-top:3px;">
                        <i class="fa fa-map-marker" style="color:#dc2626;"></i> {{ $penjualAlamat }}
                    </div>
                </div>
                <a href="{{ route('penjual.profil', $row->id_user) }}" style="background:#ffffff;color:#111111;padding:6px 12px;border-radius:9px;font-size:12px;font-weight:800;text-decoration:none;">
                    Profil Showroom
                </a>
            </div>

            {{-- TOMBOL AKSI UTAMA: KERANJANG, CHAT, JANJI CEK --}}
            <div class="dp-actions-primary">
                <form id="dpCartForm" action="{{ $activePayload['cart_url'] }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" class="dp-btn-red" {{ $activePayload['status'] !== 'Tersedia' ? 'disabled' : '' }}>
                        <i class="fa fa-shopping-cart"></i> Tambah Keranjang
                    </button>
                </form>

                <form id="dpChatForm" action="{{ $activePayload['chat_url'] }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" class="dp-btn-black">
                        <i class="fa fa-comments"></i> Chat Showroom
                    </button>
                </form>
            </div>

            {{-- FORM JANJI CEK LANGSUNG --}}
            <details style="margin-top:14px;background:#fef2f2;border:2px solid #dc2626;border-radius:14px;padding:12px 14px;">
                <summary style="font-weight:900;font-size:14px;color:#991b1b;cursor:pointer;">
                    <i class="fa fa-calendar-check-o"></i> Buat Janji Cek Unit di Showroom (Disarankan sebelum bayar)
                </summary>
                <form id="dpJanjiForm" action="{{ $activePayload['janji_url'] }}" method="POST" style="margin-top:12px;display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    @csrf
                    <div>
                        <label style="font-size:12px;font-weight:800;">Tanggal Cek</label>
                        <input type="date" name="tanggal_cek" min="{{ date('Y-m-d') }}" required style="width:100%;padding:8px;border:1.5px solid #d4d4d8;border-radius:8px;">
                    </div>
                    <div>
                        <label style="font-size:12px;font-weight:800;">Jam</label>
                        <input type="time" name="jam_cek" value="10:00" required style="width:100%;padding:8px;border:1.5px solid #d4d4d8;border-radius:8px;">
                    </div>
                    <div style="grid-column:1/-1;">
                        <label style="font-size:12px;font-weight:800;">Lokasi Cek</label>
                        <input type="text" name="lokasi_cek" value="{{ $penjualNama }} — {{ $penjualAlamat }}" required style="width:100%;padding:8px;border:1.5px solid #d4d4d8;border-radius:8px;">
                    </div>
                    <div style="grid-column:1/-1;">
                        <input type="text" name="catatan" placeholder="Catatan tambahan (opsional)" style="width:100%;padding:8px;border:1.5px solid #d4d4d8;border-radius:8px;">
                    </div>
                    <div style="grid-column:1/-1;">
                        <button type="submit" class="dp-btn-black" style="padding:10px;">Kirim Permintaan Janji Cek</button>
                    </div>
                </form>
            </details>

            {{-- AKSI SEKUNDER: FAVORIT, BANDINGKAN, BAGIKAN, LAPORKAN --}}
            <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:14px;padding-top:14px;border-top:1.5px solid #e5e7eb;">
                <form id="dpFavoritForm" action="{{ $activePayload['favorit_url'] }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" class="dp-btn-outline"><i class="fa fa-heart-o"></i> Favorit</button>
                </form>
                <form id="dpBandingForm" action="{{ $activePayload['bandingkan_url'] }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" class="dp-btn-outline"><i class="fa fa-balance-scale"></i> Bandingkan</button>
                </form>
                <a href="https://wa.me/?text={{ $shareText . $shareUrl }}" target="_blank" rel="noopener" class="dp-btn-outline">
                    <i class="fa fa-whatsapp"></i> Bagikan WA
                </a>
                <a href="{{ route('produk.all') }}" class="dp-btn-outline">
                    <i class="fa fa-arrow-left"></i> Katalog
                </a>
            </div>

            @auth
                <form action="{{ route('laporan.store') }}" method="POST" style="margin-top:12px;display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
                    @csrf
                    <input type="hidden" name="target_tipe" value="iklan">
                    <input type="hidden" name="target_id" id="dpLaporanTargetId" value="{{ $activePayload['id_produk'] }}">
                    <select name="alasan" required style="padding:7px 10px;border:1.5px solid #d4d4d8;border-radius:8px;font-size:12.5px;">
                        <option value="">Laporkan iklan ini...</option>
                        <option value="Harga atau informasi tidak sesuai">Harga / info tidak sesuai</option>
                        <option value="Indikasi penipuan">Indikasi penipuan</option>
                        <option value="Motor sudah terjual / duplikat">Motor sudah terjual / duplikat</option>
                    </select>
                    <button type="submit" class="dp-btn-outline" style="padding:7px 12px;font-size:12.5px;color:#dc2626 !important;border-color:#dc2626;">
                        <i class="fa fa-flag"></i> Laporkan
                    </button>
                </form>
            @endauth
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const VARIANTS = @json($variantPayloads);
    let activeUnitId = @json($activePayload['id_produk']);
    let activeUnit = VARIANTS[activeUnitId];

    // Cek dukungan WebGL perangkat
    function detectWebGL() {
        try {
            const c = document.createElement('canvas');
            return !!(window.WebGLRenderingContext && (c.getContext('webgl') || c.getContext('experimental-webgl')));
        } catch (e) {
            return false;
        }
    }
    const webglSupported = detectWebGL();

    const tabFotoBtn = document.getElementById('tabFotoBtn');
    const tab3dBtn = document.getElementById('tab3dBtn');
    const panelFoto = document.getElementById('panelFoto');
    const panel3d = document.getElementById('panel3d');
    const dp3dLoading = document.getElementById('dp3dLoading');

    // Sembunyikan tab 3D jika perangkat tanpa WebGL atau unit tanpa model 3D
    function sync3dTabVisibility() {
        if (!webglSupported || !activeUnit.model_3d_url) {
            tab3dBtn.style.display = 'none';
            switchToFotoTab();
        } else {
            tab3dBtn.style.display = 'inline-flex';
        }
    }

    function switchToFotoTab() {
        tabFotoBtn.classList.add('active');
        tab3dBtn.classList.remove('active');
        panelFoto.style.display = 'block';
        panel3d.classList.remove('active');
    }

    // State Three.js (lazy-loaded HANYA saat tab 3D pertama kali dibuka)
    let threeLoaded = false;
    let threeLoadingPromise = null;
    let scene, camera, renderer, controls, currentModel = null, loadedModelUrl = null;

    function loadScript(src) {
        return new Promise((resolve, reject) => {
            const s = document.createElement('script');
            s.src = src;
            s.onload = resolve;
            s.onerror = reject;
            document.head.appendChild(s);
        });
    }

    async function ensureThreeLoaded() {
        if (threeLoaded) return;
        if (!threeLoadingPromise) {
            threeLoadingPromise = (async () => {
                await loadScript('{{ asset("frontend/js/three.min.js") }}');
                await loadScript('{{ asset("frontend/js/OrbitControls.js") }}');
                await loadScript('{{ asset("frontend/js/GLTFLoader.js") }}');
                await loadScript('{{ asset("frontend/js/DRACOLoader.js") }}');
                threeLoaded = true;
            })();
        }
        return threeLoadingPromise;
    }

    function init3dScene() {
        if (renderer) return;
        const canvas = document.getElementById('dp3dCanvas');
        const w = panel3d.clientWidth || 540;
        const h = panel3d.clientHeight || 430;

        scene = new THREE.Scene();
        camera = new THREE.PerspectiveCamera(42, w / h, 0.1, 100);
        camera.position.set(2.4, 1.35, 2.8);

        renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true });
        renderer.setSize(w, h);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));

        const hemi = new THREE.HemisphereLight(0xffffff, 0x444444, 1.2);
        scene.add(hemi);
        const dir1 = new THREE.DirectionalLight(0xffffff, 1.1);
        dir1.position.set(5, 8, 5);
        scene.add(dir1);
        const dir2 = new THREE.DirectionalLight(0xffffff, 0.5);
        dir2.position.set(-5, 3, -5);
        scene.add(dir2);

        controls = new THREE.OrbitControls(camera, renderer.domElement);
        controls.enableDamping = true;
        controls.enablePan = false;
        controls.minDistance = 1.2;
        controls.maxDistance = 6.5;
        controls.target.set(0, 0.55, 0);

        document.getElementById('btn3dZoomIn').addEventListener('click', () => {
            camera.position.multiplyScalar(0.85);
            controls.update();
        });
        document.getElementById('btn3dZoomOut').addEventListener('click', () => {
            camera.position.multiplyScalar(1.18);
            controls.update();
        });
        document.getElementById('btn3dReset').addEventListener('click', () => {
            camera.position.set(2.4, 1.35, 2.8);
            controls.target.set(0, 0.55, 0);
            controls.update();
        });

        window.addEventListener('resize', () => {
            if (!panel3d.classList.contains('active')) return;
            const nw = panel3d.clientWidth || 540;
            const nh = panel3d.clientHeight || 430;
            camera.aspect = nw / nh;
            camera.updateProjectionMatrix();
            renderer.setSize(nw, nh);
        });

        function animate() {
            requestAnimationFrame(animate);
            if (panel3d.classList.contains('active')) {
                controls.update();
                renderer.render(scene, camera);
            }
        }
        animate();
    }

    function applyColorTo3dModel(hexColor) {
        if (!currentModel || !hexColor || typeof THREE === 'undefined') return;
        const targetColor = new THREE.Color(hexColor);
        currentModel.traverse((child) => {
            if (child.isMesh && child.material) {
                const name = (child.name + ' ' + (child.material.name || '')).toLowerCase();
                // Hindari mewarnai ban/kaca/lampu/velg jika terdeteksi
                if (/tire|wheel|rubber|glass|lens|light|chrome|exhaust|seat/.test(name)) return;
                if (child.material.color) {
                    child.material = child.material.clone();
                    child.material.color.lerp(targetColor, 0.65);
                }
            }
        });
    }

    async function loadAndRender3d() {
        if (!webglSupported || !activeUnit.model_3d_url) return;
        dp3dLoading.style.display = 'flex';
        dp3dLoading.textContent = 'Memuat model 3D...';
        try {
            await ensureThreeLoaded();
            init3dScene();

            if (loadedModelUrl === activeUnit.model_3d_url && currentModel) {
                applyColorTo3dModel(activeUnit.warna_hex);
                dp3dLoading.style.display = 'none';
                return;
            }

            if (currentModel) {
                scene.remove(currentModel);
                currentModel = null;
            }

            const loader = new THREE.GLTFLoader();
            if (THREE.DRACOLoader) {
                const draco = new THREE.DRACOLoader();
                draco.setDecoderPath('{{ asset("frontend/js/draco/") }}/');
                loader.setDRACOLoader(draco);
            }

            loader.load(activeUnit.model_3d_url, (gltf) => {
                currentModel = gltf.scene;
                const box = new THREE.Box3().setFromObject(currentModel);
                const size = box.getSize(new THREE.Vector3());
                const maxDim = Math.max(size.x, size.y, size.z) || 1;
                const scale = 2.1 / maxDim;
                currentModel.scale.setScalar(scale);

                const scaledBox = new THREE.Box3().setFromObject(currentModel);
                const center = scaledBox.getCenter(new THREE.Vector3());
                currentModel.position.sub(center);
                currentModel.position.y += (scaledBox.max.y - scaledBox.min.y) / 2;

                scene.add(currentModel);
                loadedModelUrl = activeUnit.model_3d_url;
                applyColorTo3dModel(activeUnit.warna_hex);
                dp3dLoading.style.display = 'none';
            }, undefined, () => {
                dp3dLoading.textContent = 'Model 3D gagal dimuat. Silakan lihat foto asli.';
            });
        } catch (err) {
            dp3dLoading.textContent = 'Perangkat tidak mendukung penampil 3D.';
        }
    }

    tabFotoBtn.addEventListener('click', switchToFotoTab);
    tab3dBtn.addEventListener('click', function () {
        if (!webglSupported || !activeUnit.model_3d_url) return;
        tab3dBtn.classList.add('active');
        tabFotoBtn.classList.remove('active');
        panelFoto.style.display = 'none';
        panel3d.classList.add('active');
        loadAndRender3d();
    });

    // Thumbnail click binding
    function bindThumbnails() {
        const mainImg = document.getElementById('dpMainImg');
        document.querySelectorAll('#dpThumbs .dp-thumb').forEach((el) => {
            el.addEventListener('click', function () {
                mainImg.src = this.getAttribute('data-img');
                document.querySelectorAll('#dpThumbs .dp-thumb').forEach(t => t.classList.remove('active'));
                this.classList.add('active');
            });
        });
    }
    bindThumbnails();

    // Memilih warna mengganti seluruh data unit aktif: foto, harga, km, surat, form aksi, & warna 3D
    document.querySelectorAll('#dpSwatches .dp-swatch').forEach((btn) => {
        btn.addEventListener('click', function () {
            const nextId = this.getAttribute('data-unit-id');
            if (!VARIANTS[nextId]) return;

            activeUnitId = nextId;
            activeUnit = VARIANTS[nextId];

            document.querySelectorAll('#dpSwatches .dp-swatch').forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            // Update teks & spesifikasi
            document.getElementById('dpTitle').textContent = activeUnit.nama_motor;
            document.getElementById('dpPrice').textContent = activeUnit.harga_formatted;
            document.getElementById('dpNegoBadge').textContent = activeUnit.harga_nego ? 'Bisa Nego' : 'Harga Pas';
            document.getElementById('dpWarnaLabel').textContent = activeUnit.warna;
            document.getElementById('dpTahun').textContent = activeUnit.tahun;
            document.getElementById('dpKm').textContent = activeUnit.km_formatted;
            document.getElementById('dpCc').textContent = activeUnit.kapasitas_mesin + ' CC';
            document.getElementById('dpTransmisi').textContent = activeUnit.transmisi;
            document.getElementById('dpKondisi').textContent = activeUnit.kondisi;
            document.getElementById('dpKota').textContent = activeUnit.kota_penjual;
            document.getElementById('dpDeskripsi').textContent = activeUnit.deskripsi;

            // Update surat
            const stnk = document.getElementById('dpStnk');
            stnk.textContent = 'STNK: ' + (activeUnit.ada_stnk ? 'Ada' : 'Tidak');
            stnk.className = 'dp-surat-pill ' + (activeUnit.ada_stnk ? 'ok' : 'no');
            const bpkb = document.getElementById('dpBpkb');
            bpkb.textContent = 'BPKB: ' + (activeUnit.ada_bpkb ? 'Ada' : 'Tidak');
            bpkb.className = 'dp-surat-pill ' + (activeUnit.ada_bpkb ? 'ok' : 'no');
            const faktur = document.getElementById('dpFaktur');
            faktur.textContent = 'Faktur: ' + (activeUnit.ada_faktur ? 'Ada' : 'Tidak');
            faktur.className = 'dp-surat-pill ' + (activeUnit.ada_faktur ? 'ok' : 'no');
            const pajak = document.getElementById('dpPajak');
            pajak.textContent = 'Pajak: ' + activeUnit.status_pajak;
            pajak.className = 'dp-surat-pill ' + (activeUnit.status_pajak === 'Hidup' ? 'ok' : 'no');

            // Update foto asli & galeri
            const mainImg = document.getElementById('dpMainImg');
            mainImg.src = activeUnit.photos[0];
            const thumbsWrap = document.getElementById('dpThumbs');
            thumbsWrap.innerHTML = activeUnit.photos.map((ph, i) =>
                `<div class="dp-thumb ${i === 0 ? 'active' : ''}" data-img="${ph}"><img src="${ph}" alt="Foto ${i+1}"></div>`
            ).join('');
            bindThumbnails();

            // Update URL form aksi & URL halaman
            document.getElementById('dpCartForm').action = activeUnit.cart_url;
            document.getElementById('dpChatForm').action = activeUnit.chat_url;
            document.getElementById('dpJanjiForm').action = activeUnit.janji_url;
            document.getElementById('dpFavoritForm').action = activeUnit.favorit_url;
            document.getElementById('dpBandingForm').action = activeUnit.bandingkan_url;
            const lapTarget = document.getElementById('dpLaporanTargetId');
            if (lapTarget) lapTarget.value = activeUnit.id_produk;
            if (window.history && window.history.replaceState) {
                window.history.replaceState({}, '', activeUnit.detail_url);
            }

            // Sinkronkan tab 3D & warna 3D
            sync3dTabVisibility();
            if (panel3d.classList.contains('active') && activeUnit.model_3d_url) {
                loadAndRender3d();
            }
        });
    });

    sync3dTabVisibility();
});
</script>
@endsection
