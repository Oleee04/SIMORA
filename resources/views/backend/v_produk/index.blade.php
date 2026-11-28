@extends('backend.v_layouts.app')

@section('content')

<style>
    :root {
        --brand-red: #dc2626;
        --brand-red-dark: #b91c1c;
        --brand-red-soft: #fff1f1;
        --dark: #111827;
        --muted: #6b7280;
        --muted-light: #9ca3af;
        --border: #e5e7eb;
        --soft-bg: #f9fafb;
        --white: #ffffff;

        --success-bg: #ecfdf5;
        --success-text: #047857;

        --warning-bg: #fffbeb;
        --warning-text: #b45309;

        --danger-bg: #fff1f2;
        --danger-text: #dc2626;
    }

    .produk-page {
        padding: 4px 0 28px;
    }

    .produk-title-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
        flex-wrap: wrap;
    }

    .produk-title h3 {
        margin: 0;
        font-size: 25px;
        font-weight: 900;
        color: var(--dark);
        letter-spacing: -0.5px;
        line-height: 1.2;
    }

    .produk-title p {
        margin: 7px 0 0;
        font-size: 14px;
        color: var(--muted);
        line-height: 1.45;
    }

    .title-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 20px;
    }

    .summary-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 18px 20px;
        min-height: 106px;
        box-shadow: 0 10px 26px rgba(17, 24, 39, 0.045);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        transition: 0.22s ease;
    }

    .summary-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 30px rgba(17, 24, 39, 0.065);
    }

    .summary-label {
        font-size: 13px;
        font-weight: 800;
        color: var(--muted);
        margin-bottom: 9px;
    }

    .summary-value {
        font-size: 31px;
        font-weight: 900;
        color: var(--dark);
        line-height: 1;
        margin-bottom: 8px;
    }

    .summary-desc {
        font-size: 12px;
        color: var(--muted-light);
        line-height: 1.35;
    }

    .summary-icon {
        width: 44px;
        height: 44px;
        min-width: 44px;
        border-radius: 14px;
        background: #f3f4f6;
        color: var(--dark);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
    }

    .summary-card.red .summary-icon {
        background: var(--brand-red-soft);
        color: var(--brand-red);
    }

    .btn-primary-red,
    .btn-outline-dark {
        min-height: 40px;
        border-radius: 12px;
        padding: 9px 14px;
        font-size: 13px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        transition: 0.2s ease;
        white-space: nowrap;
        cursor: pointer;
    }

    .btn-primary-red {
        background: var(--brand-red);
        color: var(--white);
        border: 1px solid var(--brand-red);
    }

    .btn-primary-red:hover {
        background: var(--brand-red-dark);
        border-color: var(--brand-red-dark);
        color: var(--white);
        text-decoration: none;
    }

    .btn-outline-dark {
        background: var(--white);
        color: var(--dark);
        border: 1px solid var(--border);
    }

    .btn-outline-dark:hover {
        background: var(--dark);
        border-color: var(--dark);
        color: var(--white);
        text-decoration: none;
    }

    .title-actions .btn-primary-red {
        min-height: 46px;
        padding: 11px 18px;
        border-radius: 14px;
        font-size: 14px;
        gap: 9px;
    }

    .title-actions .btn-primary-red i {
        font-size: 14px;
    }

    .produk-panel {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 20px;
        box-shadow: 0 12px 28px rgba(17, 24, 39, 0.045);
        overflow: visible;
    }

    .produk-panel-header {
        padding: 18px 20px;
        border-bottom: 1px solid var(--border);
        background: var(--white);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        border-radius: 20px 20px 0 0;
    }

    .panel-title-wrap {
        min-width: 220px;
    }

    .panel-title-wrap h5 {
        margin: 0;
        font-size: 19px;
        font-weight: 900;
        color: var(--dark);
        line-height: 1.25;
    }

    .panel-title-wrap p {
        margin: 5px 0 0;
        font-size: 12.5px;
        color: var(--muted);
        line-height: 1.45;
    }

    .panel-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
    }

    .produk-search {
        position: relative;
        width: 300px;
        max-width: 100%;
        background: transparent !important;
        border: none !important;
        outline: none !important;
        box-shadow: none !important;
        padding: 0 !important;
        margin: 0 !important;
        border-radius: 0 !important;
    }

    .produk-search i {
        position: absolute;
        top: 50%;
        left: 14px;
        transform: translateY(-50%);
        color: var(--muted-light);
        font-size: 14px;
        pointer-events: none;
        z-index: 2;
    }

    .produk-search-input {
        width: 100%;
        height: 42px;
        border-radius: 14px;
        border: 1px solid var(--border) !important;
        background: #ffffff !important;
        color: var(--dark);
        font-size: 13.5px;
        outline: none !important;
        padding: 9px 14px 9px 40px;
        box-shadow: none !important;
        transition: 0.2s ease;
    }

    .produk-search-input::placeholder {
        color: var(--muted-light);
    }

    .produk-search-input:focus {
        border-color: var(--brand-red) !important;
        box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.08) !important;
    }

    .status-dropdown {
        position: relative;
        width: 155px;
    }

    .status-dropdown-btn {
        width: 100%;
        height: 42px;
        border-radius: 14px;
        border: 1px solid var(--border);
        background: #ffffff;
        color: var(--dark);
        font-size: 13.5px;
        font-weight: 700;
        padding: 0 13px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        cursor: pointer;
        box-shadow: none !important;
        transition: 0.2s ease;
    }

    .status-dropdown-btn:hover,
    .status-dropdown.open .status-dropdown-btn {
        border-color: var(--brand-red);
        box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.08) !important;
    }

    .status-dropdown-btn i {
        font-size: 12px;
        color: var(--muted);
        transition: 0.2s ease;
    }

    .status-dropdown.open .status-dropdown-btn i {
        transform: rotate(180deg);
    }

    .status-dropdown-menu {
        position: absolute;
        top: calc(100% + 7px);
        left: 0;
        right: 0;
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: 14px;
        box-shadow: 0 14px 34px rgba(17, 24, 39, 0.12);
        padding: 6px;
        display: none;
        z-index: 999;
    }

    .status-dropdown.open .status-dropdown-menu {
        display: block;
    }

    .status-dropdown-item {
        width: 100%;
        border: none;
        background: transparent;
        color: var(--dark);
        font-size: 13.5px;
        font-weight: 700;
        text-align: left;
        padding: 10px 11px;
        border-radius: 10px;
        cursor: pointer;
        transition: 0.18s ease;
    }

    .status-dropdown-item:hover {
        background: var(--brand-red-soft);
        color: var(--brand-red);
    }

    .status-dropdown-item.active {
        background: var(--brand-red);
        color: #ffffff;
    }

    .table-responsive {
        overflow-x: auto;
        scrollbar-width: none;
        -ms-overflow-style: none;
        border-radius: 0 0 20px 20px;
    }

    .table-responsive::-webkit-scrollbar {
        display: none;
    }

    .produk-table {
        width: 100%;
        margin-bottom: 0;
        border-collapse: collapse;
        min-width: 980px;
    }

    .produk-table thead th {
        background: #fbfbfc;
        color: var(--muted);
        font-size: 11.5px;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 0.35px;
        padding: 15px 14px;
        border-bottom: 1px solid var(--border);
        white-space: nowrap;
        vertical-align: middle;
    }

    .produk-table tbody td {
        background: var(--white);
        color: #374151;
        font-size: 13.5px;
        padding: 15px 14px;
        vertical-align: middle;
        border-bottom: 1px solid #f3f4f6;
    }

    .produk-table tbody tr:last-child td {
        border-bottom: none;
    }

    .produk-table tbody tr:hover td {
        background: #fcfcfc;
    }

    .produk-photo {
        width: 66px;
        height: 50px;
        border-radius: 14px;
        object-fit: cover;
        border: 1px solid var(--border);
        background: var(--soft-bg);
        display: block;
        margin: 0 auto;
    }

    .produk-name {
        font-size: 14px;
        font-weight: 900;
        color: var(--dark);
        margin-bottom: 4px;
        line-height: 1.35;
    }

    .produk-code {
        font-size: 12px;
        color: var(--muted-light);
        font-weight: 600;
    }

    .harga-text {
        font-weight: 900;
        color: var(--dark);
        white-space: nowrap;
    }

    .badge-soft {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 800;
        white-space: nowrap;
        border: none;
    }

    .badge-soft.success {
        background: var(--success-bg);
        color: var(--success-text);
    }

    .badge-soft.warning {
        background: var(--warning-bg);
        color: var(--warning-text);
    }

    .badge-soft.danger {
        background: var(--danger-bg);
        color: var(--danger-text);
    }

    .badge-soft.secondary {
        background: #f3f4f6;
        color: var(--muted);
    }

    .action-buttons {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
    }

    .btn-action {
        width: 35px;
        height: 35px;
        border-radius: 12px;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: 0.2s ease;
        font-size: 14px;
        cursor: pointer;
        text-decoration: none;
        box-shadow: none;
    }

    .btn-edit {
        background: #f3f4f6;
        color: var(--dark);
    }

    .btn-image {
        background: var(--brand-red-soft);
        color: var(--brand-red);
    }

    .btn-delete {
        background: var(--dark);
        color: var(--white);
    }

    .btn-action:hover {
        transform: translateY(-1px);
        opacity: 0.9;
        text-decoration: none;
    }

    .empty-row {
        padding: 54px 20px !important;
        color: var(--muted) !important;
        background: var(--white) !important;
    }

    .empty-row i {
        font-size: 36px;
        color: #d1d5db;
        margin-bottom: 12px;
    }

    .fw-700 {
        font-weight: 800;
        color: var(--dark);
    }

    .produk-page input,
    .produk-page select,
    .produk-page .form-control,
    .produk-page .custom-select,
    .produk-page .btn,
    .produk-page .produk-search-input,
    .produk-page .status-dropdown-btn {
        box-shadow: none !important;
    }

    .produk-page input:focus,
    .produk-page select:focus,
    .produk-page .form-control:focus,
    .produk-page .custom-select:focus,
    .produk-page .status-dropdown-btn:focus {
        outline: none !important;
    }

    .export-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(17, 24, 39, 0.45);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
        z-index: 9999;
    }

    .export-modal-overlay.show {
        display: flex;
    }

    .export-modal {
        width: 100%;
        max-width: 460px;
        background: var(--white);
        border-radius: 22px;
        box-shadow: 0 24px 80px rgba(17, 24, 39, 0.22);
        overflow: hidden;
        animation: modalPop 0.18s ease;
    }

    @keyframes modalPop {
        from {
            transform: translateY(10px);
            opacity: 0;
        }

        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .export-modal-header {
        padding: 20px 22px 16px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
    }

    .export-modal-title {
        margin: 0;
        font-size: 18px;
        font-weight: 900;
        color: var(--dark);
        line-height: 1.25;
    }

    .export-modal-subtitle {
        margin: 6px 0 0;
        font-size: 13px;
        color: var(--muted);
        line-height: 1.45;
    }

    .modal-close {
        width: 34px;
        height: 34px;
        min-width: 34px;
        border-radius: 11px;
        border: 1px solid var(--border);
        background: var(--white);
        color: var(--muted);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .export-modal-body {
        padding: 20px 22px 22px;
    }

    .modal-field-group {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-bottom: 18px;
    }

    .modal-field label {
        display: block;
        font-size: 12.5px;
        font-weight: 800;
        color: var(--dark);
        margin-bottom: 7px;
    }

    .modal-date-input {
        width: 100%;
        height: 42px;
        border-radius: 13px;
        border: 1px solid var(--border);
        padding: 9px 12px;
        font-size: 13.5px;
        color: var(--dark);
        outline: none;
        box-shadow: none !important;
    }

    .modal-date-input:focus {
        border-color: var(--brand-red);
        box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.08) !important;
    }

    .modal-error {
        display: none;
        padding: 10px 12px;
        border-radius: 12px;
        background: var(--danger-bg);
        color: var(--danger-text);
        font-size: 12.5px;
        font-weight: 700;
        margin-bottom: 14px;
    }

    .modal-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
    }

    .btn-modal-cancel,
    .btn-modal-download {
        min-height: 42px;
        border-radius: 13px;
        padding: 10px 15px;
        font-size: 13px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        border: 1px solid transparent;
    }

    .btn-modal-cancel {
        background: var(--white);
        color: var(--dark);
        border-color: var(--border);
    }

    .btn-modal-download {
        background: var(--brand-red);
        color: var(--white);
        border-color: var(--brand-red);
    }

    @media (max-width: 992px) {
        .produk-panel-header {
            align-items: stretch;
        }

        .panel-actions {
            width: 100%;
            justify-content: flex-start;
        }

        .produk-search {
            width: 280px;
        }
    }

    @media (max-width: 768px) {
        .produk-page {
            padding: 0 0 22px;
        }

        .produk-title-row {
            display: block;
        }

        .produk-title h3 {
            font-size: 23px;
        }

        .title-actions {
            margin-top: 14px;
            width: 100%;
        }

        .title-actions a,
        .title-actions button {
            width: 100%;
        }

        .summary-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .produk-panel-header {
            align-items: stretch;
        }

        .panel-actions,
        .produk-search,
        .produk-search-input,
        .status-dropdown,
        .panel-actions .btn-outline-dark {
            width: 100%;
        }

        .panel-actions {
            justify-content: stretch;
        }

        .modal-field-group {
            grid-template-columns: 1fr;
        }

        .modal-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .btn-modal-cancel,
        .btn-modal-download {
            width: 100%;
        }
    }
