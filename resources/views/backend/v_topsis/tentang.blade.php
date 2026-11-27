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

    .topsis-about-page {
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
        margin-bottom: 24px;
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
    }

    .btn-action-primary {
        background: var(--red);
        color: #fff !important;
        padding: 10px 18px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        transition: all 0.2s;
        border: none;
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
        padding: 10px 18px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        transition: all 0.2s;
    }

    .btn-action-secondary:hover {
        background: var(--bg-light);
        border-color: #cbd5e1;
    }

    /* Hero Banner */
    .hero-banner {
        background: linear-gradient(135deg, #181818 0%, #2a2a2a 100%);
        border-radius: 20px;
        padding: 30px 32px;
        color: #ffffff;
        margin-bottom: 26px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .hero-banner::after {
        content: '';
        position: absolute;
        top: -40px;
        right: -40px;
        width: 220px;
        height: 220px;
        background: radial-gradient(circle, rgba(215, 25, 32, 0.25) 0%, rgba(215, 25, 32, 0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .hero-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(215, 25, 32, 0.2);
        color: #ff6b6b;
        border: 1px solid rgba(215, 25, 32, 0.35);
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 800;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        margin-bottom: 12px;
    }

    .hero-banner h2 {
        font-size: 24px;
        font-weight: 800;
        margin: 0 0 10px;
        line-height: 1.35;
        color: #ffffff;
    }

    .hero-banner p {
        font-size: 14px;
        color: #cbd5e1;
        line-height: 1.65;
        margin: 0;
        max-width: 820px;
    }

    /* Grid Sections */
    .section-card {
        background: #ffffff;
        border: 1px solid var(--line);
        border-radius: 18px;
        padding: 24px 26px;
        margin-bottom: 24px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.02);
    }

    .section-head {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
        padding-bottom: 14px;
        border-bottom: 1px solid #f1f5f9;
    }

    .section-head-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }

    .icon-red { background: var(--red-soft); color: var(--red); }
    .icon-blue { background: var(--blue-soft); color: var(--blue-text); }
    .icon-green { background: var(--green-soft); color: var(--green-text); }
    .icon-amber { background: var(--amber-soft); color: var(--amber-text); }

    .section-head h3 {
        margin: 0;
        font-size: 17px;
        font-weight: 800;
        color: var(--dark);
    }

    .section-head span {
        font-size: 12.5px;
        color: var(--muted);
        display: block;
        margin-top: 2px;
    }

    /* Highlights 4 Grid */
    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 16px;
    }

    .feature-box {
        background: var(--bg-light);
        border: 1px solid var(--line);
        border-radius: 14px;
        padding: 18px 20px;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .feature-box:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(0,0,0,0.04);
    }

    .feature-box-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #ffffff;
        border: 1px solid var(--line);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        margin-bottom: 12px;
    }

    .feature-box h4 {
        margin: 0 0 6px;
        font-size: 15px;
        font-weight: 700;
        color: var(--dark);
    }

    .feature-box p {
        margin: 0;
        font-size: 12.5px;
        color: var(--muted);
        line-height: 1.55;
    }

    /* Kriteria Badges & Cards */
    .criteria-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 16px;
        margin-bottom: 20px;
    }

    .criteria-card {
        border: 1px solid var(--line);
        border-radius: 14px;
        padding: 18px 20px;
        background: #ffffff;
        position: relative;
    }

    .criteria-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .criteria-code {
        font-size: 14px;
        font-weight: 800;
        color: var(--red);
        background: var(--red-soft);
        padding: 4px 10px;
        border-radius: 6px;
    }

    .criteria-badge {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        padding: 4px 9px;
        border-radius: 999px;
    }

    .badge-benefit { background: var(--green-soft); color: var(--green-text); }
    .badge-cost { background: var(--amber-soft); color: var(--amber-text); }

    .criteria-name {
        margin: 0 0 4px;
        font-size: 16px;
        font-weight: 800;
        color: var(--dark);
    }

    .criteria-desc {
        font-size: 12.5px;
        color: var(--muted);
        line-height: 1.5;
        margin: 0 0 12px;
    }

    .criteria-weight-bar {
        background: #f1f5f9;
        height: 7px;
        border-radius: 999px;
        overflow: hidden;
        margin-bottom: 8px;
    }

    .criteria-weight-fill {
        background: var(--red);
        height: 100%;
        border-radius: 999px;
    }

    .criteria-weight-label {
        display: flex;
        justify-content: space-between;
        font-size: 11.5px;
        font-weight: 700;
        color: var(--muted);
    }

    /* Tables */
    .table-custom-wrap {
        border: 1px solid var(--line);
        border-radius: 12px;
        overflow: hidden;
        margin-top: 14px;
    }

    .table-custom {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        margin: 0;
    }

    .table-custom thead th {
        background: var(--bg-light);
        padding: 12px 16px;
        font-weight: 700;
        color: var(--dark);
        border-bottom: 1px solid var(--line);
        text-align: left;
    }

    .table-custom tbody td {
        padding: 12px 16px;
        border-bottom: 1px solid var(--line);
        color: #334155;
    }

    .table-custom tbody tr:last-child td {
        border-bottom: none;
    }

    .table-custom tbody tr:hover td {
        background: #fafafa;
    }

    .score-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: var(--dark);
        color: #ffffff;
        font-weight: 800;
        font-size: 12px;
    }

    /* Steps / Algoritma */
    .step-item {
        display: flex;
        gap: 18px;
        margin-bottom: 24px;
    }

    .step-item:last-child {
        margin-bottom: 0;
    }

    .step-number {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: var(--red);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 14px;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(215, 25, 32, 0.25);
    }

    .step-content {
        flex: 1;
        background: var(--bg-light);
        border: 1px solid var(--line);
        border-radius: 14px;
        padding: 18px 20px;
    }

    .step-content h4 {
        margin: 0 0 6px;
        font-size: 15.5px;
        font-weight: 800;
        color: var(--dark);
    }

    .step-content p {
        margin: 0 0 10px;
        font-size: 13px;
        color: var(--muted);
        line-height: 1.6;
    }

    .formula-box {
        background: #ffffff;
        border: 1px solid var(--line);
        border-left: 4px solid var(--red);
        border-radius: 8px;
        padding: 10px 14px;
        font-family: 'Consolas', 'Menlo', monospace;
        font-size: 13px;
        color: #0f172a;
        margin-top: 8px;
        display: inline-block;
    }

    /* Workflow CTA */
    .cta-card {
        background: var(--bg-light);
        border: 1px dashed #cbd5e1;
        border-radius: 16px;
        padding: 24px;
        text-align: center;
        margin-top: 10px;
    }

    .cta-card h4 {
        margin: 0 0 6px;
        font-size: 17px;
        font-weight: 800;
        color: var(--dark);
    }

    .cta-card p {
        margin: 0 0 16px;
        font-size: 13px;
        color: var(--muted);
    }
