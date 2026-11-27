@extends('backend.v_layouts.app')

@section('content')

<style>
    .report-page {
        padding: 6px 0 26px;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 22px;
    }

    .page-title-wrap {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .page-icon {
        width: 48px;
        height: 48px;
        border-radius: 16px;
        background: #fff1f1;
        color: #d71920;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }

    .page-title h4 {
        margin: 0;
        color: #151515;
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.3px;
    }

    .page-title p {
        margin: 5px 0 0;
        color: #8a8a8a;
        font-size: 14px;
    }

    .brand-chip {
        border: 1px solid #eeeeee;
        background: #ffffff;
        color: #333333;
        border-radius: 999px;
        padding: 9px 15px;
        font-size: 13px;
        font-weight: 800;
        box-shadow: 0 6px 18px rgba(0,0,0,0.04);
        white-space: nowrap;
    }

    .brand-chip span {
        color: #d71920;
    }

    .filter-card {
        border: 1px solid #eeeeee;
        background: #ffffff;
        border-radius: 18px;
        padding: 19px 21px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.04);
        margin-bottom: 22px;
    }

    .filter-title {
        font-size: 15px;
        font-weight: 800;
        color: #151515;
        margin-bottom: 14px;
    }

    .filter-row {
        display: grid;
        grid-template-columns: 1fr 1fr auto;
        gap: 12px;
        align-items: end;
    }

    .filter-group label {
        display: block;
        margin-bottom: 6px;
        font-size: 13px;
        font-weight: 700;
        color: #666666;
    }

    .filter-group input {
        width: 100%;
        height: 42px;
        border: 1px solid #dddddd;
        border-radius: 11px;
        padding: 0 13px;
        font-size: 14px;
        color: #333333;
        outline: none;
        transition: 0.2s ease;
    }

    .filter-group input:focus {
        border-color: #d71920;
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.08);
    }

    .btn-filter {
        height: 42px;
        border-radius: 11px;
        padding: 0 16px;
        font-size: 13px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        text-decoration: none;
        white-space: nowrap;
        transition: 0.2s ease;
        background: #d71920;
        border: 1px solid #d71920;
        color: #ffffff;
    }

    .btn-filter:hover {
        background: #b9151b;
        border-color: #b9151b;
        color: #ffffff;
        text-decoration: none;
    }

    .period-note {
        margin-top: 12px;
        color: #8a8a8a;
        font-size: 13px;
    }

    .summary-card {
        border: 1px solid #eeeeee;
        background: #ffffff;
        border-radius: 18px;
        padding: 19px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.04);
        height: 100%;
        transition: 0.2s ease;
        position: relative;
        overflow: hidden;
    }

    .summary-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(0,0,0,0.06);
    }

    .summary-card::after {
        content: "";
        position: absolute;
        right: 0;
        top: 0;
        width: 70px;
        height: 70px;
        border-radius: 0 18px 0 70px;
        background: #fafafa;
        z-index: 1;
    }

    .summary-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        position: relative;
        z-index: 2;
    }

    .summary-label {
        font-size: 13px;
        font-weight: 700;
        color: #777777;
        margin-bottom: 8px;
    }

    .summary-value {
        margin: 0;
        font-size: 28px;
        line-height: 1;
        font-weight: 850;
        color: #151515;
    }

    .summary-money {
        font-size: 22px;
        line-height: 1.25;
        letter-spacing: -0.2px;
    }

    .summary-desc {
        margin-top: 9px;
        font-size: 12px;
        color: #9a9a9a;
    }

    .summary-icon {
        width: 43px;
        height: 43px;
        border-radius: 14px;
        background: #f7f7f7;
        color: #222222;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
    }

    .summary-icon.red {
        background: #fff1f1;
        color: #d71920;
    }

    .summary-icon.dark {
        background: #f3f3f3;
        color: #151515;
    }

    .table-card {
        margin-top: 8px;
        background: #ffffff;
        border: 1px solid #eeeeee;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.045);
        overflow: hidden;
    }

    .table-card-header {
        padding: 21px 23px;
        border-bottom: 1px solid #f1f1f1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
        background: #ffffff;
    }

    .table-card-header h5 {
        margin: 0;
        color: #151515;
        font-size: 17px;
        font-weight: 800;
    }

    .table-card-header p {
        margin: 5px 0 0;
        color: #8a8a8a;
        font-size: 13px;
    }

    .table-inner {
        padding: 0 18px 18px;
        overflow-x: hidden;
    }

    .report-table {
        width: 100% !important;
        border-collapse: collapse;
        margin-bottom: 0 !important;
    }

    .report-table thead th {
        border-top: none;
        border-bottom: 1px solid #eeeeee;
        background: #ffffff;
        color: #8a8a8a;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.35px;
        padding: 15px 12px;
        white-space: nowrap;
    }

    .report-table tbody td {
        border-top: none;
        border-bottom: 1px solid #f3f3f3;
        padding: 15px 12px;
        vertical-align: middle;
        color: #333333;
        font-size: 14px;
        white-space: nowrap;
    }

    .report-table tbody tr {
        transition: 0.18s ease;
    }

    .report-table tbody tr:hover {
        background: #fafafa;
    }

    .order-number {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        background: #f5f5f5;
        color: #555555;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 800;
    }

    .order-id {
        font-weight: 800;
        color: #151515;
    }

    .date-main {
        font-weight: 700;
        color: #333333;
        display: block;
    }

    .date-sub {
        color: #999999;
        font-size: 12px;
        display: block;
        margin-top: 2px;
    }

    .customer-text {
        max-width: 190px;
        overflow: hidden;
        text-overflow: ellipsis;
        display: inline-block;
        color: #666666;
        font-size: 13px;
        vertical-align: middle;
    }

    .motor-text {
        max-width: 230px;
        overflow: hidden;
        text-overflow: ellipsis;
        display: inline-block;
        color: #333333;
        font-size: 13px;
        vertical-align: middle;
    }

    .price {
        font-weight: 850;
        color: #151515;
    }

    .qty-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 32px;
        padding: 6px 10px;
        border-radius: 999px;
        background: #fff1f1;
        border: 1px solid #ffd6d6;
        color: #d71920;
        font-size: 12px;
        font-weight: 800;
    }

    .empty-state {
        padding: 32px 20px;
        text-align: center;
        color: #8a8a8a;
        font-size: 14px;
    }

    .dataTables_scroll,
    .dataTables_scrollBody,
    .dataTables_scrollHead {
        overflow: visible !important;
    }

    .dataTables_scrollBody {
        border-bottom: none !important;
    }

    .dataTables_length,
    .dataTables_filter {
        padding: 16px 0 8px;
        color: #777777;
        font-size: 13px;
    }

    .dataTables_filter input {
        border: 1px solid #dddddd;
        border-radius: 10px;
        padding: 7px 11px;
        margin-left: 8px;
        outline: none;
        transition: 0.2s ease;
    }

    .dataTables_filter input:focus {
        border-color: #d71920;
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.08);
    }

    .dataTables_length select {
        border: 1px solid #dddddd;
        border-radius: 9px;
        padding: 5px 7px;
        margin: 0 6px;
        outline: none;
    }

    .dataTables_info {
        padding-top: 12px;
        color: #888888;
        font-size: 13px;
    }

    .dataTables_paginate {
        padding-top: 10px;
    }

    .page-link {
        border-radius: 9px !important;
        margin: 0 3px;
        color: #333333;
        border-color: #e5e5e5;
    }

    .page-link:hover {
        color: #ffffff;
        background: #151515;
        border-color: #151515;
    }

    .page-item.active .page-link {
        background-color: #151515;
        border-color: #151515;
    }

    @media (max-width: 992px) {
        .filter-row {
            grid-template-columns: 1fr 1fr;
        }

        .btn-filter {
            width: 100%;
        }
    }

    @media (max-width: 768px) {
        .page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .page-title-wrap {
            align-items: flex-start;
        }

        .filter-row {
            grid-template-columns: 1fr;
        }

        .table-card-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .table-inner {
            padding: 0 12px 14px;
            overflow-x: auto;
        }

        .summary-money {
            font-size: 20px;
        }
    }
