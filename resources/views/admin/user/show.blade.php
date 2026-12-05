@extends('admin.layouts.app')

@section('content')
@php
    $roleLabel = (string) $targetUser->role === '1' ? 'Super Admin' : $targetUser->roleLabel();
    $profile = $targetUser->showroomProfile;
@endphp

<style>
    .user-detail-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .user-detail-actions {
        display: flex;
        gap: 9px;
        flex-wrap: wrap;
    }

    .user-detail-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 22px;
        margin-bottom: 16px;
    }

    .user-detail-summary {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .user-detail-avatar {
        width: 76px;
        height: 76px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #fecaca;
        background: #f3f4f6;
        flex: 0 0 auto;
    }

    .user-detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .user-detail-field {
        padding: 13px 14px;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        min-width: 0;
    }

    .user-detail-label {
        display: block;
        color: #6b7280;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .user-detail-value {
        color: #111827;
        font-size: 14px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    @media (max-width: 640px) {
        .user-detail-grid {
            grid-template-columns: 1fr;
        }

        .user-detail-summary {
            align-items: flex-start;
        }
    }
</style>

<div class="container-fluid">
    <div class="user-detail-header">
        <div>
            <h3 style="margin:0;color:#111827;font-size:23px;font-weight:900;">Detail Pengguna</h3>
            <p style="margin:6px 0 0;color:#6b7280;">Informasi akun dan profil yang terhubung.</p>
        </div>
        <div class="user-detail-actions">
            <a href="{{ route($backRoute) }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            @if (!$targetUser->isPenjual() || (int) $targetUser->status !== 0)
                <a href="{{ route('backend.user.edit', $targetUser->id_user) }}" class="btn btn-danger">
                    <i class="fas fa-pen"></i> Ubah Data
                </a>
            @endif
            @if ($targetUser->isPenjual() && (int) $targetUser->status === 0)
                <form method="POST" action="{{ route('backend.showroom.restore', $targetUser->id_user) }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-rotate-left"></i> Pulihkan Showroom
                    </button>
                </form>
            @endif
            @if ($targetUser->id_user !== auth()->user()->id_user)
                <form method="POST" action="{{ route('backend.user.destroy', $targetUser->id_user) }}" class="m-0">
                    @csrf
                    @method('DELETE')
                    @if ($targetUser->isPenjual())
                        <input type="hidden" name="force" value="1">
                    @endif
                    <button
                        type="submit"
                        class="btn btn-outline-danger show_confirm"
                        data-konf-delete="{{ $targetUser->nama }}"
                        @if ($targetUser->isPenjual())
                            data-confirm-title="Hapus permanen akun showroom?"
                            data-confirm-message="Akun showroom {{ $profile->nama_showroom ?? $targetUser->nama }}, seluruh produk, foto, dokumen, chat, dan riwayat terkait akan dihapus permanen!"
                            data-confirm-button="Ya, hapus permanen"
                        @endif
                    >
                        <i class="fas fa-trash"></i> {{ $targetUser->isPenjual() ? 'Hapus Permanen' : 'Hapus Akun' }}
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="user-detail-card">
        <div class="user-detail-summary">
            <img class="user-detail-avatar"
                 src="{{ $targetUser->foto ? asset('storage/img-user/' . $targetUser->foto) : asset('storage/img-user/img-default.jpg') }}"
                 alt="Foto {{ $targetUser->nama }}"
                 onerror="this.onerror=null;this.src='{{ asset('image/no-image.png') }}';">
            <div>
                <h4 style="margin:0 0 5px;color:#111827;font-size:19px;font-weight:900;">{{ $targetUser->nama }}</h4>
                <div style="color:#6b7280;font-size:13px;">{{ $targetUser->email }}</div>
                <span class="badge badge-secondary" style="margin-top:8px;">{{ $roleLabel }}</span>
            </div>
        </div>
    </div>

    <div class="user-detail-card">
        <h5 style="margin:0 0 15px;color:#111827;font-size:16px;font-weight:800;">Informasi Akun</h5>
        <div class="user-detail-grid">
            <div class="user-detail-field">
                <span class="user-detail-label">ID Pengguna</span>
                <span class="user-detail-value">{{ $targetUser->id_user }}</span>
            </div>
            <div class="user-detail-field">
                <span class="user-detail-label">Nomor HP / WhatsApp</span>
                <span class="user-detail-value">{{ $targetUser->hp ?: '-' }}</span>
            </div>
            <div class="user-detail-field">
                <span class="user-detail-label">Status Akun</span>
                <span class="user-detail-value">{{ (int) $targetUser->status === 1 ? 'Aktif' : 'Nonaktif' }}</span>
            </div>
            <div class="user-detail-field">
                <span class="user-detail-label">Verifikasi Showroom</span>
                <span class="user-detail-value">
                    {{ $targetUser->isPenjual() ? ($targetUser->is_verified ? 'Terverifikasi' : 'Belum terverifikasi') : '-' }}
                </span>
            </div>
        </div>
    </div>

    @if ($targetUser->isPenjual())
        <div class="user-detail-card">
            <h5 style="margin:0 0 15px;color:#111827;font-size:16px;font-weight:800;">Profil Showroom</h5>
            <div class="user-detail-grid">
                <div class="user-detail-field">
                    <span class="user-detail-label">Nama Showroom</span>
                    <span class="user-detail-value">{{ $profile->nama_showroom ?? $targetUser->nama }}</span>
                </div>
                <div class="user-detail-field">
                    <span class="user-detail-label">Kota</span>
                    <span class="user-detail-value">{{ $profile->kota ?? '-' }}</span>
                </div>
                <div class="user-detail-field">
                    <span class="user-detail-label">Alamat</span>
                    <span class="user-detail-value">{{ $profile->alamat ?? '-' }}</span>
                </div>
                <div class="user-detail-field">
                    <span class="user-detail-label">Jam Operasional</span>
                    <span class="user-detail-value">{{ $profile->jam_operasional ?? '-' }}</span>
                </div>
                <div class="user-detail-field">
                    <span class="user-detail-label">Kontak WhatsApp Showroom</span>
                    <span class="user-detail-value">{{ $profile->kontak_wa ?? $targetUser->hp ?? '-' }}</span>
                </div>
                <div class="user-detail-field">
                    <span class="user-detail-label">Jumlah Produk</span>
                    <span class="user-detail-value">{{ $produkCount }}</span>
                </div>
            </div>
        </div>
    @elseif ($targetUser->customer)
        <div class="user-detail-card">
            <h5 style="margin:0 0 15px;color:#111827;font-size:16px;font-weight:800;">Profil Customer</h5>
            <div class="user-detail-grid">
                <div class="user-detail-field">
                    <span class="user-detail-label">ID Customer</span>
                    <span class="user-detail-value">{{ $targetUser->customer->id_customer }}</span>
                </div>
                <div class="user-detail-field">
                    <span class="user-detail-label">Alamat</span>
                    <span class="user-detail-value">{{ $targetUser->customer->alamat ?: '-' }}</span>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
