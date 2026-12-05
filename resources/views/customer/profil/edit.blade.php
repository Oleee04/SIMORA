@extends('layouts.app')

@section('content')

@php
    $namaUser = $edit->user->nama ?? 'User';
    $namaParts = preg_split('/\s+/', trim($namaUser));
    $initials = '';

    foreach ($namaParts as $part) {
        if ($part !== '') {
            $initials .= strtoupper(substr($part, 0, 1));
        }

        if (strlen($initials) >= 2) {
            break;
        }
    }

    if ($initials === '') {
        $initials = 'U';
    }
@endphp

<style>
    .account-page {
        --ap-surface: #141418;
        --ap-surface-2: #1b1b22;
        --ap-surface-hover: #22222b;
        --ap-input: #0e0e12;
        --ap-border: rgba(255, 255, 255, .10);
        --ap-border-soft: rgba(255, 255, 255, .07);
        --ap-text: #f8fafc;
        --ap-text-sub: #cbd5e1;
        --ap-text-muted: #94a3b8;
        --ap-shadow: 0 16px 36px rgba(0, 0, 0, .38);
        --ap-red-soft: rgba(225, 29, 46, .14);
        --ap-red-border: rgba(225, 29, 46, .35);
        --ap-profile-bg: linear-gradient(135deg, rgba(225, 29, 46, .14), rgba(20, 20, 24, 1) 52%), #141418;
        --ap-photo-bg: linear-gradient(135deg, rgba(225, 29, 46, .22), #1b1b22);
        --ap-green-bg: rgba(22, 163, 74, .16);
        --ap-green-text: #4ade80;
        --ap-green-border: rgba(22, 163, 74, .35);
        padding: 10px 0 38px;
    }

    html[data-theme="light"] .account-page {
        --ap-surface: #ffffff;
        --ap-surface-2: #f8fafc;
        --ap-surface-hover: #f1f5f9;
        --ap-input: #ffffff;
        --ap-border: #e2e8f0;
        --ap-border-soft: #f1f5f9;
        --ap-text: #0f172a;
        --ap-text-sub: #334155;
        --ap-text-muted: #64748b;
        --ap-shadow: 0 12px 28px rgba(15, 23, 42, .06);
        --ap-red-soft: #fff1f2;
        --ap-red-border: #f4d7d9;
        --ap-profile-bg: linear-gradient(135deg, rgba(225, 29, 46, .06), #ffffff 48%), #ffffff;
        --ap-photo-bg: linear-gradient(135deg, #fff5f5, #ffffff);
        --ap-green-bg: #f2fff6;
        --ap-green-text: #16813a;
        --ap-green-border: #bfe8cb;
    }

    .account-header {
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }

    .account-title {
        margin: 0 0 8px;
        color: var(--ap-text) !important;
        font-size: 32px;
        font-weight: 900;
        line-height: 1.2;
        letter-spacing: -1px;
    }

    .account-title span {
        color: #e11d2e;
    }

    .account-subtitle {
        margin: 0;
        color: var(--ap-text-muted);
        font-size: 14px;
        font-weight: 500;
    }

    .btn-back-account {
        height: 42px;
        padding: 0 16px;
        border-radius: 13px;
        background: var(--ap-surface-2);
        border: 1px solid var(--ap-red-border);
        color: #ff5b69 !important;
        font-size: 13px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none !important;
        transition: .22s ease;
        white-space: nowrap;
    }

    html[data-theme="light"] .btn-back-account {
        background: #ffffff;
        color: #c40812 !important;
    }

    .btn-back-account:hover {
        background: #e11d2e;
        border-color: #e11d2e;
        color: #fff !important;
        transform: translateY(-1px);
    }

    .alert-account {
        margin-bottom: 18px;
        padding: 14px 16px;
        border-radius: 14px;
        font-size: 14px;
        font-weight: 700;
        line-height: 1.5;
    }

    .alert-success-account {
        background: var(--ap-green-bg);
        color: var(--ap-green-text);
        border: 1px solid var(--ap-green-border);
    }

    .alert-danger-account {
        background: var(--ap-red-soft);
        color: #ff5b69;
        border: 1px solid var(--ap-red-border);
    }

    html[data-theme="light"] .alert-danger-account {
        color: #c40812;
    }

    .alert-danger-account ul {
        margin: 0;
        padding-left: 18px;
    }

    .account-card {
        background: var(--ap-surface);
        border: 1px solid var(--ap-border);
        border-radius: 24px;
        box-shadow: var(--ap-shadow);
        overflow: hidden;
    }

    .profile-section {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        padding: 26px;
        border-bottom: 1px solid var(--ap-border);
        background: var(--ap-profile-bg);
    }

    .profile-left {
        display: flex;
        align-items: center;
        gap: 18px;
        min-width: 0;
    }

    .profile-photo-wrap {
        width: 96px;
        height: 96px;
        flex: 0 0 96px;
        border-radius: 24px;
        overflow: hidden;
        background: var(--ap-photo-bg);
        border: 1px solid var(--ap-red-border);
        box-shadow: 0 10px 22px rgba(225, 29, 46, .16);
    }

    .profile-photo {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .profile-photo-empty {
        width: 100%;
        height: 100%;
        background: var(--ap-photo-bg);
        color: #ff4757;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        font-weight: 900;
        letter-spacing: .5px;
    }

    html[data-theme="light"] .profile-photo-empty {
        color: #e11d2e;
    }

    .profile-info {
        min-width: 0;
    }

    .profile-name {
        margin: 0 0 6px;
        color: var(--ap-text) !important;
        font-size: 22px;
        font-weight: 900;
        line-height: 1.25;
        word-break: break-word;
    }

    .profile-email {
        margin: 0 0 10px;
        color: var(--ap-text-muted);
        font-size: 14px;
        font-weight: 600;
        word-break: break-word;
    }

    .profile-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-height: 26px;
        padding: 0 11px;
        border-radius: 999px;
        background: var(--ap-red-soft);
        border: 1px solid var(--ap-red-border);
        color: #ff5b69;
        font-size: 12px;
        font-weight: 800;
    }

    html[data-theme="light"] .profile-badge {
        background: #fff;
        color: #c40812;
    }

    .profile-right {
        width: 100%;
        max-width: 280px;
    }

    .upload-box {
        padding: 14px;
        border-radius: 18px;
        border: 1px dashed var(--ap-red-border);
        background: var(--ap-surface-2);
    }

    .upload-label {
        display: block;
        margin-bottom: 8px;
        color: var(--ap-text) !important;
        font-size: 13px;
        font-weight: 800;
    }

    .upload-help {
        margin: 8px 0 0;
        color: var(--ap-text-muted);
        font-size: 12px;
        font-weight: 500;
        line-height: 1.45;
    }

    .file-input {
        width: 100%;
        min-height: 42px;
        padding: 8px 10px;
        border: 1px solid var(--ap-border);
        border-radius: 12px;
        background: var(--ap-input);
        color: var(--ap-text-sub);
        font-size: 12.5px;
        outline: none;
    }

    .file-input::file-selector-button {
        margin-right: 10px;
        padding: 5px 10px;
        border: 1px solid var(--ap-border);
        border-radius: 8px;
        background: var(--ap-surface-2);
        color: var(--ap-text);
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .file-input:focus {
        border-color: #e11d2e;
        box-shadow: 0 0 0 3px rgba(225, 29, 46, .18);
    }

    .form-section {
        padding: 26px;
    }

    .form-title-wrap {
        margin-bottom: 22px;
    }

    .form-title {
        margin: 0 0 6px;
        color: var(--ap-text) !important;
        font-size: 21px;
        font-weight: 900;
    }

    .form-desc {
        margin: 0;
        color: var(--ap-text-muted);
        font-size: 13.5px;
        font-weight: 500;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .form-group-modern.full {
        grid-column: 1 / -1;
    }

    .form-label-modern {
        display: block;
        margin-bottom: 8px;
        color: var(--ap-text-sub) !important;
        font-size: 13px;
        font-weight: 800;
    }

    .form-control-modern {
        width: 100%;
        height: 48px;
        padding: 0 15px;
        border: 1px solid var(--ap-border);
        border-radius: 14px;
        background: var(--ap-input);
        color: var(--ap-text);
        font-size: 14px;
        font-weight: 600;
        outline: none;
        transition: .22s ease;
    }

    textarea.form-control-modern {
        height: 112px;
        padding: 14px 15px;
        resize: vertical;
        line-height: 1.55;
    }

    .form-control-modern:focus {
        border-color: #e11d2e;
        box-shadow: 0 0 0 3px rgba(225, 29, 46, .20);
    }

    .form-control-modern::placeholder {
        color: var(--ap-text-muted);
        font-weight: 500;
    }

    .invalid-feedback-account {
        display: block;
        margin-top: 7px;
        color: #ff5b69;
        font-size: 12px;
        font-weight: 800;
    }

    html[data-theme="light"] .invalid-feedback-account {
        color: #c40812;
    }

    .form-actions {
        margin-top: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding-top: 20px;
        border-top: 1px solid var(--ap-border);
    }

    .form-note {
        margin: 0;
        color: var(--ap-text-muted);
        font-size: 12.5px;
        font-weight: 500;
        line-height: 1.5;
    }

    .btn-save-account {
        min-width: 176px;
        height: 46px;
        padding: 0 22px;
        border: none;
        border-radius: 14px;
        background: linear-gradient(135deg, #ff2436 0%, #dc2626 100%);
        color: #fff;
        font-size: 14px;
        font-weight: 900;
        cursor: pointer;
        transition: .22s ease;
        box-shadow: 0 10px 22px rgba(225, 29, 46, .26);
    }

    .btn-save-account:hover {
        background: linear-gradient(135deg, #d90812 0%, #b70710 100%);
        transform: translateY(-1px);
        box-shadow: 0 12px 24px rgba(225, 29, 46, .34);
    }

    @media (max-width: 768px) {
        .profile-section {
            flex-direction: column;
            align-items: flex-start;
        }

        .profile-right {
            max-width: none;
        }

        .form-actions {
            align-items: stretch;
            flex-direction: column;
        }

        .btn-save-account {
            width: 100%;
        }
    }

    @media (max-width: 576px) {
        .account-page {
            padding-top: 4px;
        }

        .account-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .btn-back-account {
            width: 100%;
        }

        .account-title {
            font-size: 27px;
        }

        .profile-section,
        .form-section {
            padding: 18px;
        }

        .profile-left {
            align-items: flex-start;
            gap: 14px;
        }

        .profile-photo-wrap {
            width: 78px;
            height: 78px;
            flex-basis: 78px;
            border-radius: 20px;
        }

        .profile-photo-empty {
            font-size: 24px;
        }

        .profile-name {
            font-size: 18px;
        }

        .profile-email {
            font-size: 13px;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="account-page">

    <div class="account-header">
        <div>
            <h2 class="account-title">
                Akun <span>Saya</span>
            </h2>
            <p class="account-subtitle">
                Kelola informasi pribadi, alamat, dan foto profil Anda.
            </p>
        </div>

        <a href="{{ route('beranda') }}" class="btn-back-account">
            <i class="fa fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    @if(session()->has('success'))
        <div class="alert-account alert-success-account">
            {{ session('success') }}
        </div>
    @endif

    @if(session()->has('msgError'))
        <div class="alert-account alert-danger-account">
            {{ session('msgError') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert-account alert-danger-account">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('customer.updateakun', ['id_user' => $edit->user->id_user]) }}" method="post" enctype="multipart/form-data">
        @method('put')
        @csrf

        <div class="account-card">

            <div class="profile-section">
                <div class="profile-left">
                    <div class="profile-photo-wrap">
                        @if ($edit->user->foto)
                            <img
                                src="{{ asset('storage/img-customer/' . $edit->user->foto) }}"
                                id="foto-preview"
                                class="profile-photo"
                                alt="Foto Profil"
                            >
                        @else
                            <div id="foto-preview" class="profile-photo-empty">
                                {{ $initials }}
                            </div>
                        @endif
                    </div>

                    <div class="profile-info">
                        <h3 class="profile-name">{{ $edit->user->nama }}</h3>
                        <p class="profile-email">{{ $edit->user->email }}</p>

                        <span class="profile-badge">
                            Customer SIMORA
                        </span>
                    </div>
                </div>

                <div class="profile-right">
                    <div class="upload-box">
                        <label class="upload-label">Ubah Foto Profil</label>
                        <input
                            type="file"
                            name="foto"
                            id="foto-input"
                            class="file-input @error('foto') is-invalid @enderror"
                            accept="image/*"
                            onchange="previewFoto()"
                        >

                        <p class="upload-help">
                            Gunakan foto JPG, JPEG, PNG, atau GIF. Maksimal 1 MB.
                        </p>

                        @error('foto')
                            <span class="invalid-feedback-account">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-section">
                <div class="form-title-wrap">
                    <h3 class="form-title">Informasi Pribadi</h3>
                    <p class="form-desc">
                        Pastikan data akun Anda sudah benar agar proses pemesanan lebih mudah.
                    </p>
                </div>

                <div class="form-grid">

                    <div class="form-group-modern">
                        <label class="form-label-modern">Nama</label>
                        <input
                            type="text"
                            name="nama"
                            value="{{ old('nama', $edit->user->nama) }}"
                            class="form-control-modern @error('nama') is-invalid @enderror"
                            placeholder="Masukkan nama"
                            required
                        >
                        @error('nama')
                            <span class="invalid-feedback-account">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group-modern">
                        <label class="form-label-modern">Email</label>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email', $edit->user->email) }}"
                            class="form-control-modern @error('email') is-invalid @enderror"
                            placeholder="Masukkan email"
                            required
                        >
                        @error('email')
                            <span class="invalid-feedback-account">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group-modern">
                        <label class="form-label-modern">Nomor HP</label>
                        <input
                            type="text"
                            onkeypress="return hanyaAngka(event)"
                            name="hp"
                            value="{{ old('hp', $edit->user->hp) }}"
                            class="form-control-modern @error('hp') is-invalid @enderror"
                            placeholder="Contoh: 081234567890"
                            required
                        >
                        @error('hp')
                            <span class="invalid-feedback-account">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group-modern">
                        <label class="form-label-modern">Kode Pos</label>
                        <input
                            type="text"
                            onkeypress="return hanyaAngka(event)"
                            name="kode_pos"
                            value="{{ old('kode_pos', $edit->kode_pos) }}"
                            class="form-control-modern @error('kode_pos') is-invalid @enderror"
                            placeholder="Masukkan kode pos"
                        >
                        @error('kode_pos')
                            <span class="invalid-feedback-account">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group-modern full">
                        <label class="form-label-modern">Alamat</label>
                        <textarea
                            name="alamat"
                            class="form-control-modern @error('alamat') is-invalid @enderror"
                            placeholder="Masukkan alamat lengkap"
                        >{{ old('alamat', $edit->alamat) }}</textarea>
                        @error('alamat')
                            <span class="invalid-feedback-account">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="form-actions">
                    <p class="form-note">
                        Perubahan data akan digunakan untuk kebutuhan akun dan pemesanan.
                    </p>

                    <button type="submit" class="btn-save-account">
                        Simpan Perubahan
                    </button>
                </div>
            </div>

        </div>
    </form>

    <div class="account-card" style="margin-top:22px;border-color:var(--ap-red-border);">
        <div class="form-section">
            <div class="form-title-wrap" style="margin-bottom:16px;">
                <h3 class="form-title" style="color:#e11d2e !important;">Hapus Akun Saya</h3>
                <p class="form-desc">
                    Menghapus akun akan menghapus permanen profil, daftar favorit, pencarian tersimpan, dan riwayat chat Anda. Pastikan tidak ada transaksi aktif sebelum melanjutkan.
                </p>
            </div>

            <form action="{{ route('customer.akun.destroy', ['id_user' => $edit->user->id_user]) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus akun Anda secara permanen? Tindakan ini tidak dapat dibatalkan.');">
                @csrf
                @method('DELETE')

                <div class="form-grid">
                    <div class="form-group-modern full">
                        <label class="form-label-modern">Ketik <strong>HAPUS</strong> untuk konfirmasi penghapusan akun</label>
                        <input
                            type="text"
                            name="confirmation"
                            class="form-control-modern"
                            placeholder="HAPUS"
                            required
                        >
                        @error('confirmation')
                            <span class="invalid-feedback-account">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-actions" style="margin-top:18px;padding-top:16px;">
                    <p class="form-note">Akun yang sudah dihapus tidak dapat dipulihkan kembali.</p>
                    <button type="submit" class="btn-save-account" style="background:#991b1b;">
                        Hapus Akun Permanen
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
    function previewFoto() {
        const input = document.getElementById('foto-input');
        const previewWrap = document.querySelector('.profile-photo-wrap');

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                previewWrap.innerHTML = `
                    <img
                        src="${e.target.result}"
                        id="foto-preview"
                        class="profile-photo"
                        alt="Foto Profil"
                    >
                `;
            }

            reader.readAsDataURL(input.files[0]);
        }
    }

    function hanyaAngka(event) {
        const charCode = event.which ? event.which : event.keyCode;

        if (charCode > 31 && (charCode < 48 || charCode > 57)) {
            return false;
        }

        return true;
    }
</script>

@endsection