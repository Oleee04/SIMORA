@extends('admin.layouts.app') 

@section('judul_halaman', 'Detail Customer')
@section('breadcrumb', 'Customer / Detail')

@section('content')

<style>
    .customer-profile-page {
        padding: 4px 0 28px;
        background: transparent;
    }

    .page-header {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 22px;
        padding-bottom: 18px;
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
        font-weight: 700;
        letter-spacing: -0.2px;
    }

    .page-title p {
        margin: 5px 0 0;
        color: #8a8a8a;
        font-size: 14px;
        font-weight: 400;
    }

    .profile-panel {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 20px;
        box-shadow: none;
        overflow: hidden;
    }

    .profile-panel-header {
        padding: 20px 22px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }

    .panel-title h5 {
        margin: 0;
        color: #151515;
        font-size: 19px;
        font-weight: 700;
        letter-spacing: -0.15px;
    }

    .panel-title p {
        margin: 6px 0 0;
        color: #858585;
        font-size: 13.5px;
        font-weight: 400;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 600;
        border: 1px solid #e5e7eb;
        color: #333333;
        background: #ffffff;
        white-space: nowrap;
    }

    .status-badge i {
        color: #d71920;
        font-size: 7px;
    }

    .profile-panel-body {
        padding: 22px;
    }

    .profile-layout {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 20px;
        align-items: stretch;
    }

    .profile-side {
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        padding: 24px 20px;
        background: #ffffff;
        text-align: center;
    }

    .customer-avatar {
        width: 88px;
        height: 88px;
        border-radius: 50%;
        background: #fff1f1;
        border: 1px solid #ffd6d6;
        color: #d71920;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 34px;
        font-weight: 700;
        margin: 0 auto 16px;
        text-transform: uppercase;
        overflow: hidden;
    }

    .customer-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .profile-side h5 {
        margin: 0;
        color: #151515;
        font-size: 19px;
        font-weight: 700;
        letter-spacing: -0.15px;
        text-align: center;
        line-height: 1.35;
    }

    .profile-email {
        display: block;
        width: 100%;
        margin: 7px auto 15px;
        color: #858585;
        font-size: 13.5px;
        font-weight: 400;
        text-align: center;
        word-break: break-word;
        line-height: 1.45;
    }

    .profile-meta {
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid #eeeeee;
        display: flex;
        flex-direction: column;
        gap: 10px;
        text-align: left;
    }

    .meta-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding-bottom: 10px;
        border-bottom: 1px solid #f3f3f3;
    }

    .meta-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .meta-label {
        color: #858585;
        font-size: 12.5px;
        font-weight: 500;
    }

    .meta-value {
        color: #151515;
        font-size: 12.5px;
        font-weight: 600;
        text-align: right;
        word-break: break-word;
    }

    .profile-detail {
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        background: #ffffff;
        overflow: hidden;
    }

    .detail-header {
        padding: 17px 18px;
        border-bottom: 1px solid #e5e7eb;
        background: #ffffff;
    }

    .detail-header h5 {
        margin: 0;
        color: #151515;
        font-size: 17px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .detail-header h5 i {
        color: #d71920;
        font-size: 14px;
    }

    .detail-header p {
        margin: 6px 0 0;
        color: #8a8a8a;
        font-size: 13.5px;
        font-weight: 400;
    }

    .detail-body {
        padding: 18px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    .info-item {
        border: 1px solid #eeeeee;
        border-radius: 16px;
        padding: 15px 16px;
        background: #ffffff;
    }

    .info-item.full {
        grid-column: span 2;
    }

    .info-label {
        display: flex;
        align-items: center;
        gap: 7px;
        color: #858585;
        font-size: 12.5px;
        font-weight: 500;
        margin-bottom: 8px;
    }

    .info-label i {
        color: #d71920;
        font-size: 13px;
    }

    .info-value {
        color: #252525;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.6;
        word-break: break-word;
    }

    .info-value span {
        color: #8a8a8a;
        font-size: 12px;
        font-weight: 400;
    }

    .address-box {
        background: #fafafa;
        border: 1px solid #eeeeee;
        border-radius: 16px;
        padding: 15px;
        color: #333333;
        font-size: 14px;
        font-weight: 400;
        line-height: 1.7;
        min-height: 70px;
    }

    .action-footer {
        margin-top: 22px;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-action {
        border-radius: 11px;
        padding: 9px 15px;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: 0.2s ease;
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
    }

    .btn-back {
        background: #ffffff;
        color: #333333;
        border-color: #dddddd;
    }

    .btn-back:hover {
        background: #f5f5f5;
        color: #111111;
        text-decoration: none;
    }

    @media (max-width: 992px) {
        .profile-layout {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .page-header,
        .profile-panel-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .profile-panel-body {
            padding: 18px;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }

        .info-item.full {
            grid-column: span 1;
        }

        .meta-row {
            flex-direction: column;
            gap: 4px;
        }

        .meta-value {
            text-align: left;
        }

        .action-footer {
            justify-content: flex-start;
        }

        .btn-action {
            width: 100%;
            justify-content: center;
        }
    }
</style>

@php
    $namaCustomer = optional($customer->user)->nama ?? '-';
    $emailCustomer = optional($customer->user)->email ?? '-';
    $hpCustomer = optional($customer->user)->hp ?? '-';
    $fotoCustomer = optional($customer->user)->foto ?? null;
    $inisial = $namaCustomer !== '-' ? strtoupper(substr($namaCustomer, 0, 1)) : 'C';

    $pathFoto = $fotoCustomer ? 'img-user/' . $fotoCustomer : null;
    $fotoAda = $pathFoto && \Illuminate\Support\Facades\Storage::disk('public')->exists($pathFoto);
@endphp

<div class="customer-profile-page">

    <div class="page-header">
        <div class="page-title-wrap">
            <div class="page-icon">
                <i class="fas fa-user"></i>
            </div>

            <div class="page-title">
                <h4>Profil Pelanggan</h4>
                <p>Informasi identitas dan kontak customer.</p>
            </div>
        </div>
    </div>

    <div class="profile-panel">
        <div class="profile-panel-header">
            <div class="panel-title">
                <h5>Detail Pelanggan</h5>
                <p>Data pelanggan yang terdaftar pada sistem.</p>
            </div>

            <span class="status-badge">
                <i class="fas fa-circle"></i>
                Pelanggan Aktif
            </span>
        </div>

        <div class="profile-panel-body">
            <div class="profile-layout">

                <div class="profile-side">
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

                    <h5>{{ $namaCustomer }}</h5>

                    <div class="profile-email">
                        {{ $emailCustomer }}
                    </div>

                    <span class="status-badge">
                        <i class="fas fa-circle"></i>
                        Aktif
                    </span>

                    <div class="profile-meta">
                        <div class="meta-row">
                            <span class="meta-label">ID Customer</span>
                            <span class="meta-value">{{ $customer->id_customer ?? '-' }}</span>
                        </div>

                        <div class="meta-row">
                            <span class="meta-label">Bergabung</span>
                            <span class="meta-value">
                                {{ optional($customer->user)->created_at ? $customer->user->created_at->format('d M Y') : '-' }}
                            </span>
                        </div>

                        <div class="meta-row">
                            <span class="meta-label">Status</span>
                            <span class="meta-value">Aktif</span>
                        </div>
                    </div>
                </div>

                <div class="profile-detail">
                    <div class="detail-header">
                        <h5>
                            <i class="far fa-address-card"></i>
                            Informasi Pelanggan
                        </h5>
                        <p>Detail kontak dan alamat pelanggan.</p>
                    </div>

                    <div class="detail-body">
                        <div class="info-grid">
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="far fa-user"></i>
                                    Nama Lengkap
                                </div>

                                <div class="info-value">
                                    {{ $namaCustomer }}
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">
                                    <i class="far fa-envelope"></i>
                                    Email
                                </div>

                                <div class="info-value">
                                    {{ $emailCustomer }}
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-phone"></i>
                                    No. Handphone
                                </div>

                                <div class="info-value">
                                    {{ $hpCustomer }}
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">
                                    <i class="far fa-calendar"></i>
                                    Tanggal Bergabung
                                </div>

                                <div class="info-value">
                                    {{ optional($customer->user)->created_at ? $customer->user->created_at->format('d M Y') : '-' }}

                                    @if(optional($customer->user)->created_at)
                                        <br>
                                        <span>
                                            {{ $customer->user->created_at->diffForHumans() }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="info-item full">
                                <div class="info-label">
                                    <i class="fas fa-location-dot"></i>
                                    Alamat Pelanggan
                                </div>

                                <div class="address-box">
                                    {{ $customer->alamat ?? 'Alamat belum tersedia.' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="action-footer">
                <a href="{{ route('backend.customer.index') }}" class="btn-action btn-back">
                    <i class="fas fa-arrow-left"></i>
                    Kembali ke Daftar Customer
                </a>

                <form method="POST" action="{{ route('backend.customer.destroy', $customer->id_customer) }}" class="m-0">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="btn-action show_confirm"
                        style="background:#fff1f1;color:#d71920;border-color:#ffd6d6;"
                        data-konf-delete="{{ $namaCustomer }}"
                        data-confirm-title="Hapus akun customer?"
                        data-confirm-message="Akun customer {{ $namaCustomer }} beserta data profil dan riwayat terkait akan dihapus permanen."
                        data-confirm-button="Ya, hapus permanen"
                    >
                        <i class="fas fa-trash"></i>
                        Hapus Akun Customer
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>

@endsection