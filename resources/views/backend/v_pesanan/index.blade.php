@extends('backend.v_layouts.app')

@section('content')

<style>
    .order-page {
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

    .table-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .btn-soft,
    .btn-soft-red {
        border-radius: 11px;
        padding: 8px 13px;
        font-size: 13px;
        font-weight: 700;
        transition: 0.2s ease;
        box-shadow: none;
    }

    .btn-soft {
        background: #ffffff;
        border: 1px solid #e6e6e6;
        color: #333333;
    }

    .btn-soft:hover {
        background: #f7f7f7;
        color: #111111;
    }

    .btn-soft-red {
        color: #d71920;
        border: 1px solid #ffd6d6;
        background: #fff8f8;
    }

    .btn-soft-red:hover {
        color: #ffffff;
        border-color: #d71920;
        background: #d71920;
    }

    .table-inner {
        padding: 0 18px 18px;
        overflow-x: hidden;
    }

    .order-table {
        width: 100% !important;
        border-collapse: collapse;
        margin-bottom: 0 !important;
    }

    .order-table thead th {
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

    .order-table tbody td {
        border-top: none;
        border-bottom: 1px solid #f3f3f3;
        padding: 15px 12px;
        vertical-align: middle;
        color: #333333;
        font-size: 14px;
        white-space: nowrap;
    }

    .order-table tbody tr {
        transition: 0.18s ease;
    }

    .order-table tbody tr:hover {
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

    .order-sub {
        display: block;
        font-size: 12px;
        color: #9a9a9a;
        margin-top: 2px;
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

    .price {
        font-weight: 850;
        color: #151515;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
        border: 1px solid transparent;
    }

    .status-badge i {
        font-size: 7px;
    }

    .status-paid {
        background: #effaf2;
        color: #159447;
        border-color: #d7f1de;
    }

    .status-pending {
        background: #fff7e6;
        color: #b86b00;
        border-color: #ffe5ac;
    }

    .status-shipped {
        background: #eef6ff;
        color: #2563eb;
        border-color: #d7e7ff;
    }

    .status-completed {
        background: #fff1f1;
        color: #d71920;
        border-color: #ffd6d6;
    }

    .status-other {
        background: #f5f5f5;
        color: #555555;
        border-color: #e5e5e5;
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

    .action-wrap {
        display: flex;
        justify-content: center;
        gap: 8px;
    }

    .btn-action {
        border-radius: 10px;
        padding: 7px 11px;
        font-size: 12px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: 0.2s ease;
        text-decoration: none;
        white-space: nowrap;
    }

    .btn-detail {
        background: #151515;
        border: 1px solid #151515;
        color: #ffffff;
    }

    .btn-detail:hover {
        background: #d71920;
        border-color: #d71920;
        color: #ffffff;
        text-decoration: none;
    }

    .btn-invoice {
        background: #ffffff;
        border: 1px solid #dddddd;
        color: #333333;
    }

    .btn-invoice:hover {
        background: #f5f5f5;
        color: #111111;
        text-decoration: none;
    }

    /*
        Ini untuk menghilangkan garis horizontal scroll DataTables
        yang tadi muncul di bawah tabel.
    */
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

    @media (max-width: 768px) {
        .page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .page-title-wrap {
            align-items: flex-start;
        }

        .table-card-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .table-actions {
            width: 100%;
        }

        .btn-soft,
        .btn-soft-red {
            flex: 1;
        }

        .table-inner {
            padding: 0 12px 14px;
            overflow-x: auto;
        }

        .action-wrap {
            flex-direction: column;
        }

        .summary-money {
            font-size: 20px;
        }
    }
</style>

<div class="order-page">

    <div class="page-header">
        <div class="page-title-wrap">
            <div class="page-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>

            <div class="page-title">
                <h4>Data Pesanan</h4>
                <p>Kelola pesanan pelanggan dan invoice penjualan motor bekas.</p>
            </div>
        </div>

        <div class="brand-chip">
            SIMO<span>RA</span>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="summary-card">
                <div class="summary-top">
                    <div>
                        <div class="summary-label">Total Pesanan</div>
                        <h3 class="summary-value">{{ $orders->count() }}</h3>
                        <div class="summary-desc">Jumlah seluruh pesanan masuk</div>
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
                        <div class="summary-label">Total Pendapatan</div>
                        <h3 class="summary-value summary-money">
                            Rp {{ number_format($orders->sum('total'), 0, ',', '.') }}
                        </h3>
                        <div class="summary-desc">Akumulasi nilai seluruh pesanan</div>
                    </div>

                    <div class="summary-icon red">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="summary-card">
                <div class="summary-top">
                    <div>
                        <div class="summary-label">Pesanan Selesai</div>
                        <h3 class="summary-value">{{ $orders->where('status', 'completed')->count() }}</h3>
                        <div class="summary-desc">Pesanan yang telah selesai diproses</div>
                    </div>

                    <div class="summary-icon dark">
                        <i class="fas fa-clipboard-check"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="table-card">
        <div class="table-card-header">
            <div>
                <h5>Daftar Pesanan</h5>
                <p>Data transaksi pembelian motor bekas yang masuk ke sistem.</p>
            </div>

            <div class="table-actions">
                <div class="dropdown">
                    <button class="btn btn-soft-red dropdown-toggle" type="button" data-toggle="dropdown">
                        <i class="fas fa-filter mr-1"></i> Status
                    </button>

                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="#" onclick="filterStatus('all')">Semua</a>
                        <a class="dropdown-item" href="#" onclick="filterStatus('paid')">Dibayar</a>
                        <a class="dropdown-item" href="#" onclick="filterStatus('pending')">Menunggu</a>
                        <a class="dropdown-item" href="#" onclick="filterStatus('shipped')">Diproses</a>
                        <a class="dropdown-item" href="#" onclick="filterStatus('completed')">Selesai</a>
                    </div>
                </div>

                <div class="dropdown">
                    <button class="btn btn-soft dropdown-toggle" type="button" data-toggle="dropdown">
                        <i class="fas fa-sort mr-1"></i> Urutkan
                    </button>

                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="#" onclick="sortOrder('desc')">Terbaru</a>
                        <a class="dropdown-item" href="#" onclick="sortOrder('asc')">Terlama</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-inner">
            <table id="dataTable" class="table order-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Order</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Pelanggan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($orders as $row)
                    <tr>
                        <td>
                            <span class="order-number">{{ $loop->iteration }}</span>
                        </td>

                        <td>
                            <span class="order-id">#{{ $row->id_order }}</span>
                            <span class="order-sub">Pesanan motor</span>
                        </td>

                        <td data-order="{{ $row->created_at->format('Y-m-d H:i:s') }}">
                            <span class="date-main">{{ $row->created_at->format('d M Y') }}</span>
                            <span class="date-sub">{{ $row->created_at->format('H:i') }} WIB</span>
                        </td>

                        <td>
                            <span class="price">
                                Rp {{ number_format($row->total, 0, ',', '.') }}
                            </span>
                        </td>

                        <td data-search="{{ $row->status }}">
                            @if ($row->status == 'paid')
                                <span class="status-badge status-paid">
                                    <i class="fas fa-circle"></i> Dibayar
                                </span>
                            @elseif ($row->status == 'pending')
                                <span class="status-badge status-pending">
                                    <i class="fas fa-circle"></i> Menunggu
                                </span>
                            @elseif ($row->status == 'shipped')
                                <span class="status-badge status-shipped">
                                    <i class="fas fa-circle"></i> Diproses
                                </span>
                            @elseif ($row->status == 'completed')
                                <span class="status-badge status-completed">
                                    <i class="fas fa-circle"></i> Selesai
                                </span>
                            @else
                                <span class="status-badge status-other">
                                    <i class="fas fa-circle"></i> {{ ucfirst($row->status) }}
                                </span>
                            @endif
                        </td>

                        <td>
                            <span class="customer-text" title="{{ $row->user->email ?? '-' }}">
                                <i class="far fa-user mr-1 text-muted"></i>
                                {{ $row->user->email ?? '-' }}
                            </span>
                        </td>

                        <td class="text-center">
                            <div class="action-wrap">
                                <a href="{{ route('pesanan.detail', $row->id_order) }}" class="btn-action btn-detail">
                                    <i class="far fa-eye"></i> Detail
                                </a>

                                <a href="{{ route('pesanan.invoice', $row->id_order) }}" class="btn-action btn-invoice" target="_blank">
                                    <i class="fas fa-print"></i> Invoice
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Daftar Janji Cek Motor --}}
    <div class="table-card" style="margin-top:22px;padding:20px 22px;">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h5 style="margin:0;font-weight:800;color:#111827;">Jadwal Janji Cek Motor</h5>
                <p style="margin:4px 0 0;font-size:13px;color:#6b7280;">Pantauan jadwal inspeksi langsung antara pembeli dan penjual/showroom.</p>
            </div>
            <span class="badge bg-dark">{{ isset($janjiCeks) ? $janjiCeks->count() : 0 }} Jadwal</span>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0" style="font-size:13.5px;">
                <thead style="background:#f9fafb;font-size:12px;text-transform:uppercase;color:#6b7280;">
                    <tr>
                        <th>Tanggal Cek</th>
                        <th>Unit Motor</th>
                        <th>Pembeli</th>
                        <th>Penjual</th>
                        <th>Lokasi / Catatan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse (($janjiCeks ?? collect()) as $jc)
                        <tr>
                            <td class="fw-bold">{{ optional($jc->tanggal_cek)->format('d/m/Y H:i') ?? $jc->tanggal_cek }}</td>
                            <td>{{ optional($jc->produk)->nama_motor ?? $jc->id_produk }}</td>
                            <td>{{ optional($jc->pembeli)->nama ?? '-' }}</td>
                            <td>{{ optional($jc->penjual)->nama ?? '-' }}</td>
                            <td>
                                <div>{{ $jc->lokasi ?? 'Showroom SIMORA' }}</div>
                                @if ($jc->catatan)<small class="text-muted">{{ $jc->catatan }}</small>@endif
                            </td>
                            <td>
                                <span class="badge {{ $jc->status === 'selesai' || $jc->status === 'diterima' ? 'bg-success' : ($jc->status === 'ditolak' || $jc->status === 'dibatalkan' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                    {{ ucfirst($jc->status ?? 'menunggu') }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada jadwal janji cek motor.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        window.dataTable = $('#dataTable').DataTable({
            responsive: false,
            autoWidth: false,
            scrollX: false,
            order: [[2, "desc"]],
            pageLength: 10,
            language: {
                url: "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
            },
            columnDefs: [
                {
                    targets: [6],
                    orderable: false,
                    searchable: false
                }
            ]
        });
    });

    function filterStatus(status) {
        let table = $('#dataTable').DataTable();

        if (status === 'all') {
            table.column(4).search('').draw();
        } else {
            table.column(4).search(status).draw();
        }
    }

    function sortOrder(orderType) {
        let table = $('#dataTable').DataTable();
        table.order([2, orderType]).draw();
    }
</script>
@endpush