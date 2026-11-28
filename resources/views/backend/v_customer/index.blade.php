@extends('backend.v_layouts.app')

@section('content')

<style>
    .customer-page {
        padding: 4px 0 28px;
        background: transparent;
    }

    .page-header {
        display: flex;
        justify-content: flex-start;
        align-items: center;
        gap: 16px;
        margin-bottom: 24px;
        padding-bottom: 20px;
        border-bottom: 1px solid #e5e7eb;
    }

    .page-title-wrap {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .page-icon {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        background: #fff1f1;
        color: #d71920;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .page-title h4 {
        margin: 0;
        color: #151515;
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.25px;
    }

    .page-title p {
        margin: 6px 0 0;
        color: #7b7b7b;
        font-size: 14px;
        font-weight: 500;
    }

    .customer-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 20px;
        box-shadow: none;
        overflow: hidden;
    }

    .customer-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }

    .customer-card-title h5 {
        margin: 0;
        color: #151515;
        font-size: 19px;
        font-weight: 800;
        letter-spacing: -0.18px;
    }

    .customer-card-title p {
        margin: 6px 0 0;
        color: #858585;
        font-size: 13.5px;
        font-weight: 500;
    }

    .customer-total {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: 1px solid #e5e7eb;
        border-radius: 999px;
        padding: 8px 13px;
        color: #333333;
        background: #ffffff;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
    }

    .customer-total i {
        color: #d71920;
        font-size: 12px;
    }

    .customer-card-body {
        padding: 18px 22px 22px;
    }

    .customer-table {
        width: 100%;
        margin-bottom: 0;
        border-collapse: collapse;
    }

    .customer-table thead th {
        background: #ffffff;
        color: #7b7b7b;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.35px;
        padding: 15px 13px;
        border-top: none;
        border-bottom: 1px solid #eeeeee;
        white-space: nowrap;
    }

    .customer-table tbody td {
        padding: 15px 13px;
        border-top: none;
        border-bottom: 1px solid #f3f3f3;
        vertical-align: middle;
        color: #333333;
        font-size: 14px;
        font-weight: 500;
    }

    .customer-table tbody tr:last-child td {
        border-bottom: none;
    }

    .customer-table tbody tr:hover {
        background: #fafafa;
    }

    .row-number {
        width: 31px;
        height: 31px;
        border-radius: 10px;
        background: #f5f5f5;
        color: #555555;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 700;
    }

    .customer-profile {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 200px;
    }

    .customer-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #fff1f1;
        border: 1px solid #ffd6d6;
        color: #d71920;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        font-weight: 800;
        flex-shrink: 0;
        text-transform: uppercase;
        overflow: hidden;
    }

    .customer-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .customer-name {
        color: #151515;
        font-size: 14px;
        font-weight: 800;
        line-height: 1.3;
    }

    .customer-sub {
        display: block;
        color: #9a9a9a;
        font-size: 12px;
        font-weight: 600;
        margin-top: 2px;
    }

    .customer-email {
        color: #555555;
        font-size: 13.5px;
        font-weight: 600;
        word-break: break-word;
    }

    .action-buttons {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .btn-action {
        border-radius: 10px;
        padding: 7px 11px;
        font-size: 12px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: 0.2s ease;
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
        white-space: nowrap;
        box-shadow: none;
    }

    .btn-detail {
        background: #151515;
        color: #ffffff;
        border-color: #151515;
    }

    .btn-detail:hover {
        background: #d71920;
        border-color: #d71920;
        color: #ffffff;
        text-decoration: none;
    }

    .btn-delete {
        background: #ffffff;
        color: #d71920;
        border-color: #ffd6d6;
    }

    .btn-delete:hover {
        background: #fff1f1;
        color: #d71920;
        text-decoration: none;
    }

    .empty-state {
        padding: 34px 16px;
        text-align: center;
        color: #8a8a8a;
        font-size: 14px;
        font-weight: 600;
    }

    .dataTables_length,
    .dataTables_filter {
        padding: 8px 0 14px;
        color: #777777;
        font-size: 13px;
        font-weight: 500;
    }

    .dataTables_filter input {
        border: 1px solid #dddddd;
        border-radius: 10px;
        padding: 7px 11px;
        margin-left: 8px;
        outline: none;
        font-size: 13px;
        font-weight: 500;
        box-shadow: none;
    }

    .dataTables_filter input:focus {
        border-color: #d71920;
        box-shadow: none;
    }

    .dataTables_length select {
        border: 1px solid #dddddd;
        border-radius: 9px;
        padding: 5px 7px;
        margin: 0 6px;
        outline: none;
        font-size: 13px;
        font-weight: 500;
        box-shadow: none;
    }

    .dataTables_info {
        padding-top: 13px;
        color: #888888;
        font-size: 13px;
        font-weight: 500;
    }

    .dataTables_paginate {
        padding-top: 10px;
    }

    .page-link {
        border-radius: 9px !important;
        margin: 0 3px;
        color: #333333;
        border-color: #e5e5e5;
        font-size: 13px;
        font-weight: 600;
        box-shadow: none !important;
    }

    .page-item.active .page-link {
        background-color: #151515;
        border-color: #151515;
        color: #ffffff;
    }

    .page-link:hover {
        color: #d71920;
    }

    @media (max-width: 768px) {
        .page-header,
        .customer-card-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .customer-card-body {
            padding: 14px;
        }

        .customer-table {
            min-width: 680px;
        }

        .action-buttons {
            flex-direction: column;
            align-items: stretch;
        }

        .btn-action {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="customer-page">

    <div class="page-header">
        <div class="page-title-wrap">
            <div class="page-icon">
                <i class="fas fa-users"></i>
            </div>

            <div class="page-title">
                <h4>{{ $judul ?? 'Data Customer' }}</h4>
                <p>Kelola data customer yang terdaftar pada sistem.</p>
            </div>
        </div>
    </div>

    <div class="customer-card">
        <div class="customer-card-header">
            <div class="customer-card-title">
                <h5>Daftar Pelanggan</h5>
                <p>Data customer yang pernah melakukan pendaftaran atau transaksi.</p>
            </div>

            <div class="customer-total">
                <i class="fas fa-user-check"></i>
                {{ $index->count() }} Customer
            </div>
        </div>

        <div class="customer-card-body">
            <div class="table-responsive">
                <table id="zero_config" class="table customer-table">
                    <thead>
                        <tr>
                            <th width="70">No</th>
                            <th>Pelanggan</th>
                            <th>Email</th>
                            <th class="text-center" width="180">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($index as $row)
                            @php
                                $namaCustomer = optional($row->user)->nama ?? '-';
                                $emailCustomer = optional($row->user)->email ?? '-';
                                $fotoCustomer = optional($row->user)->foto ?? null;
                                $inisial = $namaCustomer !== '-' ? strtoupper(substr($namaCustomer, 0, 1)) : 'C';

                                $pathFoto = $fotoCustomer ? 'img-user/' . $fotoCustomer : null;
                                $fotoAda = $pathFoto && \Illuminate\Support\Facades\Storage::disk('public')->exists($pathFoto);
                            @endphp

                            <tr>
                                <td>
                                    <span class="row-number">{{ $loop->iteration }}</span>
                                </td>

                                <td>
                                    <div class="customer-profile">
                                        <div class="customer-avatar">
                                            @if ($fotoAda)
                                                <img
                                                    src="{{ asset('storage/' . $pathFoto) }}"
                                                    alt="{{ $namaCustomer }}"
                                                >
                                            @else
                                                {{ $inisial }}
                                            @endif
                                        </div>

                                        <div>
                                            <div class="customer-name">
                                                {{ $namaCustomer }}
                                                @if ($row->user && $row->user->is_verified)
                                                    <span class="badge bg-success ms-1" style="font-size:10.5px;"><i class="fas fa-check-circle"></i> Penjual Terverifikasi</span>
                                                @endif
                                            </div>

                                            <span class="customer-sub">
                                                ID Customer: {{ $row->id_customer }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="customer-email">
                                        {{ $emailCustomer }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <div class="action-buttons">
                                        <a
                                            href="{{ route('backend.customer.show', $row->id_customer) }}"
                                            class="btn-action btn-detail"
                                            title="Lihat Detail"
                                        >
                                            <i class="far fa-eye"></i>
                                            Detail
                                        </a>

                                        @if ($row->user)
                                            <form method="POST" action="{{ route('backend.user.verify', $row->user->id_user) }}" class="m-0">
                                                @csrf
                                                <button type="submit" class="btn-action" style="background:{{ $row->user->is_verified ? '#ecfdf5' : '#fef2f2' }};color:{{ $row->user->is_verified ? '#047857' : '#dc2626' }};border:1px solid {{ $row->user->is_verified ? '#a7f3d0' : '#fecaca' }};" title="{{ $row->user->is_verified ? 'Cabut Verifikasi Penjual' : 'Verifikasi Penjual' }}">
                                                    <i class="fas fa-user-check"></i>
                                                    {{ $row->user->is_verified ? 'Terverifikasi' : 'Verifikasi' }}
                                                </button>
                                            </form>
                                        @endif

                                        <form method="POST" action="{{ route('backend.customer.destroy', $row->id_customer) }}" class="m-0">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-action btn-delete show_confirm" data-konf-delete="{{ $namaCustomer }}">
                                                <i class="fas fa-trash"></i>
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state">
                                        Belum ada data customer.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#zero_config').DataTable({
            responsive: true,
            autoWidth: false,
            pageLength: 10,
            language: {
                search: "Cari:",
                searchPlaceholder: "Cari customer...",
                lengthMenu: "Tampilkan _MENU_ data",
                zeroRecords: "Tidak ditemukan data customer",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data yang ditampilkan",
                infoFiltered: "(difilter dari _MAX_ total data)",
                paginate: {
                    previous: "Sebelumnya",
                    next: "Berikutnya"
                }
            },
            columnDefs: [
                {
                    targets: [3],
                    orderable: false,
                    searchable: false
                }
            ]
        });
    });
</script>
@endpush