</style>

<div class="topsis-about-page">
    {{-- Page Header --}}
    <div class="page-header-custom">
        <div class="page-title-wrap">
            <div class="page-icon">
                <i class="fas fa-circle-info"></i>
            </div>
            <div class="page-title">
                <h1>Tentang SPK Metode TOPSIS</h1>
                <p>Panduan Konseptual, Formula Matematis & Pembobotan Kriteria Pemilihan Motor Bekas</p>
            </div>
        </div>

        <div class="header-actions">
            <a href="{{ route('backend.topsis.downloadExcel') }}" class="btn-action-secondary">
                <i class="fas fa-file-excel" style="color: #10b981;"></i> Unduh Template Excel
            </a>
            <a href="{{ route('backend.topsis.index') }}" class="btn-action-primary">
                <i class="fas fa-chart-line"></i> Buka Analisis TOPSIS
            </a>
        </div>
    </div>

    {{-- Hero Banner --}}
    <div class="hero-banner">
        <span class="hero-tag">
            <i class="fas fa-brain"></i> Decision Support System (DSS)
        </span>
        <h2>Sistem Pendukung Keputusan Pemilihan Motor Bekas SIMORA</h2>
        <p>
            Metode <strong>TOPSIS (Technique for Order Preference by Similarity to Ideal Solution)</strong> adalah salah satu metode pengambilan keputusan multikriteria (MCDM/MADM) yang pertama kali dikembangkan oleh <strong>Yoon & Hwang (1981)</strong>. Metode ini dirancang untuk memilih alternatif terbaik berdasarkan jarak terdekat ke <strong>Solusi Ideal Positif ($A^+$)</strong> dan jarak terjauh ke <strong>Solusi Ideal Negatif ($A^-$)</strong>.
        </p>
    </div>

    {{-- 4 Keunggulan Utama --}}
    <div class="section-card">
        <div class="section-head">
            <div class="section-head-icon icon-red">
                <i class="fas fa-star"></i>
            </div>
            <div>
                <h3>Keunggulan Metode TOPSIS</h3>
                <span>Mengapa metode TOPSIS ideal diterapkan untuk rekomendasi motor bekas</span>
            </div>
        </div>

        <div class="features-grid">
            <div class="feature-box">
                <div class="feature-box-icon" style="color: #2563eb;">
                    <i class="fas fa-lightbulb"></i>
                </div>
                <h4>Konsep Logis & Rasional</h4>
                <p>Alternatif yang dipilih memiliki nilai terdekat dengan solusi terbaik dan paling menjauhi solusi terburuk.</p>
            </div>

            <div class="feature-box">
                <div class="feature-box-icon" style="color: #16a34a;">
                    <i class="fas fa-scale-balanced"></i>
                </div>
                <h4>Mendukung Benefit & Cost</h4>
                <p>Mampu mengintegrasikan kriteria yang menguntungkan (Benefit) dan kriteria pengeluaran (Cost) secara seimbang.</p>
            </div>

            <div class="feature-box">
                <div class="feature-box-icon" style="color: #d97706;">
                    <i class="fas fa-bolt"></i>
                </div>
                <h4>Komputasi Efisien</h4>
                <p>Proses perhitungan matriks berbasis vektor cepat sehingga dapat memproses puluhan data motor seketika.</p>
            </div>

            <div class="feature-box">
                <div class="feature-box-icon" style="color: #7c3aed;">
                    <i class="fas fa-ranking-star"></i>
                </div>
                <h4>Peringkat Akurat</h4>
                <p>Output berupa nilai preferensi $V_i$ dari 0 hingga 1 yang menghasilkan urutan ranking motor secara objektif.</p>
            </div>
        </div>
    </div>

    {{-- Kriteria & Pembobotan --}}
    <div class="section-card">
        <div class="section-head">
            <div class="section-head-icon icon-blue">
                <i class="fas fa-sliders"></i>
            </div>
            <div>
                <h3>Kriteria Penilaian & Bobot Preferensi</h3>
                <span>Komposisi 4 kriteria utama dalam mengevaluasi unit motor bekas di SIMORA</span>
            </div>
        </div>

        <div class="criteria-grid">
            @foreach($kriteria as $item)
                <div class="criteria-card">
                    <div class="criteria-card-top">
                        <span class="criteria-code">{{ $item['kode'] }}</span>
                        <span class="criteria-badge {{ $item['atribut'] === 'benefit' ? 'badge-benefit' : 'badge-cost' }}">
                            {{ strtoupper($item['atribut']) }}
                        </span>
                    </div>

                    <h4 class="criteria-name">{{ $item['nama'] }}</h4>
                    <p class="criteria-desc">{{ $item['deskripsi'] }}</p>

                    <div class="criteria-weight-bar">
                        <div class="criteria-weight-fill" style="width: {{ $item['persentase'] }};"></div>
                    </div>
                    <div class="criteria-weight-label">
                        <span>Bobot: {{ $item['bobot'] }}</span>
                        <span>{{ $item['persentase'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Tabel Subkriteria --}}
        <div style="margin-top: 26px;">
            <h4 style="margin: 0 0 10px; font-size: 15px; font-weight: 700; color: var(--dark);">
                <i class="fas fa-table" style="color: var(--red); margin-right: 6px;"></i> Skala Konversi Nilai Subkriteria (1 s/d 4)
            </h4>
            <p style="font-size: 13px; color: var(--muted); margin: 0 0 14px;">
                Setiap data riil motor dari file Excel akan dikonversi ke nilai skala 1 s/d 4 secara otomatis oleh sistem sebelum dihitung.
            </p>

            <div class="table-custom-wrap">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th style="width: 80px;">Kriteria</th>
                            <th>Parameter Kriteria</th>
                            <th>Nilai / Kondisi Input Excel</th>
                            <th style="width: 100px; text-align: center;">Skor Bobot</th>
                            <th>Keterangan Kategori</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kriteria as $k)
                            @foreach($k['subkriteria'] as $subIdx => $sub)
                                <tr>
                                    @if($subIdx === 0)
                                        <td rowspan="{{ count($k['subkriteria']) }}" style="font-weight: 800; color: var(--red); vertical-align: top; background: #fafafa;">
                                            {{ $k['kode'] }}
                                        </td>
                                        <td rowspan="{{ count($k['subkriteria']) }}" style="font-weight: 700; color: var(--dark); vertical-align: top; background: #fafafa;">
                                            {{ $k['nama'] }}<br>
                                            <span style="font-size: 11px; font-weight: normal; color: var(--muted);">
                                                {{ strtoupper($k['atribut']) }} ({{ $k['persentase'] }})
                                            </span>
                                        </td>
                                    @endif
                                    <td><strong>{{ $sub['rentang'] }}</strong></td>
                                    <td style="text-align: center;">
                                        <span class="score-badge">{{ $sub['nilai'] }}</span>
                                    </td>
                                    <td style="color: var(--muted);">{{ $sub['keterangan'] }}</td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- 6 Tahapan Matematis TOPSIS --}}
    <div class="section-card">
        <div class="section-head">
            <div class="section-head-icon icon-green">
                <i class="fas fa-calculator"></i>
            </div>
            <div>
                <h3>Tahapan & Rumus Matematis TOPSIS</h3>
                <span>6 Langkah algoritma perhitungan yang dijalankan secara otomatis oleh sistem SIMORA</span>
            </div>
        </div>

        <div class="steps-flow">
            {{-- Step 1 --}}
            <div class="step-item">
                <div class="step-number">1</div>
                <div class="step-content">
                    <h4>Membentuk Matriks Keputusan ($X$)</h4>
                    <p>
                        Menyusun data alternatif motor ($m$) dan kriteria penilaian ($n$) ke dalam matriks keputusan $X_{m \times n}$, di mana setiap elemen $x_{ij}$ merupakan skor alternatif motor ke-$i$ pada kriteria ke-$j$.
                    </p>
                    <div class="formula-box">
                        X = [ x<sub>ij</sub> ] &nbsp;(untuk i = 1, 2, ..., m dan j = 1, 2, ..., n)
                    </div>
                </div>
            </div>

            {{-- Step 2 --}}
            <div class="step-item">
                <div class="step-number">2</div>
                <div class="step-content">
                    <h4>Normalisasi Matriks Keputusan ($R$)</h4>
                    <p>
                        Melakukan normalisasi matriks $X$ menggunakan metode Euclidean length agar semua dimensi skala kriteria seragam (berada di antara 0 dan 1).
                    </p>
                    <div class="formula-box">
                        r<sub>ij</sub> = x<sub>ij</sub> / &radic;(&sum;<sub>i=1</sub><sup>m</sup> x<sub>ij</sub><sup>2</sup>)
                    </div>
                </div>
            </div>

            {{-- Step 3 --}}
            <div class="step-item">
                <div class="step-number">3</div>
                <div class="step-content">
                    <h4>Normalisasi Terbobot ($Y$)</h4>
                    <p>
                        Mengalikan setiap elemen matriks normalisasi $r_{ij}$ dengan bobot masing-masing kriteria ($w_j$) untuk menghasilkan matriks keputusan ternormalisasi terbobot $Y$.
                    </p>
                    <div class="formula-box">
                        y<sub>ij</sub> = w<sub>j</sub> &times; r<sub>ij</sub>
                    </div>
                </div>
            </div>

            {{-- Step 4 --}}
            <div class="step-item">
                <div class="step-number">4</div>
                <div class="step-content">
                    <h4>Menentukan Solusi Ideal Positif ($A^+$) dan Solusi Ideal Negatif ($A^-$)</h4>
                    <p>
                        Mencari nilai terbaik dan terburuk untuk setiap kolom kriteria $j$:
                    </p>
                    <ul style="margin: 0; padding-left: 20px; font-size: 13px; color: var(--muted); line-height: 1.6;">
                        <li><strong>Kriteria Benefit:</strong> $A^+ = \max(y_{ij})$ &nbsp;dan&nbsp; $A^- = \min(y_{ij})$</li>
                        <li><strong>Kriteria Cost:</strong> $A^+ = \min(y_{ij})$ &nbsp;dan&nbsp; $A^- = \max(y_{ij})$</li>
                    </ul>
                </div>
            </div>

            {{-- Step 5 --}}
            <div class="step-item">
                <div class="step-number">5</div>
                <div class="step-content">
                    <h4>Menghitung Jarak Solusi Ideal ($D_i^+$ dan $D_i^-$)</h4>
                    <p>
                        Menghitung jarak pemisah (Euclidean Distance) setiap alternatif motor ke Solusi Ideal Positif ($D_i^+$) dan ke Solusi Ideal Negatif ($D_i^-$).
                    </p>
                    <div class="formula-box">
                        D<sub>i</sub><sup>+</sup> = &radic;(&sum;<sub>j=1</sub><sup>n</sup> (y<sub>ij</sub> - y<sub>j</sub><sup>+</sup>)<sup>2</sup>)
                        &nbsp;&nbsp;|&nbsp;&nbsp;
                        D<sub>i</sub><sup>-</sup> = &radic;(&sum;<sub>j=1</sub><sup>n</sup> (y<sub>ij</sub> - y<sub>j</sub><sup>-</sup>)<sup>2</sup>)
                    </div>
                </div>
            </div>

            {{-- Step 6 --}}
            <div class="step-item">
                <div class="step-number">6</div>
                <div class="step-content">
                    <h4>Menghitung Nilai Preferensi / Kedekatan Relatif ($V_i$) & Perankingan</h4>
                    <p>
                        Menghitung nilai kedekatan relatif setiap alternatif motor terhadap solusi ideal. Nilai $V_i$ berada dalam rentang $0 \le V_i \le 1$. Nilai $V_i$ yang lebih tinggi menunjukkan bahwa motor tersebut lebih mendekati solusi ideal terbaik dan menjauhi solusi terburuk.
                    </p>
                    <div class="formula-box">
                        V<sub>i</sub> = D<sub>i</sub><sup>-</sup> / ( D<sub>i</sub><sup>-</sup> + D<sub>i</sub><sup>+</sup> )
                    </div>
                </div>
            </div>
        </div>

        {{-- CTA Box --}}
        <div class="cta-card">
            <h4>Siap Menjalankan Analisis TOPSIS?</h4>
            <p>Unggah file Excel data motor Anda untuk menghitung matriks keputusan dan menampilkan ranking rekomendasi motor terbaik secara instan.</p>
            <div style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
                <a href="{{ route('backend.topsis.downloadExcel') }}" class="btn-action-secondary">
                    <i class="fas fa-download"></i> Unduh Template Excel
                </a>
                <a href="{{ route('backend.topsis.index') }}" class="btn-action-primary">
                    <i class="fas fa-play"></i> Mulai Analisis TOPSIS Sekarang
                </a>
            </div>
        </div>
    </div>
</div>

@endsection