</style>

<div class="report-page">

    <div class="page-header">
        <div class="page-title-wrap">
            <div class="page-icon">
                <i class="fas fa-chart-bar"></i>
            </div>

            <div class="page-title">
                <h4>Laporan Penjualan</h4>
                <p>Rekap transaksi penjualan motor yang telah selesai berdasarkan periode.</p>
            </div>
        </div>

        <div class="brand-chip">
            SIMO<span>RA</span>
        </div>
    </div>

    <div class="filter-card">
        <div class="filter-title">Filter Periode Laporan</div>

        <form action="{{ route('backend.laporan.penjualan.filter') }}" method="POST" class="filter-form">
            @csrf

            @if ($errors->any())
                <div style="background:#fff1f1; border:1px solid #ffd6d6; border-radius:11px; padding:12px 16px; margin-bottom:14px;">
                    <ul style="margin:0; padding-left:18px; color:#d71920; font-size:13px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="filter-row">
                <div class="filter-group">
                    <label for="tanggal_awal">Tanggal Awal</label>
                    <input
                        type="date"
                        name="tanggal_awal"
                        id="tanggal_awal"
                        value="{{ old('tanggal_awal', $tanggalAwal) }}"
                    >
                </div>

                <div class="filter-group">
                    <label for="tanggal_akhir">Tanggal Akhir</label>
                    <input
                        type="date"
                        name="tanggal_akhir"
                        id="tanggal_akhir"
                        value="{{ old('tanggal_akhir', $tanggalAkhir) }}"
                    >
                </div>

                <button type="submit" class="btn-filter">
                    <i class="fas fa-filter"></i> Tampilkan
                </button>
            </div>
        </form>

        <div class="period-note">
            @if ($tanggalAwal && $tanggalAkhir)
                Menampilkan laporan periode
                <strong>{{ \Carbon\Carbon::parse($tanggalAwal)->format('d M Y') }}</strong>
                sampai
                <strong>{{ \Carbon\Carbon::parse($tanggalAkhir)->format('d M Y') }}</strong>.
            @else
                Menampilkan seluruh transaksi penjualan yang telah selesai.
            @endif
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="summary-card">
                <div class="summary-top">
                    <div>
                        <div class="summary-label">Total Transaksi</div>
                        <h3 class="summary-value">{{ $totalTransaksiSelesai }}</h3>
                        <div class="summary-desc">Jumlah transaksi selesai pada periode laporan</div>
                    </div>

                    <div class="summary-icon">
                        <i class="fas fa-receipt"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="summary-card">
                <div class="summary-top">
                    <div>
                        <div class="summary-label">Jumlah Motor Terjual</div>
                        <h3 class="summary-value">{{ $jumlahMotorTerjual }}</h3>
                        <div class="summary-desc">Akumulasi unit motor yang terjual</div>
                    </div>

                    <div class="summary-icon dark">
                        <i class="fas fa-motorcycle"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="summary-card">
                <div class="summary-top">
                    <div>
                        <div class="summary-label">Total Pendapatan Penjualan</div>
                        <h3 class="summary-value summary-money">
                            Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                        </h3>
                        <div class="summary-desc">Pendapatan dari transaksi selesai</div>
                    </div>

                    <div class="summary-icon red">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="table-card">
        <div class="table-card-header">
            <div>
                <h5>Rincian Penjualan</h5>
                <p>Daftar transaksi selesai yang tercatat dalam periode laporan.</p>
            </div>

            <a href="{{ route('backend.laporan.penjualan.cetak') }}" target="_blank" class="btn-filter">
                <i class="fas fa-print"></i> Cetak Laporan
            </a>
        </div>

        <div class="table-inner">
            <table id="laporanTable" class="table report-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>ID Order</th>
                        <th>Pelanggan</th>
                        <th>Motor</th>
                        <th>Jumlah Motor</th>
                        <th>Total</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($orders as $row)
                        @php
                            $namaMotor = $row->orderItems
                                ->pluck('produk.nama_motor')
                                ->filter()
                                ->implode(', ');

                            $jumlahMotor = $row->orderItems->sum('quantity');
                        @endphp

                        <tr>
                            <td>
                                <span class="order-number">{{ $loop->iteration }}</span>
                            </td>

                            <td data-order="{{ $row->created_at->format('Y-m-d H:i:s') }}">
                                <span class="date-main">{{ $row->created_at->format('d M Y') }}</span>
                                <span class="date-sub">{{ $row->created_at->format('H:i') }} WIB</span>
                            </td>

                            <td>
                                <span class="order-id">#{{ $row->id_order }}</span>
                            </td>

                            <td>
                                <span class="customer-text" title="{{ $row->user->email ?? '-' }}">
                                    <i class="far fa-user mr-1 text-muted"></i>
                                    {{ $row->user->email ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="motor-text" title="{{ $namaMotor ?: '-' }}">
                                    {{ $namaMotor ?: '-' }}
                                </span>
                            </td>

                            <td class="text-center">
                                <span class="qty-badge">{{ $jumlahMotor }}</span>
                            </td>

                            <td>
                                <span class="price">
                                    Rp {{ number_format($row->total, 0, ',', '.') }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if ($orders->isEmpty())
                <div class="empty-state">
                    Belum ada data penjualan untuk periode ini.
                </div>
            @endif
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#laporanTable').DataTable({
            responsive: false,
            autoWidth: false,
            scrollX: false,
            order: [[1, "desc"]],
            pageLength: 10,
            language: {
                url: "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
            }
        });
    });
</script>
@endpush