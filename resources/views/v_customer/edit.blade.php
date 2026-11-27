@extends('v_layouts.app')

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
        padding: 10px 0 34px;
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
        color: #111;
        font-size: 32px;
        font-weight: 900;
        line-height: 1.2;
        letter-spacing: -1px;
    }

    .account-title span {
        color: #e50914;
    }

    .account-subtitle {
        margin: 0;
        color: #777;
        font-size: 14px;
        font-weight: 600;
    }

    .btn-back-account {
        height: 42px;
        padding: 0 16px;
        border-radius: 13px;
        background: #fff;
        border: 1px solid #f4d7d9;
        color: #c40812 !important;
        font-size: 13px;
        font-weight: 900;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none !important;
        transition: .22s ease;
        box-shadow: 0 8px 18px rgba(229, 9, 20, .06);
        white-space: nowrap;
    }

    .btn-back-account:hover {
        background: #e50914;
        border-color: #e50914;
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
        background: #f2fff6;
        color: #16813a;
        border: 1px solid #bfe8cb;
    }

    .alert-danger-account {
        background: #fff3f4;
        color: #c40812;
        border: 1px solid #f1b8bc;
    }

    .alert-danger-account ul {
        margin: 0;
        padding-left: 18px;
    }

    .account-card {
        background: #fff;
        border: 1px solid #ececec;
        border-radius: 24px;
        box-shadow: 0 12px 28px rgba(0, 0, 0, .055);
        overflow: hidden;
    }

    .profile-section {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        padding: 26px;
        border-bottom: 1px solid #f0f0f0;
        background:
            linear-gradient(135deg, rgba(229, 9, 20, .06), rgba(255, 255, 255, 1) 48%),
            #fff;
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
        background: #fff5f5;
        border: 1px solid #f4d7d9;
        box-shadow: 0 10px 22px rgba(229, 9, 20, .08);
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
        background: linear-gradient(135deg, #fff5f5, #ffffff);
        color: #e50914;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        font-weight: 900;
        letter-spacing: .5px;
    }

    .profile-info {
        min-width: 0;
    }

    .profile-name {
        margin: 0 0 6px;
        color: #111;
        font-size: 22px;
        font-weight: 900;
        line-height: 1.25;
        word-break: break-word;
    }

    .profile-email {
        margin: 0 0 10px;
        color: #777;
        font-size: 14px;
        font-weight: 600;
        word-break: break-word;
    }

    .profile-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-height: 26px;
        padding: 0 10px;
        border-radius: 999px;
        background: #fff;
        border: 1px solid #f4d7d9;
        color: #c40812;
        font-size: 12px;
        font-weight: 800;
    }

    .profile-right {
        width: 100%;
        max-width: 260px;
    }

    .upload-box {
        padding: 14px;
        border-radius: 18px;
        border: 1px dashed #efb6ba;
        background: rgba(255, 255, 255, .78);
    }

    .upload-label {
        display: block;
        margin-bottom: 8px;
        color: #111;
        font-size: 13px;
        font-weight: 900;
    }

    .upload-help {
        margin: 8px 0 0;
        color: #888;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.45;
    }

    .file-input {
        width: 100%;
        min-height: 42px;
        padding: 8px 10px;
        border: 1px solid #dedede;
        border-radius: 12px;
        background: #fff;
        color: #555;
        font-size: 13px;
        outline: none;
    }

    .file-input:focus {
        border-color: #e50914;
        box-shadow: 0 0 0 4px rgba(229, 9, 20, .07);
    }

    .form-section {
        padding: 26px;
    }

    .form-title-wrap {
        margin-bottom: 22px;
    }

    .form-title {
        margin: 0 0 6px;
        color: #111;
        font-size: 21px;
        font-weight: 900;
    }

    .form-desc {
        margin: 0;
        color: #888;
        font-size: 13px;
        font-weight: 600;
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
        color: #222;
        font-size: 13px;
        font-weight: 900;
    }

    .form-control-modern {
        width: 100%;
        height: 48px;
        padding: 0 15px;
        border: 1px solid #dedede;
        border-radius: 14px;
        background: #fff;
        color: #111;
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
        border-color: #e50914;
        box-shadow: 0 0 0 4px rgba(229, 9, 20, .07);
    }

    .form-control-modern::placeholder {
        color: #aaa;
        font-weight: 500;
    }

    .invalid-feedback-account {
        display: block;
        margin-top: 7px;
        color: #c40812;
        font-size: 12px;
        font-weight: 800;
    }

    .form-actions {
        margin-top: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding-top: 20px;
        border-top: 1px solid #f2f2f2;
    }

    .form-note {
        margin: 0;
        color: #888;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.5;
    }

    .btn-save-account {
        min-width: 170px;
        height: 46px;
        padding: 0 22px;
        border: none;
        border-radius: 14px;
        background: #e50914;
        color: #fff;
        font-size: 14px;
        font-weight: 900;
        cursor: pointer;
        transition: .22s ease;
        box-shadow: 0 9px 18px rgba(229, 9, 20, .16);
    }

    .btn-save-account:hover {
        background: #cf0812;
        transform: translateY(-1px);
        box-shadow: 0 12px 22px rgba(229, 9, 20, .20);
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

    <div class="ui-account-settings-card" id="pengaturan-tampilan">
        <div class="ui-account-settings-head">
            <h3>Pengaturan Tampilan Website</h3>
            <p>
                Pilih mode tampilan yang paling nyaman untuk Anda. Semua fitur dan data akun tetap sama di kedua tampilan.
            </p>
        </div>

        <div class="ui-mode-cards">
            <form action="{{ route('ui.mode.update') }}" method="POST" class="ui-mode-card-form">
                @csrf
                <input type="hidden" name="mode" value="modern">
                <input type="hidden" name="redirect_to" value="{{ request()->fullUrl() }}">
                <div class="ui-mode-card ui-mode-card--modern {{ !($isSimpleMode ?? false) ? 'is-active' : '' }}">
                    <div class="ui-mode-card-top">
                        <span class="ui-mode-icon ui-mode-icon--modern" aria-hidden="true">
                            <i class="fa fa-cube"></i>
                        </span>
                        @if (!($isSimpleMode ?? false))
                            <span class="ui-mode-active-badge"><i class="fa fa-check-circle"></i> Aktif Saat Ini</span>
                        @else
                            <span class="ui-mode-tag">Interaktif 3D</span>
                        @endif
                    </div>
                    <h4 class="ui-mode-card-title">Tampilan Modern</h4>
                    <p class="ui-mode-card-desc">
                        Virtual Showroom 3D dengan animasi, efek visual modern, dan elemen interaktif.
                    </p>
                    <button type="submit" class="ui-mode-btn ui-mode-btn--modern" {{ !($isSimpleMode ?? false) ? 'disabled' : '' }}>
                        @if (!($isSimpleMode ?? false))
                            <i class="fa fa-check"></i> Sedang Digunakan
                        @else
                            Gunakan Tampilan Modern <i class="fa fa-arrow-right"></i>
                        @endif
                    </button>
                </div>
            </form>

            <form action="{{ route('ui.mode.update') }}" method="POST" class="ui-mode-card-form">
                @csrf
                <input type="hidden" name="mode" value="simple">
                <input type="hidden" name="redirect_to" value="{{ request()->fullUrl() }}">
                <div class="ui-mode-card ui-mode-card--simple {{ ($isSimpleMode ?? false) ? 'is-active' : '' }}">
                    <div class="ui-mode-card-top">
                        <span class="ui-mode-icon ui-mode-icon--simple" aria-hidden="true">
                            <i class="fa fa-eye"></i>
                        </span>
                        @if (($isSimpleMode ?? false))
                            <span class="ui-mode-active-badge"><i class="fa fa-check-circle"></i> Aktif Saat Ini</span>
                        @else
                            <span class="ui-mode-tag ui-mode-tag--simple">Mudah Dibaca</span>
                        @endif
                    </div>
                    <h4 class="ui-mode-card-title">Tampilan Sederhana</h4>
                    <p class="ui-mode-card-desc">
                        Desain minimalis, tulisan lebih besar dan nyaman dibaca, tombol lebih jelas, serta minim animasi.
                    </p>
                    <button type="submit" class="ui-mode-btn ui-mode-btn--simple" {{ ($isSimpleMode ?? false) ? 'disabled' : '' }}>
                        @if (($isSimpleMode ?? false))
                            <i class="fa fa-check"></i> Sedang Digunakan
                        @else
                            Gunakan Tampilan Sederhana <i class="fa fa-arrow-right"></i>
                        @endif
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