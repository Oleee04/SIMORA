@extends('backend.v_layouts.app')

@section('content')

<style>
    :root {
        --red: #d71920;
        --red-dark: #b9151b;
        --red-soft: #fff3f3;
        --dark: #181818;
        --text: #2b2b2b;
        --muted: #7b7f87;
        --line: #ececec;
        --white: #ffffff;
        --green-soft: #edf9f1;
        --green-text: #14834b;
    }

    .topsis-page {
        background: #ffffff;
        min-height: 100vh;
        padding: 20px 22px 30px;
    }

    /* HEADER */
    .page-header-custom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
    }

    .page-title-wrap {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .page-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background: var(--red-soft);
        color: var(--red);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .page-title h1 {
        margin: 0 0 3px;
        font-size: 22px;
        font-weight: 700;
        color: var(--dark);
    }

    .page-title p {
        margin: 0;
        font-size: 13px;
        color: var(--muted);
    }

    .brand-pill {
        background: var(--white);
        border: 1px solid var(--line);
        border-radius: 999px;
        padding: 8px 14px;
        font-size: 13px;
        font-weight: 700;
        color: var(--dark);
    }

    .brand-pill span {
        color: var(--red);
    }

    /* TOOLBAR */
    .toolbar-card {
        background: var(--white);
        border: 1px solid var(--line);
        border-radius: 16px;
        padding: 16px;
        margin-bottom: 14px;
    }

    .toolbar-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 10px;
    }

    .file-input-row {
        display: grid;
        grid-template-columns: 1fr auto auto;
        gap: 10px;
        align-items: center;
    }

    .form-control {
        height: 40px;
        border-radius: 10px;
        border: 1px solid #dddddd;
        font-size: 13px;
    }

    .form-control:focus {
        border-color: var(--red);
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.08);
    }

    .btn-red {
        height: 40px;
        padding: 0 16px;
        border: none;
        border-radius: 10px;
        background: var(--red);
        color: #fff;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-red:hover {
        background: var(--red-dark);
        color: #fff;
    }

    .btn-download-excel {
        height: 40px;
        padding: 0 16px;
        border: 1px solid #16a34a;
        border-radius: 10px;
        background: #ffffff;
        color: #16a34a;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn-download-excel:hover {
        background: #f0fdf4;
        color: #15803d;
        text-decoration: none;
    }

    .source-note {
        margin-top: 9px;
        font-size: 12px;
        color: var(--muted);
    }

    .source-note strong {
        color: var(--dark);
    }

    /* STATUS */
    .status-line {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 16px;
    }

    .status-pill {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 999px;
        padding: 7px 11px;
        font-size: 12px;
        color: var(--muted);
    }

    .status-pill strong {
        color: var(--dark);
        font-weight: 700;
    }

    /* MAIN TAB */
    .main-tabs {
        display: flex;
        gap: 20px;
        border-bottom: 1px solid var(--line);
        margin-bottom: 16px;
    }

    .main-tabs .nav-link {
        border: none;
        background: transparent;
        color: var(--muted);
        font-size: 14px;
        font-weight: 700;
        padding: 10px 0 12px;
        border-radius: 0;
        position: relative;
    }

    .main-tabs .nav-link.active {
        color: var(--red);
        background: transparent;
    }

    .main-tabs .nav-link.active::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: -1px;
        width: 100%;
        height: 3px;
        background: var(--red);
        border-radius: 999px;
    }

    /* CARD */
    .content-card {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 16px;
    }

    .content-card-header {
        padding: 15px 18px 13px;
        border-bottom: 1px solid var(--line);
    }

    .content-card-header h5 {
        margin: 0 0 3px;
        font-size: 16px;
        font-weight: 700;
        color: var(--dark);
    }

    .content-card-header p {
        margin: 0;
        font-size: 12px;
        color: var(--muted);
    }

    .content-card-body {
        padding: 16px 18px 18px;
    }

    /* SUB TAB DATA AWAL */
    .sub-tabs {
        display: flex;
        gap: 8px;
        margin-bottom: 16px;
        flex-wrap: wrap;
    }

    .sub-tabs .nav-link {
        background: #fff;
        border: 1px solid var(--line);
        color: #666;
        border-radius: 10px;
        padding: 8px 13px;
        font-size: 13px;
        font-weight: 600;
    }

    .sub-tabs .nav-link.active {
        background: var(--red-soft);
        color: var(--red);
        border-color: #ffd5d7;
    }

    /* TABLE */
    .table-responsive {
        border: 1px solid var(--line);
        border-radius: 12px;
        overflow: hidden;
    }

    .table-clean {
        width: 100%;
        margin-bottom: 0;
        border-collapse: collapse;
        background: #fff;
    }

    .table-clean thead th {
        background: #fafafa;
        color: #6b7280;
        font-size: 12px;
        font-weight: 700;
        padding: 11px 10px;
        border-bottom: 1px solid var(--line);
        white-space: nowrap;
        vertical-align: middle;
    }

    .table-clean tbody td {
        color: var(--text);
        font-size: 13px;
        padding: 10px;
        border-bottom: 1px solid #f0f0f0;
        vertical-align: middle;
    }

    .table-clean tbody tr:last-child td {
        border-bottom: none;
    }

    .table-clean tbody tr:hover {
        background: #fffafa;
    }

    .badge-code {
        background: #f4f4f5;
        color: var(--dark);
        border-radius: 7px;
        padding: 4px 8px;
        font-size: 12px;
        font-weight: 700;
        display: inline-block;
    }

    .badge-benefit {
        background: var(--green-soft);
        color: var(--green-text);
        border-radius: 999px;
        padding: 5px 10px;
        font-size: 12px;
        font-weight: 700;
        display: inline-block;
    }

    .badge-cost {
        background: var(--red-soft);
        color: var(--red);
        border-radius: 999px;
        padding: 5px 10px;
        font-size: 12px;
        font-weight: 700;
        display: inline-block;
    }

    /* CALCULATION TAB */
    .calc-tabs {
        display: flex;
        gap: 8px;
        overflow-x: auto;
        padding-bottom: 12px;
        margin-bottom: 15px;
        border-bottom: 1px solid var(--line);
    }

    .calc-tabs .nav-link {
        background: #fff;
        border: 1px solid var(--line);
        color: #666;
        border-radius: 10px;
        padding: 8px 12px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .calc-tabs .nav-link.active {
        background: var(--red);
        border-color: var(--red);
        color: #fff;
    }

    .step-heading h5 {
        margin: 0 0 4px;
        font-size: 16px;
        font-weight: 700;
        color: var(--dark);
    }

    .step-heading p {
        margin: 0 0 14px;
        font-size: 13px;
        color: var(--muted);
        line-height: 1.5;
    }

    /* RESULT */
    .result-box {
        background: var(--red-soft);
        border: 1px solid #ffd5d7;
        border-radius: 12px;
        padding: 13px 15px;
        margin-top: 15px;
    }

    .result-box h6 {
        margin: 0 0 5px;
        color: var(--red);
        font-size: 14px;
        font-weight: 700;
    }

    .result-box p {
        margin: 0;
        font-size: 13px;
        color: var(--text);
        line-height: 1.6;
    }

    .ranking-one {
        background: #fff8f8;
        font-weight: 700;
    }

    .ranking-number {
        background: #f4f4f5;
        color: var(--dark);
        border-radius: 7px;
        padding: 4px 8px;
        font-size: 12px;
        font-weight: 700;
        display: inline-block;
    }

    .ranking-one .ranking-number {
        background: var(--red);
        color: #fff;
    }

    /* EMPTY */
    .empty-box {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 16px;
        padding: 24px;
        text-align: center;
    }

    .empty-box h5 {
        margin: 0 0 5px;
        font-size: 15px;
        font-weight: 700;
        color: var(--dark);
    }

    .empty-box p {
        margin: 0;
        font-size: 13px;
        color: var(--muted);
    }

    @media (max-width: 992px) {
        .file-input-row {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .topsis-page {
            padding: 16px 12px 24px;
        }

        .page-header-custom {
            flex-direction: column;
            align-items: flex-start;
        }

        .page-title h1 {
            font-size: 20px;
        }

        .main-tabs {
            overflow-x: auto;
        }

        .main-tabs .nav-link {
            white-space: nowrap;
        }
    }


    /* HASIL UPLOAD: tab utama tetap sejajar ke samping */
    .hasil-page .main-tabs {
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 22px;
        flex-wrap: nowrap;
        overflow-x: auto;
    }

    .hasil-page .main-tabs .nav-item {
        display: inline-flex;
        flex: 0 0 auto;
    }

    .hasil-page .main-tabs .nav-link {
        white-space: nowrap;
    }

    

</style>

<div class="container-fluid topsis-page hasil-page">

    @if (count($matriksKeputusan) === 0)

        <div class="empty-box">
            <h5>Data analisis belum tersedia</h5>
            <p>Silakan kembali ke halaman upload untuk memasukkan file Excel.</p>
            <a href="{{ route('backend.topsis.index') }}" class="btn-download-excel" style="margin-top: 10px; border-color:#d1d5db; color:#374151;">Kembali Upload</a>
        </div>

    @else

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 no-print">
            <div class="fw-bold" style="color:#111827;font-size:16px;">
                Hasil Analisis SPK TOPSIS ({{ count($matriksKeputusan) }} Alternatif)
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('backend.topsis.kriteria') }}" class="btn btn-sm btn-light border fw-bold" style="border-radius:10px;">
                    <i class="fas fa-sliders me-1"></i> Kriteria &amp; Bobot
                </a>
                <button type="button" onclick="window.print()" class="btn btn-sm btn-dark fw-bold" style="border-radius:10px;">
                    <i class="fas fa-print me-1"></i> Cetak Hasil
                </button>
                <a href="{{ route('backend.topsis.downloadExcel') }}" class="btn btn-sm btn-danger fw-bold" style="border-radius:10px;">
                    <i class="fas fa-file-excel me-1"></i> Export Excel
                </a>
            </div>
        </div>

        {{-- TAB UTAMA --}}
        <ul class="nav nav-pills main-tabs" id="mainTopsisTab" role="tablist">
            <li class="nav-item">
                <a class="nav-link " id="data-awal-tab" data-toggle="pill" href="#data-awal" role="tab">
                    Data Awal
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link active" id="perhitungan-tab" data-toggle="pill" href="#perhitungan" role="tab">
                    Perhitungan TOPSIS
                </a>
            </li>

        </ul>

        <div class="tab-content" id="mainTopsisTabContent">

            {{-- DATA AWAL --}}
            <div class="tab-pane fade " id="data-awal" role="tabpanel">
                <div class="content-card">
                    <div class="content-card-header">
                        <h5>Data Awal</h5>
                        <p>Data asli dan aturan subkriteria sebelum proses perhitungan TOPSIS.</p>
                    </div>

                    <div class="content-card-body">

                        {{-- SUB TAB DATA AWAL --}}
                        <ul class="nav nav-pills sub-tabs" id="dataAwalTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="data-asli-tab" data-toggle="pill" href="#data-asli" role="tab">
                                    Data Asli
                                </a>
                            </li>


                            <li class="nav-item">
                                <a class="nav-link" id="subkriteria-tab" data-toggle="pill" href="#subkriteria" role="tab">
                                    Subkriteria
                                </a>
                            </li>
                        </ul>

                        <div class="tab-content" id="dataAwalTabContent">

                            {{-- DATA ASLI --}}
                            <div class="tab-pane fade show active" id="data-asli" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table table-clean">
                                        <thead class="text-center">
                                            <tr>
                                                <th>No</th>
                                                <th>Alternatif</th>
                                                <th>Nama Motor</th>
                                                <th>Tahun</th>
                                                <th>Kondisi</th>
                                                <th>Harga</th>
                                                <th>Kapasitas Mesin</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($matriksKeputusan as $index => $data)
                                                <tr>
                                                    <td class="text-center">{{ $index + 1 }}</td>
                                                    <td class="text-center">
                                                        <span class="badge-code">{{ $data['kode_alternatif'] }}</span>
                                                    </td>
                                                    <td>{{ $data['nama_motor'] }}</td>
                                                    <td class="text-center">{{ $data['tahun_asli'] }}</td>
                                                    <td class="text-center">{{ $data['kondisi_asli'] }}</td>
                                                    <td class="text-right">
                                                        Rp {{ number_format((float) $data['harga_asli'], 0, ',', '.') }}
                                                    </td>
                                                    <td class="text-center">{{ $data['kapasitas_asli'] }} CC</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- SUBKRITERIA --}}
                            <div class="tab-pane fade" id="subkriteria" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table table-clean">
                                        <thead class="text-center">
                                            <tr>
                                                <th>Kriteria</th>
                                                <th>Subkriteria</th>
                                                <th>Nilai</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            {{-- TAHUN MOTOR --}}
                                            <tr>
                                                <td rowspan="4" class="align-middle text-center font-weight-bold">
                                                    Tahun Motor
                                                </td>
                                                <td class="text-center">&le; 2018</td>
                                                <td class="text-center"><span class="badge-code">1</span></td>
                                                <td class="text-center">Sangat Lama</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">2019</td>
                                                <td class="text-center"><span class="badge-code">2</span></td>
                                                <td class="text-center">Lama</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">2020 - 2021</td>
                                                <td class="text-center"><span class="badge-code">3</span></td>
                                                <td class="text-center">Baru</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">&ge; 2022</td>
                                                <td class="text-center"><span class="badge-code">4</span></td>
                                                <td class="text-center">Sangat Baru</td>
                                            </tr>

                                            {{-- KONDISI MOTOR --}}
                                            <tr>
                                                <td rowspan="4" class="align-middle text-center font-weight-bold">
                                                    Kondisi Motor
                                                </td>
                                                <td class="text-center">Perlu Perhatian</td>
                                                <td class="text-center"><span class="badge-code">1</span></td>
                                                <td class="text-center">Sangat Buruk</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">Cukup</td>
                                                <td class="text-center"><span class="badge-code">2</span></td>
                                                <td class="text-center">Kurang Baik</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">Baik</td>
                                                <td class="text-center"><span class="badge-code">3</span></td>
                                                <td class="text-center">Baik</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">Sangat Baik</td>
                                                <td class="text-center"><span class="badge-code">4</span></td>
                                                <td class="text-center">Sangat Baik</td>
                                            </tr>

                                            {{-- HARGA MOTOR --}}
                                            <tr>
                                                <td rowspan="4" class="align-middle text-center font-weight-bold">
                                                    Harga Motor
                                                </td>
                                                <td class="text-center">&le; Rp 9.000.000</td>
                                                <td class="text-center"><span class="badge-code">1</span></td>
                                                <td class="text-center">Sangat Murah</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">Rp 9.000.001 - Rp 14.000.000</td>
                                                <td class="text-center"><span class="badge-code">2</span></td>
                                                <td class="text-center">Murah</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">Rp 14.000.001 - Rp 19.000.000</td>
                                                <td class="text-center"><span class="badge-code">3</span></td>
                                                <td class="text-center">Mahal</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">&gt; Rp 19.000.000</td>
                                                <td class="text-center"><span class="badge-code">4</span></td>
                                                <td class="text-center">Sangat Mahal</td>
                                            </tr>

                                            {{-- KAPASITAS MESIN --}}
                                            <tr>
                                                <td rowspan="4" class="align-middle text-center font-weight-bold">
                                                    Kapasitas Mesin
                                                </td>
                                                <td class="text-center">&le; 110 CC</td>
                                                <td class="text-center"><span class="badge-code">1</span></td>
                                                <td class="text-center">Sangat Kecil</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">111 - 125 CC</td>
                                                <td class="text-center"><span class="badge-code">2</span></td>
                                                <td class="text-center">Kecil</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">126 - 155 CC</td>
                                                <td class="text-center"><span class="badge-code">3</span></td>
                                                <td class="text-center">Sedang</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">&ge; 156 CC</td>
                                                <td class="text-center"><span class="badge-code">4</span></td>
                                                <td class="text-center">Besar</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            {{-- PERHITUNGAN TOPSIS --}}
            <div class="tab-pane fade show active" id="perhitungan" role="tabpanel">
                <div class="content-card">
                    <div class="content-card-header">
                        <h5>Perhitungan TOPSIS</h5>
                        <p>Urutan proses TOPSIS mulai dari data alternatif, kriteria dan bobot, pembagi, normalisasi, solusi ideal, jarak, hingga ranking.</p>
                    </div>

                    <div class="content-card-body">

                        {{-- TAB STEP --}}
                        <ul class="nav nav-pills calc-tabs" id="calculationTopsisTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="step-konversi-tab" data-toggle="pill" href="#step-konversi" role="tab">
                                    1. Data Alternatif
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" id="kriteria-bobot-tab" data-toggle="pill" href="#kriteria-bobot" role="tab">
                                    2. Kriteria & Bobot
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" id="step-pembagi-tab" data-toggle="pill" href="#step-pembagi" role="tab">
                                    3. Pembagi
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" id="step-r-tab" data-toggle="pill" href="#step-r" role="tab">
                                    4. Normalisasi R
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" id="step-y-tab" data-toggle="pill" href="#step-y" role="tab">
                                    5. Terbobot Y
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" id="step-ideal-tab" data-toggle="pill" href="#step-ideal" role="tab">
                                    6. Solusi Ideal
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" id="step-jarak-tab" data-toggle="pill" href="#step-jarak" role="tab">
                                    7. Jarak
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" id="step-ranking-tab" data-toggle="pill" href="#step-ranking" role="tab">
                                    8. Ranking
                                </a>
                            </li>
                        </ul>

                        <div class="tab-content" id="calculationTopsisTabContent">

                            {{-- STEP 1 --}}
                            <div class="tab-pane fade show active" id="step-konversi" role="tabpanel">
                                <div class="step-heading">
                                    <h5>Data Alternatif</h5>
                                    <p>Data motor yang telah dikonversi menjadi nilai C1 sampai C4 berdasarkan subkriteria.</p>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-clean">
                                        <thead class="text-center">
                                            <tr>
                                                <th>No</th>
                                                <th>Alternatif</th>
                                                <th>Nama Motor</th>
                                                @foreach ($kriteria as $kode => $item)
                                                    <th>{{ $kode }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($matriksKeputusan as $index => $data)
                                                <tr>
                                                    <td class="text-center">{{ $index + 1 }}</td>
                                                    <td class="text-center">
                                                        <span class="badge-code">{{ $data['kode_alternatif'] }}</span>
                                                    </td>
                                                    <td>{{ $data['nama_motor'] }}</td>
                                                    @foreach ($kriteria as $kode => $item)
                                                        <td class="text-center">{{ $data[$kode] }}</td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- STEP 2 --}}
                            <div class="tab-pane fade" id="kriteria-bobot" role="tabpanel">
                                <div class="step-heading">
                                    <h5>Kriteria dan Bobot</h5>
                                    <p>Daftar kriteria, bobot, dan atribut yang digunakan dalam proses perhitungan TOPSIS.</p>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-clean">
                                        <thead class="text-center">
                                            <tr>
                                                <th>Kode</th>
                                                <th>Nama Kriteria</th>
                                                <th>Bobot</th>
                                                <th>Atribut</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($kriteria as $kode => $item)
                                                <tr>
                                                    <td class="text-center">
                                                        <span class="badge-code">{{ $kode }}</span>
                                                    </td>
                                                    <td>{{ $item['nama'] }}</td>
                                                    <td class="text-center">{{ $item['bobot'] }}</td>
                                                    <td class="text-center">
                                                        @if ($item['atribut'] === 'benefit')
                                                            <span class="badge-benefit">Benefit</span>
                                                        @else
                                                            <span class="badge-cost">Cost</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- STEP 3 --}}
                            <div class="tab-pane fade" id="step-pembagi" role="tabpanel">
                                <div class="step-heading">
                                    <h5>Pembagi Normalisasi</h5>
                                    <p>Pembagi normalisasi diperoleh dari akar jumlah kuadrat nilai pada setiap kriteria.</p>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-clean text-center">
                                        <thead>
                                            <tr>
                                                @foreach ($kriteria as $kode => $item)
                                                    <th>{{ $kode }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <tr>
                                                @foreach ($kriteria as $kode => $item)
                                                    <td>{{ number_format($pembagi[$kode], 4, ',', '.') }}</td>
                                                @endforeach
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- STEP 3 --}}
                            <div class="tab-pane fade" id="step-r" role="tabpanel">
                                <div class="step-heading">
                                    <h5>Matriks Normalisasi R</h5>
                                    <p>Nilai alternatif dibagi dengan pembagi normalisasi pada kriteria yang sama.</p>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-clean">
                                        <thead class="text-center">
                                            <tr>
                                                <th>No</th>
                                                <th>Alternatif</th>
                                                @foreach ($kriteria as $kode => $item)
                                                    <th>R{{ $kode }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($normalisasiR as $index => $data)
                                                <tr>
                                                    <td class="text-center">{{ $index + 1 }}</td>
                                                    <td class="text-center">
                                                        <span class="badge-code">{{ $data['kode_alternatif'] }}</span>
                                                    </td>
                                                    @foreach ($kriteria as $kode => $item)
                                                        <td class="text-center">{{ number_format($data[$kode], 4, ',', '.') }}</td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- STEP 4 --}}
                            <div class="tab-pane fade" id="step-y" role="tabpanel">
                                <div class="step-heading">
                                    <h5>Matriks Normalisasi Terbobot Y</h5>
                                    <p>Matriks normalisasi dikalikan dengan bobot masing-masing kriteria.</p>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-clean">
                                        <thead class="text-center">
                                            <tr>
                                                <th>No</th>
                                                <th>Alternatif</th>
                                                @foreach ($kriteria as $kode => $item)
                                                    <th>Y{{ $kode }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($normalisasiY as $index => $data)
                                                <tr>
                                                    <td class="text-center">{{ $index + 1 }}</td>
                                                    <td class="text-center">
                                                        <span class="badge-code">{{ $data['kode_alternatif'] }}</span>
                                                    </td>
                                                    @foreach ($kriteria as $kode => $item)
                                                        <td class="text-center">{{ number_format($data[$kode], 4, ',', '.') }}</td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- STEP 5 --}}
                            <div class="tab-pane fade" id="step-ideal" role="tabpanel">
                                <div class="step-heading">
                                    <h5>Solusi Ideal Positif dan Negatif</h5>
                                    <p>Nilai A+ dan A- ditentukan berdasarkan atribut benefit atau cost.</p>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-clean text-center">
                                        <thead>
                                            <tr>
                                                <th>Keterangan</th>
                                                @foreach ($kriteria as $kode => $item)
                                                    <th>{{ $kode }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <tr>
                                                <td><span class="badge-cost">A+</span></td>
                                                @foreach ($kriteria as $kode => $item)
                                                    <td>{{ number_format($idealPositif[$kode], 4, ',', '.') }}</td>
                                                @endforeach
                                            </tr>

                                            <tr>
                                                <td><span class="badge-code">A-</span></td>
                                                @foreach ($kriteria as $kode => $item)
                                                    <td>{{ number_format($idealNegatif[$kode], 4, ',', '.') }}</td>
                                                @endforeach
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- STEP 6 --}}
                            <div class="tab-pane fade" id="step-jarak" role="tabpanel">
                                <div class="step-heading">
                                    <h5>Jarak Solusi Ideal D+ dan D-</h5>
                                    <p>Menghitung jarak setiap alternatif terhadap solusi ideal positif dan negatif.</p>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-clean">
                                        <thead class="text-center">
                                            <tr>
                                                <th>No</th>
                                                <th>Alternatif</th>
                                                <th>D+</th>
                                                <th>D-</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($jarakIdeal as $index => $data)
                                                <tr>
                                                    <td class="text-center">{{ $index + 1 }}</td>
                                                    <td class="text-center">
                                                        <span class="badge-code">{{ $data['kode_alternatif'] }}</span>
                                                    </td>
                                                    <td class="text-center">{{ number_format($data['D_plus'], 4, ',', '.') }}</td>
                                                    <td class="text-center">{{ number_format($data['D_minus'], 4, ',', '.') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- STEP 7 --}}
                            <div class="tab-pane fade" id="step-ranking" role="tabpanel">
                                <div class="step-heading">
                                    <h5>Nilai Preferensi dan Ranking</h5>
                                    <p>Semakin besar nilai preferensi, maka semakin baik alternatif yang direkomendasikan.</p>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-clean">
                                        <thead class="text-center">
                                            <tr>
                                                <th>Ranking</th>
                                                <th>Alternatif</th>
                                                <th>D+</th>
                                                <th>D-</th>
                                                <th>Nilai Preferensi</th>
                                                <th>Nama Motor</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($ranking as $data)
                                                <tr class="{{ $data['ranking'] == 1 ? 'ranking-one' : '' }}">
                                                    <td class="text-center">
                                                        <span class="ranking-number">{{ $data['ranking'] }}</span>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge-code">{{ $data['kode_alternatif'] }}</span>
                                                    </td>
                                                    <td class="text-center">{{ number_format($data['D_plus'], 4, ',', '.') }}</td>
                                                    <td class="text-center">{{ number_format($data['D_minus'], 4, ',', '.') }}</td>
                                                    <td class="text-center">{{ number_format($data['nilai_preferensi'], 4, ',', '.') }}</td>
                                                    <td>{{ $data['nama_motor'] }}</td>
                                                    <td class="text-center">
                                                        @if ($data['ranking'] == 1)
                                                            <span class="badge-cost">Rekomendasi Terbaik</span>
                                                        @else
                                                            <span class="badge-code">Alternatif</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                @if (count($ranking) > 0)
                                    <div class="result-box">
                                        <h6>Hasil Rekomendasi Terbaik</h6>
                                        <p>
                                            Berdasarkan hasil perhitungan TOPSIS, alternatif terbaik adalah
                                            <strong>{{ $ranking[0]['kode_alternatif'] }}</strong>
                                            yaitu <strong>{{ $ranking[0]['nama_motor'] }}</strong>
                                            dengan nilai preferensi
                                            <strong>{{ number_format($ranking[0]['nilai_preferensi'], 4, ',', '.') }}</strong>.
                                        </p>
                                    </div>
                                @endif
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>

    @endif

</div>

@endsection