@extends('layouts.app')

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
    .dp-wrap { padding: 8px 0 40px; color: #e5e7eb; }
    .dp-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.08fr) minmax(0, 0.92fr);
        gap: 24px;
        align-items: start;
    }
    .dp-grid > .dp-card { min-width: 0; }
    .dp-card {
        background: #141418;
        border: 1px solid rgba(255, 255, 255, 0.09);
        border-radius: 18px;
        padding: 22px;
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.35);
    }
    .dp-media-tabs {
        display: inline-flex;
        gap: 4px;
        margin-bottom: 14px;
        background: #0d0d11;
        padding: 4px;
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.08);
    }
    .dp-tab-btn {
        border: none;
        background: transparent;
        color: #9ca3af;
        font-weight: 600;
        font-size: 13px;
        padding: 7px 16px;
        border-radius: 8px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }
    .dp-tab-btn.active {
        background: #e11d2e;
        color: #ffffff;
        font-weight: 700;
    }
    .dp-stage {
        position: relative;
        aspect-ratio: 4 / 3;
        width: 100%;
        background: #1c1b21;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        padding: 0;
    }
    .dp-stage img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .dp-thumbs { display: flex; gap: 8px; margin-top: 12px; overflow-x: auto; padding-bottom: 4px; }
    .dp-thumb {
        width: 78px; height: 60px;
        border: 1.5px solid rgba(255, 255, 255, 0.12);
        border-radius: 10px; background: #1c1b21; padding: 0; cursor: pointer;
        flex: 0 0 auto; overflow: hidden; display: flex; align-items: center; justify-content: center;
    }
    .dp-thumb.active { border-color: #e11d2e; }
    .dp-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .dp-3d-wrap {
        display: none; position: relative; width: 100%; height: 420px;
        background: radial-gradient(circle at 50% 55%, #26262f 0%, #0e0e12 100%);
        border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 14px; overflow: hidden;
    }
    .dp-3d-wrap.active { display: block; }
    .dp-3d-canvas { width: 100%; height: 100%; display: block; }
    .dp-3d-disclaimer {
        position: absolute; bottom: 12px; left: 12px; right: 12px;
        background: rgba(10, 10, 12, 0.85); color: #ffffff;
        font-size: 12px; font-weight: 600; padding: 7px 12px; border-radius: 8px;
        text-align: center; pointer-events: none; border: 1px solid rgba(255,255,255,0.12);
    }
    .dp-3d-controls { position: absolute; top: 12px; right: 12px; display: flex; gap: 6px; z-index: 5; }
    .dp-3d-ctrl-btn {
        background: rgba(10, 10, 12, 0.85); color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 8px;
        padding: 5px 10px; font-size: 12px; font-weight: 600; cursor: pointer;
    }
    .dp-3d-loading {
        position: absolute; inset: 0; display: flex; align-items: center; justify-content: center;
        background: rgba(10, 10, 12, 0.85); font-weight: 600; color: #fff; z-index: 4;
    }
    .dp-title { margin: 6px 0 8px; font-size: 26px; font-weight: 800; color: #ffffff; line-height: 1.2; letter-spacing: -0.4px; }
    .dp-price { font-size: 28px; font-weight: 800; color: #e11d2e; margin: 0 0 16px; display: flex; align-items: center; flex-wrap: wrap; gap: 10px; }
    .dp-swatches { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 8px; }
    .dp-swatch {
        display: inline-flex; align-items: center; gap: 7px; padding: 6px 12px; border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.16); background: #101014; color: #e5e7eb;
        font-size: 12.5px; font-weight: 600; cursor: pointer;
    }
    .dp-swatch.active { border-color: #e11d2e; background: rgba(225, 29, 46, 0.18); color: #ffffff; font-weight: 700; }
    .dp-swatch-dot { width: 13px; height: 13px; border-radius: 50%; border: 1px solid rgba(255,255,255,0.4); display: inline-block; }
    .dp-specs-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px; margin: 16px 0; }
    .dp-spec-box { background: #101014; border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 10px; padding: 10px 12px; }
    .dp-spec-box small { display: block; font-size: 11px; font-weight: 500; color: #9ca3af; }
    .dp-spec-box strong { font-size: 13.5px; font-weight: 700; color: #ffffff; }
    .dp-surat-row { display: flex; flex-wrap: wrap; gap: 6px; margin: 10px 0 16px; }
    .dp-surat-pill { padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; border: 1px solid rgba(255,255,255,0.12); }
    .dp-surat-pill.ok { background: rgba(22, 163, 74, 0.18); color: #86efac; border-color: rgba(22, 163, 74, 0.4); }
    .dp-surat-pill.no { background: rgba(255,255,255,0.05); color: #9ca3af; }
    .dp-actions-primary { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 16px; }
    .dp-btn-red {
        width: 100%; padding: 12px 16px; border: none; border-radius: 10px;
        background: #e11d2e; color: #ffffff; font-weight: 700; font-size: 14px; cursor: pointer;
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    }
    .dp-btn-red:hover { background: #be1222; }
    .dp-btn-black {
        width: 100%; padding: 12px 16px; border: 1px solid rgba(255,255,255,0.22); border-radius: 10px;
        background: rgba(255,255,255,0.06); color: #ffffff; font-weight: 700; font-size: 14px; cursor: pointer;
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    }
    .dp-btn-black:hover { background: rgba(255,255,255,0.12); }
    .dp-btn-outline {
        padding: 8px 13px; border: 1px solid rgba(255,255,255,0.16); border-radius: 9px;
        background: rgba(255,255,255,0.04); color: #e5e7eb !important; font-weight: 600; font-size: 12.5px;
        cursor: pointer; text-decoration: none !important; display: inline-flex; align-items: center; gap: 6px;
    }
    .dp-btn-outline:hover { border-color: #e11d2e; color: #ffffff !important; }
    .dp-section-label { font-size: 12.5px; font-weight: 700; color: #ffffff; }
    .dp-desc-box {
        background: #101014; border: 1px solid rgba(255,255,255,0.09);
        border-radius: 12px; padding: 12px 14px; margin-bottom: 14px;
    }
    .dp-desc-text { margin: 0; font-size: 13.5px; color: #cbd5e1; line-height: 1.6; }
    .dp-showroom-box {
        background: #111111; color: #ffffff; border: 1px solid rgba(255,255,255,0.12);
        border-radius: 14px; padding: 14px 16px; margin-bottom: 14px;
        display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap;
    }
    .dp-showroom-name { color: #ffffff !important; text-decoration: underline; }
    .dp-showroom-addr { font-size: 12px; color: #d4d4d8; margin-top: 3px; }
    .dp-showroom-btn {
        background: #ffffff; color: #111111 !important; padding: 6px 12px;
        border-radius: 9px; font-size: 12px; font-weight: 800; text-decoration: none !important;
        border: 1px solid rgba(15,23,42,0.12);
    }
    .dp-janji-wrap {
        margin-top: 14px;
        padding: 12px 14px;
        background: #1b1113;
        border: 2px solid #dc2626;
        border-radius: 14px;
    }
    .dp-janji-wrap summary {
        color: #fecaca;
        font-size: 14px;
        font-weight: 900;
        cursor: pointer;
    }
    .dp-janji-form {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        margin-top: 12px;
    }
    .dp-janji-field {
        min-width: 0;
    }
    .dp-janji-field--full {
        grid-column: 1 / -1;
    }
    .dp-janji-wrap .dp-janji-label {
        display: block;
        margin-bottom: 5px;
        color: #f3f4f6;
        font-size: 12px;
        font-weight: 800;
    }
    .dp-janji-wrap .dp-janji-input {
        width: 100%;
        min-height: 40px;
        padding: 8px 10px;
        border: 1px solid #6b3037;
        border-radius: 8px;
        background: #101014;
        color: #f9fafb;
        font: inherit;
        font-size: 13px;
        color-scheme: dark;
    }
    .dp-janji-wrap .dp-janji-input::placeholder {
        color: #9ca3af;
        opacity: 1;
    }
    .dp-janji-wrap .dp-janji-input:focus {
        border-color: #ef4444;
        outline: 3px solid rgba(239, 68, 68, 0.25);
    }
    .dp-janji-wrap .dp-janji-submit {
        min-height: 42px;
        padding: 10px 14px;
        border: 1px solid #dc2626;
        border-radius: 8px;
        background: #dc2626;
        color: #ffffff;
        font-weight: 800;
        cursor: pointer;
    }
    .dp-janji-wrap .dp-janji-submit:hover {
        background: #b91c1c;
    }
    .dp-janji-wrap .dp-janji-submit:disabled {
        background: #991b1b;
        color: #ffffff;
        opacity: 0.75;
        cursor: not-allowed;
    }
    html[data-theme="light"] .dp-section-label { color: #0f172a !important; }
    html[data-theme="light"] .dp-desc-box {
        background: #f8fafc !important; border-color: #e2e8f0 !important;
    }
    html[data-theme="light"] .dp-desc-text { color: #334155 !important; }
    html[data-theme="light"] .dp-showroom-box {
        background: #f8fafc !important; color: #0f172a !important; border-color: #e2e8f0 !important;
    }
    html[data-theme="light"] .dp-showroom-name { color: #0f172a !important; }
    html[data-theme="light"] .dp-showroom-addr { color: #475569 !important; }
    html[data-theme="light"] .dp-showroom-btn {
        background: #0f172a !important; color: #ffffff !important; border-color: #0f172a !important;
    }

    /* ============================================================
       ANIMASI SHOWROOM DETAIL PRODUK
       ============================================================ */
    @keyframes dpCardEnter {
        from { opacity: 0; transform: translateY(18px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes dpPhotoReveal {
        from { opacity: 0; transform: scale(1.045); filter: brightness(0.92); }
        to   { opacity: 1; transform: scale(1); filter: brightness(1); }
    }
    @keyframes dpSpecPop {
        from { opacity: 0; transform: translateY(10px) scale(0.98); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }
    @keyframes dpSheenSweep {
        0%   { transform: translateX(-140%) skewX(-22deg); opacity: 0; }
        25%  { opacity: 0.45; }
        100% { transform: translateX(220%) skewX(-22deg); opacity: 0; }
    }

    .dp-grid > .dp-card {
        animation: dpCardEnter 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    .dp-grid > .dp-card:nth-child(2) {
        animation-delay: 0.1s;
    }

    .dp-stage {
        transition: border-color 0.3s ease, box-shadow 0.35s ease;
        cursor: zoom-in;
    }
    .dp-stage::before {
        content: "";
        position: absolute;
        inset: 0;
        background: radial-gradient(
            320px circle at var(--mx, 50%) var(--my, 50%),
            rgba(255, 255, 255, 0.12),
            transparent 65%
        );
        opacity: 0;
        transition: opacity 0.3s ease;
        pointer-events: none;
        z-index: 2;
    }
    .dp-stage::after {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 42%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.14), transparent);
        pointer-events: none;
        z-index: 3;
        animation: dpSheenSweep 1.15s cubic-bezier(0.22, 1, 0.36, 1) 0.25s 1 both;
    }
    .dp-stage:hover {
        border-color: rgba(225, 29, 46, 0.55);
        box-shadow: 0 18px 42px rgba(0, 0, 0, 0.45), 0 0 0 1px rgba(225, 29, 46, 0.22);
    }
    .dp-stage:hover::before { opacity: 1; }
    .dp-stage img {
        transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.25s ease, filter 0.35s ease;
        transform-origin: var(--mx, 50%) var(--my, 50%);
        animation: dpPhotoReveal 0.6s cubic-bezier(0.22, 1, 0.36, 1) both;
        will-change: transform;
    }
    .dp-stage.is-hovering img {
        transform: scale(1.07);
    }
    .dp-stage img.is-switching {
        opacity: 0;
        transform: scale(0.97);
    }

    .dp-thumb {
        transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.22s ease, box-shadow 0.22s ease;
    }
    .dp-thumb:hover {
        transform: translateY(-2px) scale(1.04);
        border-color: rgba(225, 29, 46, 0.7);
    }
    .dp-thumb.active {
        box-shadow: 0 0 0 2px rgba(225, 29, 46, 0.3);
    }

    .dp-spec-box {
        animation: dpSpecPop 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
        transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
    }
    .dp-spec-box:nth-child(1) { animation-delay: 0.10s; }
    .dp-spec-box:nth-child(2) { animation-delay: 0.14s; }
    .dp-spec-box:nth-child(3) { animation-delay: 0.18s; }
    .dp-spec-box:nth-child(4) { animation-delay: 0.22s; }
    .dp-spec-box:nth-child(5) { animation-delay: 0.26s; }
    .dp-spec-box:nth-child(6) { animation-delay: 0.30s; }
    .dp-spec-box:hover {
        transform: translateY(-2px);
        border-color: rgba(225, 29, 46, 0.45);
    }

    .dp-swatch,
    .dp-tab-btn,
    .dp-surat-pill,
    .dp-showroom-box,
    .dp-showroom-btn,
    .dp-btn-red,
    .dp-btn-black,
    .dp-btn-outline {
        transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.25s ease, color 0.2s ease;
    }
    .dp-swatch:hover,
    .dp-showroom-btn:hover,
    .dp-btn-black:hover,
    .dp-btn-outline:hover {
        transform: translateY(-2px);
    }
    .dp-btn-red {
        position: relative;
        overflow: hidden;
    }
    .dp-btn-red::after {
        content: "";
        position: absolute;
        top: 0;
        left: -120%;
        width: 55%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.28), transparent);
        transform: skewX(-22deg);
        transition: left 0.55s ease;
        pointer-events: none;
    }
    .dp-btn-red:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(225, 29, 46, 0.38);
    }
    .dp-btn-red:hover::after {
        left: 145%;
    }
    .dp-btn-red:active,
    .dp-btn-black:active,
    .dp-btn-outline:active {
        transform: translateY(0) scale(0.985);
    }

    @media (prefers-reduced-motion: reduce) {
        .dp-grid > .dp-card,
        .dp-spec-box,
        .dp-stage::after,
        .dp-stage img {
            animation: none !important;
            transition: none !important;
        }
    }

    html[data-theme="light"] .dp-janji-wrap {
        background: #fff7f7 !important;
        border-color: #dc2626 !important;
    }
    html[data-theme="light"] .dp-janji-wrap summary {
        color: #991b1b !important;
    }
    html[data-theme="light"] .dp-janji-wrap .dp-janji-label {
        color: #3f1515 !important;
    }
    html[data-theme="light"] .dp-janji-wrap .dp-janji-input {
        border-color: #d4d4d8 !important;
        background: #ffffff !important;
        color: #0f172a !important;
        color-scheme: light;
    }
    @media (max-width: 767px) {
        .dp-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 14px;
        }
        .dp-specs-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .dp-actions-primary { grid-template-columns: 1fr; }
        .dp-title,
        .dp-desc-text { overflow-wrap: anywhere; }
    }

    @media (max-width: 600px) {
        .dp-card { padding: 14px; border-radius: 14px; }
        .dp-title { font-size: 21px; }
        .dp-price { font-size: 22px; }
        .dp-thumb { width: 64px; height: 50px; }
        .dp-showroom-box { flex-direction: column; align-items: flex-start; }
        .dp-showroom-btn { width: 100%; text-align: center; }
        #dpJanjiForm { grid-template-columns: 1fr !important; }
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
                        <i class="fa fa-cube"></i> 3D Putar 360°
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
                    <button type="button" class="dp-3d-ctrl-btn" id="btn3dAutoRotate" title="Putar / Jeda 360°">Jeda Putar</button>
                    <button type="button" class="dp-3d-ctrl-btn" id="btn3dZoomIn" title="Perbesar">+</button>
                    <button type="button" class="dp-3d-ctrl-btn" id="btn3dZoomOut" title="Perkecil">−</button>
                    <button type="button" class="dp-3d-ctrl-btn" id="btn3dReset" title="Reset Sudut">Reset</button>
                </div>
                <canvas id="dp3dCanvas" class="dp-3d-canvas"></canvas>
                <div class="dp-3d-disclaimer">
                    <i class="fa fa-arrows"></i> Geser untuk putar 360° • Scroll untuk zoom (3D ilustrasi, kondisi asli lihat foto)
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
            <div style="padding:14px;background:#101014;border:1px solid rgba(255,255,255,0.09);border-radius:12px;margin-bottom:14px;">
                <div style="font-size:12.5px;font-weight:700;color:#ffffff;">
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
            <div class="dp-section-label">Kelengkapan Surat &amp; Pajak:</div>
            <div class="dp-surat-row">
                <span class="dp-surat-pill {{ $activePayload['ada_stnk'] ? 'ok' : 'no' }}" id="dpStnk">STNK: {{ $activePayload['ada_stnk'] ? 'Ada' : 'Tidak' }}</span>
                <span class="dp-surat-pill {{ $activePayload['ada_bpkb'] ? 'ok' : 'no' }}" id="dpBpkb">BPKB: {{ $activePayload['ada_bpkb'] ? 'Ada' : 'Tidak' }}</span>
                <span class="dp-surat-pill {{ $activePayload['ada_faktur'] ? 'ok' : 'no' }}" id="dpFaktur">Faktur: {{ $activePayload['ada_faktur'] ? 'Ada' : 'Tidak' }}</span>
                <span class="dp-surat-pill {{ $activePayload['status_pajak'] === 'Hidup' ? 'ok' : 'no' }}" id="dpPajak">Pajak: {{ $activePayload['status_pajak'] }}</span>
            </div>

            <div class="dp-desc-box">
                <div class="dp-section-label" style="margin-bottom:4px;">Deskripsi Kondisi</div>
                <p id="dpDeskripsi" class="dp-desc-text">{{ $activePayload['deskripsi'] }}</p>
            </div>

            {{-- INFO SHOWROOM --}}
            <div class="dp-showroom-box">
                <div>
                    <div style="font-size:14.5px;font-weight:900;">
                        <a href="{{ route('penjual.profil', $row->id_user) }}" class="dp-showroom-name">
                            {{ $penjualNama }}
                        </a>
                        @if (optional($row->user)->is_verified)
                            <span style="margin-left:6px;padding:2px 8px;border-radius:999px;background:#16a34a;color:#ffffff;font-size:11px;font-weight:800;">
                                <i class="fa fa-check-circle"></i> Terverifikasi
                            </span>
                        @endif
                    </div>
                    <div class="dp-showroom-addr">
                        <i class="fa fa-map-marker" style="color:#dc2626;"></i> {{ $penjualAlamat }}
                    </div>
                </div>
                <a href="{{ route('penjual.profil', $row->id_user) }}" class="dp-showroom-btn">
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
            <details class="dp-janji-wrap">
                <summary>
                    <i class="fa fa-calendar-check-o"></i> Buat Janji Cek Unit di Showroom (Disarankan sebelum bayar)
                </summary>
                <form id="dpJanjiForm" class="dp-janji-form" action="{{ $activePayload['janji_url'] }}" method="POST">
                    @csrf
                    <div class="dp-janji-field">
                        <label class="dp-janji-label" for="dpTanggalCek">Tanggal Cek</label>
                        <input id="dpTanggalCek" class="dp-janji-input" type="date" name="tanggal_cek" min="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="dp-janji-field">
                        <label class="dp-janji-label" for="dpJamCek">Jam</label>
                        <input id="dpJamCek" class="dp-janji-input" type="time" name="jam_cek" value="10:00" required>
                    </div>
                    <div class="dp-janji-field dp-janji-field--full">
                        <label class="dp-janji-label" for="dpLokasiCek">Lokasi Cek</label>
                        <input id="dpLokasiCek" class="dp-janji-input" type="text" name="lokasi_cek" value="{{ $penjualNama }} — {{ $penjualAlamat }}" required>
                    </div>
                    <div class="dp-janji-field dp-janji-field--full">
                        <input class="dp-janji-input" type="text" name="catatan" placeholder="Catatan tambahan (opsional)" aria-label="Catatan tambahan (opsional)">
                    </div>
                    <div class="dp-janji-field dp-janji-field--full">
                        <button type="submit" class="dp-janji-submit">Kirim Permintaan Janji Cek</button>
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
                    <select name="alasan" required style="padding:7px 10px;border:1.5px solid rgba(255,255,255,0.15);border-radius:8px;font-size:12.5px;background:rgba(255,255,255,0.05);color:inherit;">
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
        controls.dampingFactor = 0.07;
        controls.enablePan = false;
        controls.autoRotate = true;
        controls.autoRotateSpeed = 1.8;
        controls.minDistance = 1.2;
        controls.maxDistance = 6.5;
        controls.target.set(0, 0.55, 0);

        const btnAutoRotate = document.getElementById('btn3dAutoRotate');
        if (btnAutoRotate) {
            btnAutoRotate.addEventListener('click', () => {
                controls.autoRotate = !controls.autoRotate;
                btnAutoRotate.textContent = controls.autoRotate ? 'Jeda Putar' : 'Putar 360°';
            });
        }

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

    // Animasi halus saat ganti foto utama + efek spotlight & zoom interaktif di stage foto
    const dpStage = document.querySelector('.dp-stage');
    if (dpStage) {
        dpStage.addEventListener('pointermove', function (e) {
            if (e.pointerType === 'touch') return;
            const rect = dpStage.getBoundingClientRect();
            const x = ((e.clientX - rect.left) / rect.width) * 100;
            const y = ((e.clientY - rect.top) / rect.height) * 100;
            dpStage.style.setProperty('--mx', x.toFixed(2) + '%');
            dpStage.style.setProperty('--my', y.toFixed(2) + '%');
            dpStage.classList.add('is-hovering');
        });
        dpStage.addEventListener('pointerleave', function () {
            dpStage.classList.remove('is-hovering');
            dpStage.style.setProperty('--mx', '50%');
            dpStage.style.setProperty('--my', '50%');
        });
    }

    function switchMainPhoto(nextSrc) {
        const mainImg = document.getElementById('dpMainImg');
        if (!mainImg || !nextSrc || mainImg.getAttribute('src') === nextSrc) return;
        mainImg.classList.add('is-switching');
        window.setTimeout(function () {
            mainImg.src = nextSrc;
            mainImg.classList.remove('is-switching');
        }, 140);
    }

    // Thumbnail click binding
    function bindThumbnails() {
        document.querySelectorAll('#dpThumbs .dp-thumb').forEach((el) => {
            el.addEventListener('click', function () {
                switchMainPhoto(this.getAttribute('data-img'));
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
            switchMainPhoto(activeUnit.photos[0]);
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