</style>

<div class="container-fluid">
    <div class="produk-page">

        <div class="produk-title-row">
            <div class="produk-title">
                <h3>Data Produk Motor</h3>
                <p>Kelola stok, status, harga, dan informasi motor bekas Showroom SIMORA.</p>
            </div>

            <div class="title-actions">
                <a href="{{ route('backend.produk.create') }}" class="btn-primary-red">
                    <i class="fas fa-plus"></i>
                    Tambah Data Motor
                </a>
            </div>
        </div>

        <div class="summary-grid">
            <div class="summary-card">
                <div>
                    <div class="summary-label">Total Produk</div>
                    <div class="summary-value">{{ count($index) }}</div>
                    <div class="summary-desc">Seluruh data motor tersimpan</div>
                </div>

                <div class="summary-icon">
                    <i class="fas fa-boxes-stacked"></i>
                </div>
            </div>

            <div class="summary-card red">
                <div>
                    <div class="summary-label">Motor Tersedia</div>
                    <div class="summary-value">{{ $index->where('status', 'Tersedia')->count() }}</div>
                    <div class="summary-desc">Unit aktif siap dipasarkan</div>
                </div>

                <div class="summary-icon">
                    <i class="fas fa-circle-check"></i>
                </div>
            </div>

            <div class="summary-card">
                <div>
                    <div class="summary-label">Motor Terjual</div>
                    <div class="summary-value">{{ $index->where('status', 'Terjual')->count() }}</div>
                    <div class="summary-desc">Unit sudah tidak tersedia</div>
                </div>

                <div class="summary-icon">
                    <i class="fas fa-tags"></i>
                </div>
            </div>
        </div>

        <div class="produk-panel">
            <div class="produk-panel-header">
                <div class="panel-title-wrap">
                    <h5>Daftar Produk</h5>
                    <p>Data motor bekas yang tersimpan pada sistem.</p>
                </div>

                <div class="panel-actions">
                    <div class="produk-search">
                        <i class="fas fa-search"></i>
                        <input
                            type="text"
                            class="produk-search-input"
                            placeholder="Cari motor..."
                            id="searchMotor"
                        >
                    </div>

                    <div class="status-dropdown" id="statusDropdown">
                        <button type="button" class="status-dropdown-btn" id="statusDropdownBtn">
                            <span id="statusDropdownText">Semua Status</span>
                            <i class="fas fa-chevron-down"></i>
                        </button>

                        <div class="status-dropdown-menu">
                            <button type="button" class="status-dropdown-item active" data-value="">
                                Semua Status
                            </button>

                            <button type="button" class="status-dropdown-item" data-value="Tersedia">
                                Tersedia
                            </button>

                            <button type="button" class="status-dropdown-item" data-value="Terjual">
                                Terjual
                            </button>
                        </div>
                    </div>

                    <button type="button" class="btn-outline-dark" id="openExportModal">
                        <i class="fas fa-file-excel"></i>
                        Download Excel
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table id="produkTable" class="table produk-table">
                    <thead>
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="8%" class="text-center">Foto</th>
                            <th>Nama Motor</th>
                            <th class="text-center">Tahun</th>
                            <th class="text-center">Mesin</th>
                            <th class="text-center">Kondisi</th>
                            <th class="text-right">Harga</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" width="14%">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($index as $row)
                            <tr
                                data-status="{{ $row->status }}"
                                data-search="{{ strtolower($row->nama_motor . ' ' . $row->merk . ' ' . $row->tipe . ' ' . $row->tahun . ' ' . $row->kapasitas_mesin) }}"
                            >
                                <td class="text-center fw-700">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="text-center">
                                    @if ($row->foto)
                                        <img
                                            src="{{ asset('storage/img-produk/' . $row->foto) }}"
                                            class="produk-photo"
                                            alt="{{ $row->nama_motor }}"
                                            onerror="this.onerror=null;this.src='{{ asset('image/no-image.png') }}';"
                                        >
                                    @else
                                        <img
                                            src="{{ asset('image/no-image.png') }}"
                                            class="produk-photo"
                                            alt="Foto Default"
                                        >
                                    @endif
                                </td>

                                <td>
                                    <div class="produk-name">
                                        {{ $row->nama_motor }}
                                    </div>

                                    <div class="produk-code">
                                        ID: {{ $row->id_produk }}
                                        &bull; {{ $row->jenis_iklan ?? 'Showroom' }}
                                        @if ($row->nama_penjual)
                                            &bull; Penjual: {{ $row->nama_penjual }}
                                        @endif
                                        @if ($row->kontak_penjual)
                                            &bull; WA: {{ $row->kontak_penjual }}
                                        @endif
                                        @if ($row->nomor_rangka)
                                            <br><span style="color:#b91c1c;font-weight:700;">No. Rangka (Khusus Admin): {{ $row->nomor_rangka }}</span>
                                        @endif
                                        @if ($row->dokumen_surat)
                                            <br><a href="{{ route('backend.produk.dokumen', $row->id_produk) }}" target="_blank" style="color:#dc2626;font-weight:700;">
                                                <i class="fas fa-file-shield"></i> Lihat Dokumen Surat (Privat)
                                            </a>
                                        @endif
                                    </div>
                                </td>

                                <td class="text-center">
                                    {{ $row->tahun }}
                                </td>

                                <td class="text-center">
                                    {{ $row->kapasitas_mesin }} cc
                                </td>

                                <td class="text-center">
                                   @if ($row->kondisi == 'sangat baik')
                                        <span class="badge-soft success">Sangat Baik</span>
                                    @elseif ($row->kondisi == 'Baik')
                                        <span class="badge-soft warning">Baik</span>
                                    @elseif ($row->kondisi == 'Cukup')
                                        <span class="badge-soft warning">Cukup</span>
                                    @elseif ($row->kondisi == 'Perlu Perhatian')
                                        <span class="badge-soft danger">Perlu Perhatian</span>
                                    @else
                                        <span class="badge-soft secondary">-</span>
                                    @endif
                                </td>

                                <td class="text-right harga-text">
                                    Rp {{ number_format($row->harga, 0, ',', '.') }}
                                </td>

                                <td class="text-center">
                                    @php
                                        $statusIklan = $row->status_iklan ?? ($row->status === 'Terjual' ? 'Terjual' : 'Tayang');
                                    @endphp
                                    @if ($statusIklan === 'Menunggu Review')
                                        <span class="badge-soft warning">
                                            <i class="fas fa-clock"></i>
                                            Menunggu Review
                                        </span>
                                    @elseif ($statusIklan === 'Ditolak')
                                        <span class="badge-soft danger">
                                            <i class="fas fa-ban"></i>
                                            Ditolak
                                        </span>
                                    @elseif ($row->status == 'Tersedia')
                                        <span class="badge-soft success">
                                            <i class="fas fa-check-circle"></i>
                                            Tayang
                                        </span>
                                    @else
                                        <span class="badge-soft secondary">
                                            <i class="fas fa-times-circle"></i>
                                            Terjual
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="action-buttons">
                                        @if (in_array($statusIklan, ['Menunggu Review', 'Ditolak'], true))
                                            <form
                                                method="POST"
                                                action="{{ route('backend.produk.approve', $row->id_produk) }}"
                                                style="display:inline-block; margin:0;"
                                            >
                                                @csrf
                                                <button
                                                    type="submit"
                                                    class="btn-action"
                                                    style="background:#ecfdf5;color:#047857;border:1px solid #a7f3d0;"
                                                    title="Setujui & Tayangkan Iklan"
                                                >
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        @endif

                                        @if ($statusIklan === 'Menunggu Review')
                                            <form
                                                method="POST"
                                                action="{{ route('backend.produk.reject', $row->id_produk) }}"
                                                style="display:inline-block; margin:0;"
                                            >
                                                @csrf
                                                <button
                                                    type="submit"
                                                    class="btn-action"
                                                    style="background:#fff1f2;color:#dc2626;border:1px solid #fecdd3;"
                                                    title="Tolak Iklan"
                                                >
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        @endif

                                        @if ($statusIklan === 'Tayang')
                                            <form
                                                method="POST"
                                                action="{{ route('backend.produk.unggulan', $row->id_produk) }}"
                                                style="display:inline-block; margin:0;"
                                            >
                                                @csrf
                                                <button
                                                    type="submit"
                                                    class="btn-action"
                                                    style="background:{{ $row->isUnggulanAktif() ? '#dc2626' : '#fef3c7' }};color:{{ $row->isUnggulanAktif() ? '#ffffff' : '#92400e' }};border:1px solid #f59e0b;"
                                                    title="{{ $row->isUnggulanAktif() ? 'Cabut Iklan Unggulan' : 'Jadikan Iklan Unggulan (7 hari)' }}"
                                                >
                                                    <i class="fas fa-star"></i>
                                                </button>
                                            </form>
                                        @endif

                                        <a
                                            href="{{ route('backend.produk.edit', $row->id_produk) }}"
                                            class="btn-action btn-edit"
                                            title="Edit Data Motor"
                                        >
                                            <i class="far fa-edit"></i>
                                        </a>

                                        <a
                                            href="{{ route('backend.produk.show', $row->id_produk) }}"
                                            class="btn-action btn-image"
                                            title="Kelola Gambar"
                                        >
                                            <i class="fas fa-images"></i>
                                        </a>

                                        <form
                                            method="POST"
                                            action="{{ route('backend.produk.destroy', $row->id_produk) }}"
                                            style="display:inline-block; margin:0;"
                                        >
                                            @csrf
                                            @method('delete')

                                            <button
                                                type="submit"
                                                class="btn-action btn-delete show_confirm"
                                                data-konf-delete="{{ $row->nama_motor }}"
                                                title="Hapus Data Motor"
                                            >
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center empty-row">
                                    <i class="fas fa-box-open d-block"></i>
                                    Belum ada data produk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<div class="export-modal-overlay" id="exportModal">
    <div class="export-modal">
        <div class="export-modal-header">
            <div>
                <h4 class="export-modal-title">Download Laporan Produk</h4>
                <p class="export-modal-subtitle">
                    Pilih rentang tanggal data produk yang ingin diunduh.
                </p>
            </div>

            <button type="button" class="modal-close" id="closeExportModal">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form
            action="{{ route('backend.produk.export.excel') }}"
            method="GET"
            id="exportForm"
        >
            <div class="export-modal-body">
                <div class="modal-error" id="modalError">
                    Tanggal awal dan tanggal akhir wajib dipilih.
                </div>

                <div class="modal-field-group">
                    <div class="modal-field">
                        <label for="tanggal_awal">Tanggal Awal</label>
                        <input
                            type="date"
                            name="tanggal_awal"
                            id="tanggal_awal"
                            class="modal-date-input"
                            required
                        >
                    </div>

                    <div class="modal-field">
                        <label for="tanggal_akhir">Tanggal Akhir</label>
                        <input
                            type="date"
                            name="tanggal_akhir"
                            id="tanggal_akhir"
                            class="modal-date-input"
                            required
                        >
                    </div>
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn-modal-cancel" id="cancelExportModal">
                        Batal
                    </button>

                    <button type="submit" class="btn-modal-download">
                        <i class="fas fa-download"></i>
                        Download Excel
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('searchMotor');
        const rows = document.querySelectorAll('#produkTable tbody tr[data-status]');

        const statusDropdown = document.getElementById('statusDropdown');
        const statusDropdownBtn = document.getElementById('statusDropdownBtn');
        const statusDropdownText = document.getElementById('statusDropdownText');
        const statusItems = document.querySelectorAll('.status-dropdown-item');

        let selectedStatus = '';

        function filterTable() {
            const keyword = searchInput.value.toLowerCase().trim();
            const status = selectedStatus.toLowerCase();

            rows.forEach(function (row) {
                const rowText = row.getAttribute('data-search').toLowerCase();
                const rowStatus = row.getAttribute('data-status').toLowerCase();

                const matchKeyword = rowText.includes(keyword);
                const matchStatus = status === '' || rowStatus === status;

                row.style.display = matchKeyword && matchStatus ? '' : 'none';
            });
        }

        searchInput.addEventListener('keyup', filterTable);

        statusDropdownBtn.addEventListener('click', function () {
            statusDropdown.classList.toggle('open');
        });

        statusItems.forEach(function (item) {
            item.addEventListener('click', function () {
                selectedStatus = this.getAttribute('data-value');
                statusDropdownText.textContent = this.textContent.trim();

                statusItems.forEach(function (button) {
                    button.classList.remove('active');
                });

                this.classList.add('active');
                statusDropdown.classList.remove('open');

                filterTable();
            });
        });

        document.addEventListener('click', function (event) {
            if (!statusDropdown.contains(event.target)) {
                statusDropdown.classList.remove('open');
            }
        });

        const exportModal = document.getElementById('exportModal');
        const openExportModal = document.getElementById('openExportModal');
        const closeExportModal = document.getElementById('closeExportModal');
        const cancelExportModal = document.getElementById('cancelExportModal');
        const exportForm = document.getElementById('exportForm');
        const modalError = document.getElementById('modalError');
        const tanggalAwal = document.getElementById('tanggal_awal');
        const tanggalAkhir = document.getElementById('tanggal_akhir');

        function openModal() {
            exportModal.classList.add('show');
            modalError.style.display = 'none';
        }

        function closeModal() {
            exportModal.classList.remove('show');
        }

        openExportModal.addEventListener('click', openModal);
        closeExportModal.addEventListener('click', closeModal);
        cancelExportModal.addEventListener('click', closeModal);

        exportModal.addEventListener('click', function (event) {
            if (event.target === exportModal) {
                closeModal();
            }
        });

        exportForm.addEventListener('submit', function (event) {
            modalError.style.display = 'none';

            if (!tanggalAwal.value || !tanggalAkhir.value) {
                event.preventDefault();
                modalError.textContent = 'Tanggal awal dan tanggal akhir wajib dipilih.';
                modalError.style.display = 'block';
                return;
            }

            if (tanggalAwal.value > tanggalAkhir.value) {
                event.preventDefault();
                modalError.textContent = 'Tanggal awal tidak boleh lebih besar dari tanggal akhir.';
                modalError.style.display = 'block';
            }
        });
    });
</script>

@endsection