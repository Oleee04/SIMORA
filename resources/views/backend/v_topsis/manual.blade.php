@extends('backend.v_layouts.app')

@section('content')

<style>
    :root {
        --red: #d71920;
        --red-dark: #b9151b;
        --red-soft: #fff3f3;
        --dark: #181818;
        --text: #2b2b2b;
        --muted: #64748b;
        --line: #e2e8f0;
        --white: #ffffff;
        --bg-light: #f8fafc;
        --green-soft: #edf9f1;
        --green-text: #14834b;
        --blue-soft: #eff6ff;
        --blue-text: #1d4ed8;
        --amber-soft: #fffbeb;
        --amber-text: #b45309;
    }

    .topsis-manual-page {
        background: #ffffff;
        min-height: 100vh;
        padding: 24px 28px 40px;
    }

    /* Page Header */
    .page-header-custom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .page-title-wrap {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .page-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: var(--red-soft);
        color: var(--red);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .page-title h1 {
        margin: 0 0 4px;
        font-size: 22px;
        font-weight: 800;
        color: var(--dark);
    }

    .page-title p {
        margin: 0;
        font-size: 13.5px;
        color: var(--muted);
    }

    .header-actions {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
    }

    .btn-action-primary {
        background: var(--red);
        color: #fff !important;
        padding: 9px 16px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        transition: all 0.2s;
        border: none;
        cursor: pointer;
    }

    .btn-action-primary:hover {
        background: var(--red-dark);
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(215, 25, 32, 0.25);
    }

    .btn-action-secondary {
        background: var(--white);
        color: var(--dark) !important;
        border: 1px solid var(--line);
        padding: 9px 16px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        transition: all 0.2s;
        cursor: pointer;
    }

    .btn-action-secondary:hover {
        background: var(--bg-light);
        border-color: #cbd5e1;
    }

    .btn-action-success {
        background: #10b981;
        color: #fff !important;
        border: none;
        padding: 9px 16px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        transition: all 0.2s;
        cursor: pointer;
    }

    .btn-action-success:hover {
        background: #059669;
        transform: translateY(-1px);
    }

    /* Criteria Bar */
    .criteria-strip {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 12px;
        margin-bottom: 22px;
    }

    .criteria-pill {
        background: var(--bg-light);
        border: 1px solid var(--line);
        border-radius: 12px;
        padding: 12px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .criteria-pill-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .criteria-pill-code {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: var(--white);
        border: 1px solid var(--line);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 12px;
        color: var(--red);
    }

    .criteria-pill-name {
        font-size: 13px;
        font-weight: 700;
        color: var(--dark);
        margin: 0;
    }

    .criteria-pill-type {
        font-size: 11px;
        color: var(--muted);
    }

    .criteria-pill-weight {
        font-size: 12.5px;
        font-weight: 800;
        color: var(--dark);
        background: var(--white);
        border: 1px solid var(--line);
        padding: 4px 8px;
        border-radius: 6px;
    }

    /* Main Form Card */
    .main-form-card {
        background: #ffffff;
        border: 1px solid var(--line);
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.02);
    }

    .card-header-flex {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
        flex-wrap: wrap;
    }

    .card-header-flex h3 {
        margin: 0 0 4px;
        font-size: 17px;
        font-weight: 800;
        color: var(--dark);
    }

    .card-header-flex p {
        margin: 0;
        font-size: 13px;
        color: var(--muted);
    }

    /* Table Inputs */
    .table-input-wrap {
        border: 1px solid var(--line);
        border-radius: 12px;
        overflow-x: auto;
        margin-bottom: 18px;
    }

    .table-input {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        min-width: 820px;
    }

    .table-input thead th {
        background: #f8fafc;
        padding: 12px 14px;
        font-weight: 700;
        color: var(--dark);
        border-bottom: 1px solid var(--line);
        text-align: left;
        white-space: nowrap;
    }

    .table-input tbody td {
        padding: 10px 14px;
        border-bottom: 1px solid var(--line);
        vertical-align: middle;
    }

    .table-input tbody tr:last-child td {
        border-bottom: none;
    }

    .table-input tbody tr:hover {
        background: #fbfcfe;
    }

    .input-control {
        width: 100%;
        height: 38px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 6px 10px;
        font-size: 13px;
        color: var(--dark);
        background: #ffffff;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .input-control:focus {
        border-color: var(--red);
        outline: none;
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.1);
    }

    .alt-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: var(--bg-light);
        border: 1px solid var(--line);
        font-weight: 800;
        font-size: 12px;
        color: var(--dark);
    }

    .btn-row-del {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        border: 1px solid #fee2e2;
        background: #fff5f5;
        color: #ef4444;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-row-del:hover {
        background: #ef4444;
        color: #ffffff;
        border-color: #ef4444;
    }

    .table-actions-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        padding-top: 8px;
    }

    /* Result Section */
    .result-section {
        margin-top: 30px;
        border-top: 2px dashed #e2e8f0;
        padding-top: 30px;
    }

    .result-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .result-head h2 {
        margin: 0 0 4px;
        font-size: 20px;
        font-weight: 800;
        color: var(--dark);
    }

    .result-head p {
        margin: 0;
        font-size: 13px;
        color: var(--muted);
    }

    /* Rank Card */
    .ranking-card {
        background: #ffffff;
        border: 1px solid var(--line);
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 24px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.03);
    }

    .ranking-card-head {
        background: #f8fafc;
        padding: 16px 20px;
        border-bottom: 1px solid var(--line);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .ranking-card-head h4 {
        margin: 0;
        font-size: 16px;
        font-weight: 800;
        color: var(--dark);
    }

    .rank-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
    }

    .rank-table thead th {
        background: #ffffff;
        padding: 12px 18px;
        font-weight: 700;
        color: var(--muted);
        border-bottom: 1px solid var(--line);
        text-align: left;
    }

    .rank-table tbody td {
        padding: 14px 18px;
        border-bottom: 1px solid var(--line);
        vertical-align: middle;
    }

    .rank-table tbody tr:last-child td {
        border-bottom: none;
    }

    .rank-table tbody tr.rank-1 {
        background: #fffdf5;
    }

    .rank-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        font-weight: 800;
        font-size: 13px;
    }

    .rank-badge-1 { background: #fef08a; color: #854d0e; border: 2px solid #facc15; box-shadow: 0 2px 6px rgba(250, 204, 21, 0.3); }
    .rank-badge-2 { background: #f1f5f9; color: #475569; border: 2px solid #cbd5e1; }
    .rank-badge-3 { background: #fed7aa; color: #9a3412; border: 2px solid #fb923c; }
    .rank-badge-n { background: #f8fafc; color: #64748b; border: 1px solid var(--line); }

    .pref-value {
        font-family: 'Consolas', monospace;
        font-weight: 800;
        font-size: 14px;
        color: var(--dark);
    }

    /* Accordion / Matrix detail */
    .matrix-tabs {
        display: flex;
        gap: 8px;
        margin-bottom: 16px;
        flex-wrap: wrap;
    }

    .matrix-tab-btn {
        background: var(--bg-light);
        border: 1px solid var(--line);
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 700;
        color: var(--muted);
        cursor: pointer;
        transition: all 0.2s;
    }

    .matrix-tab-btn.active {
        background: var(--dark);
        color: #ffffff;
        border-color: var(--dark);
    }

    .matrix-content-panel {
        display: none;
    }

    .matrix-content-panel.active {
        display: block;
    }
</style>

<div class="topsis-manual-page">
    {{-- Header --}}
    <div class="page-header-custom">
        <div class="page-title-wrap">
            <div class="page-icon">
                <i class="fas fa-calculator"></i>
            </div>
            <div class="page-title">
                <h1>Hitung Manual SPK TOPSIS</h1>
                <p>Input alternatif unit motor secara interaktif, bandingkan kriteria, dan hitung ranking secara real-time</p>
            </div>
        </div>

        <div class="header-actions">
            <button type="button" class="btn-action-secondary" id="btnLoadShowroomMotors" title="Muat unit motor dari katalog produk showroom">
                <i class="fas fa-motorcycle" style="color: var(--red);"></i> Muat dari Stok Motor SIMORA
            </button>
            <a href="{{ route('backend.topsis.tentang') }}" class="btn-action-secondary">
                <i class="fas fa-book-open"></i> Panduan Teori
            </a>
            @if($hasil)
                <form action="{{ route('backend.topsis.resetManual') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-action-secondary" onclick="return confirm('Reset form dan hasil perhitungan manual?')">
                        <i class="fas fa-rotate-left"></i> Reset Perhitungan
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- Alert Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px; margin-bottom: 20px;">
            <i class="fas fa-check-circle" style="margin-right: 8px;"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 12px; margin-bottom: 20px;">
            <i class="fas fa-exclamation-triangle" style="margin-right: 8px;"></i> {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 12px; margin-bottom: 20px;">
            <strong style="display: block; margin-bottom: 6px;"><i class="fas fa-times-circle"></i> Periksa kembali data input berikut:</strong>
            <ul style="margin: 0; padding-left: 20px; font-size: 13px;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Kriteria Strip --}}
    <div class="criteria-strip">
        <div class="criteria-pill">
            <div class="criteria-pill-left">
                <div class="criteria-pill-code">C1</div>
                <div>
                    <h5 class="criteria-pill-name">Tahun Pembuatan</h5>
                    <span class="criteria-pill-type">Benefit (Semakin baru &uarr;)</span>
                </div>
            </div>
            <span class="criteria-pill-weight">20%</span>
        </div>

        <div class="criteria-pill">
            <div class="criteria-pill-left">
                <div class="criteria-pill-code">C2</div>
                <div>
                    <h5 class="criteria-pill-name">Kondisi Fisik & Mesin</h5>
                    <span class="criteria-pill-type">Benefit (Semakin baik &uarr;)</span>
                </div>
            </div>
            <span class="criteria-pill-weight">30%</span>
        </div>

        <div class="criteria-pill">
            <div class="criteria-pill-left">
                <div class="criteria-pill-code">C3</div>
                <div>
                    <h5 class="criteria-pill-name">Harga Unit (Rp)</h5>
                    <span class="criteria-pill-type" style="color: #b45309;">Cost (Lebih hemat &darr;)</span>
                </div>
            </div>
            <span class="criteria-pill-weight">40%</span>
        </div>

        <div class="criteria-pill">
            <div class="criteria-pill-left">
                <div class="criteria-pill-code">C4</div>
                <div>
                    <h5 class="criteria-pill-name">Kapasitas Mesin</h5>
                    <span class="criteria-pill-type">Benefit (Performa &uarr;)</span>
                </div>
            </div>
            <span class="criteria-pill-weight">10%</span>
        </div>
    </div>

    {{-- Form Input Manual --}}
    <form action="{{ route('backend.topsis.prosesManual') }}" method="POST" id="manualTopsisForm">
        @csrf

        <div class="main-form-card">
            <div class="card-header-flex">
                <div>
                    <h3>Form Input Alternatif Motor</h3>
                    <p>Masukkan minimal 2 unit motor untuk dibandingkan menggunakan algoritma TOPSIS.</p>
                </div>
                <div style="display: flex; gap: 8px;">
                    <button type="button" class="btn-action-secondary" id="btnAddRow">
                        <i class="fas fa-plus"></i> Tambah Baris Motor
                    </button>
                </div>
            </div>

            <div class="table-input-wrap">
                <table class="table-input" id="tableAlternatif">
                    <thead>
                        <tr>
                            <th style="width: 55px; text-align: center;">Kode</th>
                            <th style="min-width: 250px;">Pilih Motor Alternatif</th>
                            <th style="width: 120px;">Tahun (C1)</th>
                            <th style="width: 170px;">Kondisi (C2)</th>
                            <th style="width: 190px;">Harga Rp (C3)</th>
                            <th style="width: 130px;">Mesin CC (C4)</th>
                            <th style="width: 50px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="alternatifTbody">
                        @php
                            $defaultRows = old('alternatif', $inputTerakhir);
                            if (empty($defaultRows)) {
                                if ($produkDatabase->count() >= 2) {
                                    $defaultRows = $produkDatabase->take(4)->values()->toArray();
                                } else {
                                    $defaultRows = [
                                        ['nama_motor' => 'Honda Vario 125 CBS ISS', 'tahun' => 2022, 'kondisi' => 'Sangat Baik', 'harga' => 16800000, 'kapasitas' => 125],
                                        ['nama_motor' => 'Yamaha NMAX 155 Connected ABS', 'tahun' => 2023, 'kondisi' => 'Sangat Baik', 'harga' => 27200000, 'kapasitas' => 155],
                                        ['nama_motor' => 'Honda Scoopy Prestige Smartkey', 'tahun' => 2022, 'kondisi' => 'Sangat Baik', 'harga' => 18200000, 'kapasitas' => 110],
                                        ['nama_motor' => 'Yamaha Aerox 155 Connected', 'tahun' => 2023, 'kondisi' => 'Sangat Baik', 'harga' => 24500000, 'kapasitas' => 155],
                                    ];
                                }
                            }
                        @endphp

                        @foreach($defaultRows as $i => $row)
                            @php
                                $currentNama = $row['nama_motor'] ?? '';
                                $isKnown = $produkDatabase->contains('nama_motor', $currentNama);
                            @endphp
                            <tr class="alternatif-row" data-index="{{ $i }}">
                                <td style="text-align: center;">
                                    <span class="alt-badge row-code">A{{ $i + 1 }}</span>
                                </td>
                                <td>
                                    <div class="motor-select-wrap">
                                        <select name="alternatif[{{ $i }}][nama_motor]" class="input-control select-motor-choice" required>
                                            <option value="">-- Pilih Motor dari Stok --</option>
                                            @foreach($produkDatabase as $prod)
                                                @php
                                                    $isSelected = ($currentNama === $prod['nama_motor']);
                                                @endphp
                                                <option value="{{ $prod['nama_motor'] }}"
                                                    data-id="{{ $prod['id_produk'] }}"
                                                    data-tahun="{{ $prod['tahun'] }}"
                                                    data-kondisi="{{ $prod['kondisi'] }}"
                                                    data-harga="{{ (int)$prod['harga'] }}"
                                                    data-kapasitas="{{ $prod['kapasitas'] }}"
                                                    {{ $isSelected ? 'selected' : '' }}
                                                >
                                                    {{ $prod['nama_motor'] }} ({{ $prod['tahun'] }}) - Rp {{ number_format($prod['harga'], 0, ',', '.') }}
                                                </option>
                                            @endforeach
                                            <option value="__custom__" {{ (!empty($currentNama) && !$isKnown) ? 'selected' : '' }}>
                                                + Ketik Motor Baru Lainnya...
                                            </option>
                                        </select>
                                        <input type="text"
                                            name="alternatif[{{ $i }}][nama_motor_custom]"
                                            class="input-control input-motor-custom"
                                            placeholder="Ketik nama motor alternatif..."
                                            value="{{ (!empty($currentNama) && !$isKnown) ? $currentNama : '' }}"
                                            style="{{ (!empty($currentNama) && !$isKnown) ? 'margin-top: 6px;' : 'display: none; margin-top: 6px;' }}"
                                        >
                                    </div>
                                </td>
                                <td>
                                    <input type="number" name="alternatif[{{ $i }}][tahun]" class="input-control" placeholder="Tahun" min="2000" max="2030" value="{{ $row['tahun'] ?? '' }}" required>
                                </td>
                                <td>
                                    <select name="alternatif[{{ $i }}][kondisi]" class="input-control" required>
                                        <option value="">Pilih Kondisi</option>
                                        <option value="Sangat Baik" {{ (strtolower($row['kondisi'] ?? '') === 'sangat baik') ? 'selected' : '' }}>Sangat Baik (Skor 4)</option>
                                        <option value="Baik" {{ (strtolower($row['kondisi'] ?? '') === 'baik') ? 'selected' : '' }}>Baik (Skor 3)</option>
                                        <option value="Cukup" {{ (strtolower($row['kondisi'] ?? '') === 'cukup') ? 'selected' : '' }}>Cukup (Skor 2)</option>
                                        <option value="Perlu Perhatian" {{ (strtolower($row['kondisi'] ?? '') === 'perlu perhatian') ? 'selected' : '' }}>Perlu Perhatian (Skor 1)</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="number" name="alternatif[{{ $i }}][harga]" class="input-control" placeholder="Nominal Harga" min="1000000" step="50000" value="{{ (int)($row['harga'] ?? '') }}" required>
                                </td>
                                <td>
                                    <input type="number" name="alternatif[{{ $i }}][kapasitas]" class="input-control" placeholder="CC" min="50" max="1000" value="{{ $row['kapasitas'] ?? '' }}" required>
                                </td>
                                <td style="text-align: center;">
                                    <button type="button" class="btn-row-del" title="Hapus Baris Ini">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="table-actions-bottom">
                <span style="font-size: 13px; color: var(--muted);">
                    <i class="fas fa-info-circle"></i> Nilai harga dan kriteria lainnya akan otomatis dinormalisasi dan dihitung bobotnya.
                </span>
                <div style="display: flex; gap: 10px;">
                    <button type="button" class="btn-action-secondary" id="btnAddRowBottom">
                        <i class="fas fa-plus"></i> Tambah Baris
                    </button>
                    <button type="submit" class="btn-action-primary" style="padding: 11px 24px; font-size: 14px;">
                        <i class="fas fa-calculator"></i> Hitung TOPSIS Sekarang
                    </button>
                </div>
            </div>
        </div>
    </form>

    {{-- HASIL PERHITUNGAN TOPSIS (JIKA SUDAH DIHITUNG) --}}
    @if($hasil)
        <div class="result-section" id="hasilPerhitungan">
            <div class="result-head">
                <div>
                    <h2><i class="fas fa-trophy" style="color: #eab308; margin-right: 8px;"></i> Hasil Analisis & Ranking Rekomendasi TOPSIS</h2>
                    <p>Perhitungan selesai berdasarkan {{ count($hasil['ranking'] ?? []) }} alternatif motor dengan metode TOPSIS</p>
                </div>
                <div style="display: flex; gap: 8px;">
                    <a href="{{ route('backend.topsis.downloadExcel') }}" class="btn-action-success">
                        <i class="fas fa-file-excel"></i> Export Hasil ke Excel
                    </a>
                </div>
            </div>

            {{-- Ranking Card Utama --}}
            <div class="ranking-card">
                <div class="ranking-card-head">
                    <h4>Tabel Peringkat Rekomendasi Motor Terbaik</h4>
                    <span style="font-size: 12.5px; color: var(--muted);">Diurutkan berdasarkan Nilai Preferensi ($V_i$) tertinggi</span>
                </div>

                <div style="overflow-x: auto;">
                    <table class="rank-table">
                        <thead>
                            <tr>
                                <th style="width: 80px; text-align: center;">Ranking</th>
                                <th style="width: 90px;">Kode</th>
                                <th>Nama Motor</th>
                                <th style="width: 140px; text-align: right;">Jarak Ideal Positif (D+)</th>
                                <th style="width: 140px; text-align: right;">Jarak Ideal Negatif (D-)</th>
                                <th style="width: 170px; text-align: center;">Nilai Preferensi (V)</th>
                                <th style="width: 180px; text-align: center;">Status Rekomendasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($hasil['ranking'] as $r)
                                <tr class="{{ $r['ranking'] === 1 ? 'rank-1' : '' }}">
                                    <td style="text-align: center;">
                                        @if($r['ranking'] === 1)
                                            <span class="rank-badge rank-badge-1" title="Juara 1"><i class="fas fa-crown"></i> 1</span>
                                        @elseif($r['ranking'] === 2)
                                            <span class="rank-badge rank-badge-2">2</span>
                                        @elseif($r['ranking'] === 3)
                                            <span class="rank-badge rank-badge-3">3</span>
                                        @else
                                            <span class="rank-badge rank-badge-n">{{ $r['ranking'] }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="alt-badge">{{ $r['kode_alternatif'] }}</span>
                                    </td>
                                    <td>
                                        <strong style="color: var(--dark); font-size: 14px;">{{ $r['nama_motor'] }}</strong>
                                        @if($r['ranking'] === 1)
                                            <span style="margin-left: 6px; font-size: 11px; font-weight: 800; background: #fef08a; color: #854d0e; padding: 2px 8px; border-radius: 999px;">
                                                REKOMENDASI UTAMA
                                            </span>
                                        @endif
                                    </td>
                                    <td style="text-align: right; font-family: monospace; color: #64748b;">
                                        {{ number_format($r['D_plus'], 4) }}
                                    </td>
                                    <td style="text-align: right; font-family: monospace; color: #64748b;">
                                        {{ number_format($r['D_minus'], 4) }}
                                    </td>
                                    <td style="text-align: center;">
                                        <span class="pref-value" style="color: {{ $r['ranking'] === 1 ? '#b9151b' : 'var(--dark)' }};">
                                            {{ number_format($r['nilai_preferensi'], 4) }}
                                        </span>
                                    </td>
                                    <td style="text-align: center;">
                                        @if($r['ranking'] === 1)
                                            <span style="background: #eaf7ef; color: #15803d; font-weight: 800; padding: 5px 12px; border-radius: 999px; font-size: 12px; border: 1px solid #bbf7d0;">
                                                Sangat Direkomendasikan
                                            </span>
                                        @elseif($r['ranking'] <= 3)
                                            <span style="background: #eff6ff; color: #1d4ed8; font-weight: 700; padding: 5px 12px; border-radius: 999px; font-size: 12px; border: 1px solid #bfdbfe;">
                                                Direkomendasikan
                                            </span>
                                        @else
                                            <span style="background: #f8fafc; color: #64748b; font-weight: 600; padding: 5px 12px; border-radius: 999px; font-size: 12px; border: 1px solid #e2e8f0;">
                                                Alternatif Cadangan
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Detail Tab Matriks Matematis --}}
            <div class="main-form-card" style="margin-top: 24px;">
                <div class="card-header-flex">
                    <div>
                        <h3>Detail Tahapan Matriks Perhitungan</h3>
                        <p>Telusuri langkah demi langkah matematis algoritma TOPSIS yang terbentuk dari data di atas.</p>
                    </div>
                </div>

                <div class="matrix-tabs">
                    <button type="button" class="matrix-tab-btn active" data-tab="matriksX">1. Matriks Keputusan (X)</button>
                    <button type="button" class="matrix-tab-btn" data-tab="matriksR">2. Normalisasi (R)</button>
                    <button type="button" class="matrix-tab-btn" data-tab="matriksY">3. Terbobot (Y)</button>
                    <button type="button" class="matrix-tab-btn" data-tab="matriksA">4. Solusi Ideal (A+ / A-)</button>
                    <button type="button" class="matrix-tab-btn" data-tab="matriksD">5. Jarak Solusi (D+ / D-)</button>
                </div>

                {{-- Panel 1: Matriks Keputusan X --}}
                <div class="matrix-content-panel active" id="tab-matriksX">
                    <div class="table-input-wrap">
                        <table class="table-input">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Motor</th>
                                    <th>Tahun Asli</th>
                                    <th>Kondisi Asli</th>
                                    <th>Harga Asli</th>
                                    <th>CC Asli</th>
                                    <th style="background:#fef2f2; color:var(--red);">C1 (Tahun)</th>
                                    <th style="background:#fef2f2; color:var(--red);">C2 (Kondisi)</th>
                                    <th style="background:#fef2f2; color:var(--red);">C3 (Harga)</th>
                                    <th style="background:#fef2f2; color:var(--red);">C4 (CC)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($hasil['matriksKeputusan'] as $m)
                                    <tr>
                                        <td><span class="alt-badge">{{ $m['kode_alternatif'] }}</span></td>
                                        <td><strong>{{ $m['nama_motor'] }}</strong></td>
                                        <td>{{ $m['tahun_asli'] }}</td>
                                        <td>{{ $m['kondisi_asli'] }}</td>
                                        <td>Rp {{ number_format($m['harga_asli'], 0, ',', '.') }}</td>
                                        <td>{{ $m['kapasitas_asli'] }} CC</td>
                                        <td style="font-weight:800; text-align:center;">{{ $m['C1'] }}</td>
                                        <td style="font-weight:800; text-align:center;">{{ $m['C2'] }}</td>
                                        <td style="font-weight:800; text-align:center;">{{ $m['C3'] }}</td>
                                        <td style="font-weight:800; text-align:center;">{{ $m['C4'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Panel 2: Normalisasi R --}}
                <div class="matrix-content-panel" id="tab-matriksR">
                    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:12px 16px; margin-bottom:14px; font-size:13px; color:var(--dark);">
                        <strong>Nilai Pembagi (&radic;&sum;x<sup>2</sup>):</strong>
                        C1: <code>{{ number_format($hasil['pembagi']['C1'] ?? 0, 4) }}</code> &bull;
                        C2: <code>{{ number_format($hasil['pembagi']['C2'] ?? 0, 4) }}</code> &bull;
                        C3: <code>{{ number_format($hasil['pembagi']['C3'] ?? 0, 4) }}</code> &bull;
                        C4: <code>{{ number_format($hasil['pembagi']['C4'] ?? 0, 4) }}</code>
                    </div>
                    <div class="table-input-wrap">
                        <table class="table-input">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Motor</th>
                                    <th>r1 (C1)</th>
                                    <th>r2 (C2)</th>
                                    <th>r3 (C3)</th>
                                    <th>r4 (C4)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($hasil['normalisasiR'] as $r)
                                    <tr>
                                        <td><span class="alt-badge">{{ $r['kode_alternatif'] }}</span></td>
                                        <td><strong>{{ $r['nama_motor'] }}</strong></td>
                                        <td style="font-family:monospace;">{{ number_format($r['C1'], 4) }}</td>
                                        <td style="font-family:monospace;">{{ number_format($r['C2'], 4) }}</td>
                                        <td style="font-family:monospace;">{{ number_format($r['C3'], 4) }}</td>
                                        <td style="font-family:monospace;">{{ number_format($r['C4'], 4) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Panel 3: Terbobot Y --}}
                <div class="matrix-content-panel" id="tab-matriksY">
                    <div class="table-input-wrap">
                        <table class="table-input">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Motor</th>
                                    <th>y1 (w=0.2)</th>
                                    <th>y2 (w=0.3)</th>
                                    <th>y3 (w=0.4)</th>
                                    <th>y4 (w=0.1)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($hasil['normalisasiY'] as $y)
                                    <tr>
                                        <td><span class="alt-badge">{{ $y['kode_alternatif'] }}</span></td>
                                        <td><strong>{{ $y['nama_motor'] }}</strong></td>
                                        <td style="font-family:monospace;">{{ number_format($y['C1'], 4) }}</td>
                                        <td style="font-family:monospace;">{{ number_format($y['C2'], 4) }}</td>
                                        <td style="font-family:monospace;">{{ number_format($y['C3'], 4) }}</td>
                                        <td style="font-family:monospace;">{{ number_format($y['C4'], 4) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Panel 4: Solusi Ideal A+ & A- --}}
                <div class="matrix-content-panel" id="tab-matriksA">
                    <div class="table-input-wrap">
                        <table class="table-input">
                            <thead>
                                <tr>
                                    <th>Solusi Ideal</th>
                                    <th>C1 (Benefit)</th>
                                    <th>C2 (Benefit)</th>
                                    <th>C3 (Cost)</th>
                                    <th>C4 (Benefit)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong style="color:#15803d;"><i class="fas fa-plus-circle"></i> Ideal Positif (A+)</strong></td>
                                    <td style="font-family:monospace; font-weight:700;">{{ number_format($hasil['idealPositif']['C1'] ?? 0, 4) }}</td>
                                    <td style="font-family:monospace; font-weight:700;">{{ number_format($hasil['idealPositif']['C2'] ?? 0, 4) }}</td>
                                    <td style="font-family:monospace; font-weight:700;">{{ number_format($hasil['idealPositif']['C3'] ?? 0, 4) }}</td>
                                    <td style="font-family:monospace; font-weight:700;">{{ number_format($hasil['idealPositif']['C4'] ?? 0, 4) }}</td>
                                </tr>
                                <tr>
                                    <td><strong style="color:#b9151b;"><i class="fas fa-minus-circle"></i> Ideal Negatif (A-)</strong></td>
                                    <td style="font-family:monospace; font-weight:700;">{{ number_format($hasil['idealNegatif']['C1'] ?? 0, 4) }}</td>
                                    <td style="font-family:monospace; font-weight:700;">{{ number_format($hasil['idealNegatif']['C2'] ?? 0, 4) }}</td>
                                    <td style="font-family:monospace; font-weight:700;">{{ number_format($hasil['idealNegatif']['C3'] ?? 0, 4) }}</td>
                                    <td style="font-family:monospace; font-weight:700;">{{ number_format($hasil['idealNegatif']['C4'] ?? 0, 4) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Panel 5: Jarak D+ & D- --}}
                <div class="matrix-content-panel" id="tab-matriksD">
                    <div class="table-input-wrap">
                        <table class="table-input">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Motor</th>
                                    <th>Jarak ke Ideal Positif (D+)</th>
                                    <th>Jarak ke Ideal Negatif (D-)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($hasil['jarakIdeal'] as $d)
                                    <tr>
                                        <td><span class="alt-badge">{{ $d['kode_alternatif'] }}</span></td>
                                        <td><strong>{{ $d['nama_motor'] }}</strong></td>
                                        <td style="font-family:monospace; color:#15803d; font-weight:700;">{{ number_format($d['D_plus'], 4) }}</td>
                                        <td style="font-family:monospace; color:#b9151b; font-weight:700;">{{ number_format($d['D_minus'], 4) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

{{-- Data Produk JSON untuk Fitur "Muat dari Stok Motor SIMORA" --}}
<script>
    const SHOWROOM_MOTORS = @json($produkDatabase);

    document.addEventListener('DOMContentLoaded', function () {
        const tbody = document.getElementById('alternatifTbody');

        // Fungsi Membangun Pilihan Dropdown Motor
        function buildMotorOptions(selectedNama = '') {
            let html = '<option value="">-- Pilih Motor dari Stok --</option>';
            let found = false;
            SHOWROOM_MOTORS.forEach(prod => {
                const isSel = (prod.nama_motor === selectedNama);
                if (isSel) found = true;
                const formatHarga = new Intl.NumberFormat('id-ID').format(prod.harga);
                html += `<option value="${prod.nama_motor}" 
                            data-id="${prod.id_produk}" 
                            data-tahun="${prod.tahun}" 
                            data-kondisi="${prod.kondisi}" 
                            data-harga="${prod.harga}" 
                            data-kapasitas="${prod.kapasitas}"
                            ${isSel ? 'selected' : ''}>
                            ${prod.nama_motor} (${prod.tahun}) - Rp ${formatHarga}
                         </option>`;
            });
            const isCustom = (selectedNama && !found);
            html += `<option value="__custom__" ${isCustom ? 'selected' : ''}>+ Ketik Motor Baru Lainnya...</option>`;
            return html;
        }

        // Handler Auto-Fill ketika pilihan motor dipilih
        function handleMotorSelectChange(selectEl, row) {
            const customInput = row.querySelector('.input-motor-custom');
            if (selectEl.value === '__custom__') {
                if (customInput) {
                    customInput.style.display = 'block';
                    customInput.focus();
                }
                return;
            } else {
                if (customInput) {
                    customInput.style.display = 'none';
                    customInput.value = '';
                }
            }

            const opt = selectEl.options[selectEl.selectedIndex];
            if (!opt || !selectEl.value) return;

            const tahun = opt.dataset.tahun;
            const kondisi = opt.dataset.kondisi;
            const harga = opt.dataset.harga;
            const kapasitas = opt.dataset.kapasitas;

            const tahunInput = row.querySelector('input[name*="[tahun]"]');
            const kondisiSelect = row.querySelector('select[name*="[kondisi]"]');
            const hargaInput = row.querySelector('input[name*="[harga]"]');
            const kapasitasInput = row.querySelector('input[name*="[kapasitas]"]');

            if (tahun && tahunInput) tahunInput.value = tahun;
            if (kondisi && kondisiSelect) {
                for (let o of kondisiSelect.options) {
                    if (o.value.toLowerCase() === kondisi.toLowerCase()) {
                        o.selected = true;
                        break;
                    }
                }
            }
            if (harga && hargaInput) hargaInput.value = harga;
            if (kapasitas && kapasitasInput) kapasitasInput.value = kapasitas;
        }

        // Fungsi Update Penomoran Kode A1, A2, A3...
        function updateRowIndexes() {
            const rows = tbody.querySelectorAll('.alternatif-row');
            rows.forEach((row, idx) => {
                row.dataset.index = idx;
                const badge = row.querySelector('.row-code');
                if (badge) badge.textContent = 'A' + (idx + 1);

                // Update input names
                row.querySelectorAll('input, select').forEach(input => {
                    const name = input.getAttribute('name');
                    if (name) {
                        input.setAttribute('name', name.replace(/alternatif\[\d+\]/, 'alternatif[' + idx + ']'));
                    }
                });
            });
        }

        // Fungsi Tambah Baris Baru
        function addNewRow(data = {}) {
            const count = tbody.querySelectorAll('.alternatif-row').length;
            const tr = document.createElement('tr');
            tr.className = 'alternatif-row';
            tr.dataset.index = count;

            const nama = data.nama_motor || '';
            const tahun = data.tahun || '';
            const kondisi = data.kondisi || '';
            const harga = data.harga || '';
            const kapasitas = data.kapasitas || '';

            tr.innerHTML = `
                <td style="text-align: center;">
                    <span class="alt-badge row-code">A${count + 1}</span>
                </td>
                <td>
                    <div class="motor-select-wrap">
                        <select name="alternatif[${count}][nama_motor]" class="input-control select-motor-choice" required>
                            ${buildMotorOptions(nama)}
                        </select>
                        <input type="text" 
                            name="alternatif[${count}][nama_motor_custom]" 
                            class="input-control input-motor-custom" 
                            placeholder="Ketik nama motor alternatif..." 
                            value="${(nama && !SHOWROOM_MOTORS.some(p => p.nama_motor === nama)) ? nama : ''}"
                            style="${(nama && !SHOWROOM_MOTORS.some(p => p.nama_motor === nama)) ? 'margin-top: 6px;' : 'display: none; margin-top: 6px;'}"
                        >
                    </div>
                </td>
                <td>
                    <input type="number" name="alternatif[${count}][tahun]" class="input-control" placeholder="Tahun" min="2000" max="2030" value="${tahun}" required>
                </td>
                <td>
                    <select name="alternatif[${count}][kondisi]" class="input-control" required>
                        <option value="">Pilih Kondisi</option>
                        <option value="Sangat Baik" ${kondisi.toLowerCase() === 'sangat baik' ? 'selected' : ''}>Sangat Baik (Skor 4)</option>
                        <option value="Baik" ${kondisi.toLowerCase() === 'baik' ? 'selected' : ''}>Baik (Skor 3)</option>
                        <option value="Cukup" ${kondisi.toLowerCase() === 'cukup' ? 'selected' : ''}>Cukup (Skor 2)</option>
                        <option value="Perlu Perhatian" ${kondisi.toLowerCase() === 'perlu perhatian' ? 'selected' : ''}>Perlu Perhatian (Skor 1)</option>
                    </select>
                </td>
                <td>
                    <input type="number" name="alternatif[${count}][harga]" class="input-control" placeholder="Nominal Harga" min="1000000" step="50000" value="${harga}" required>
                </td>
                <td>
                    <input type="number" name="alternatif[${count}][kapasitas]" class="input-control" placeholder="CC" min="50" max="1000" value="${kapasitas}" required>
                </td>
                <td style="text-align: center;">
                    <button type="button" class="btn-row-del" title="Hapus Baris Ini">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </td>
            `;

            tbody.appendChild(tr);
            attachRowEvent(tr);
        }

        function attachRowEvent(row) {
            const delBtn = row.querySelector('.btn-row-del');
            if (delBtn) {
                delBtn.addEventListener('click', function () {
                    const totalRows = tbody.querySelectorAll('.alternatif-row').length;
                    if (totalRows <= 2) {
                        alert('Minimal harus ada 2 baris alternatif motor untuk perbandingan TOPSIS.');
                        return;
                    }
                    row.remove();
                    updateRowIndexes();
                });
            }

            const selectMotor = row.querySelector('.select-motor-choice');
            if (selectMotor) {
                selectMotor.addEventListener('change', function () {
                    handleMotorSelectChange(this, row);
                });
            }
        }

        // Attach event ke baris awal
        tbody.querySelectorAll('.alternatif-row').forEach(attachRowEvent);

        // Event Tombol Tambah Baris
        ['btnAddRow', 'btnAddRowBottom'].forEach(id => {
            const btn = document.getElementById(id);
            if (btn) {
                btn.addEventListener('click', function () {
                    addNewRow();
                });
            }
        });

        // Event Muat Data dari Showroom Database
        const btnLoad = document.getElementById('btnLoadShowroomMotors');
        if (btnLoad) {
            btnLoad.addEventListener('click', function () {
                if (!SHOWROOM_MOTORS || SHOWROOM_MOTORS.length === 0) {
                    alert('Tidak ada unit motor di database produk.');
                    return;
                }
                if (confirm('Muat ' + SHOWROOM_MOTORS.length + ' unit motor dari katalog produk SIMORA ke tabel input?')) {
                    tbody.innerHTML = '';
                    SHOWROOM_MOTORS.forEach(m => addNewRow(m));
                    updateRowIndexes();
                }
            });
        }

        // Tab Switcher Detail Matriks
        const tabBtns = document.querySelectorAll('.matrix-tab-btn');
        tabBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                tabBtns.forEach(b => b.classList.remove('active'));
                document.querySelectorAll('.matrix-content-panel').forEach(p => p.classList.remove('active'));

                this.classList.add('active');
                const targetTab = this.dataset.tab;
                const panel = document.getElementById('tab-' + targetTab);
                if (panel) panel.classList.add('active');
            });
        });

        // Auto Scroll ke Hasil jika baru selesai hitung
        @if(session('success') && $hasil)
            const hasilEl = document.getElementById('hasilPerhitungan');
            if (hasilEl) {
                hasilEl.scrollIntoView({ behavior: 'smooth' });
            }
        @endif
    });
</script>

@endsection
