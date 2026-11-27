@extends('backend.v_layouts.app')

@section('content')
<!-- contentAwal -->

<style>
    .user-form-page {
        padding: 6px 0 28px;
    }

    .user-form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 22px;
        padding-bottom: 18px;
        border-bottom: 1px solid #e5e7eb;
    }

    .user-form-title h4 {
        margin: 0;
        font-size: 22px;
        font-weight: 700;
        color: #151515;
        letter-spacing: -0.2px;
    }

    .user-form-title p {
        margin: 5px 0 0;
        font-size: 14px;
        color: #8a8a8a;
        line-height: 1.5;
        font-weight: 400;
    }

    .btn-back-top {
        min-height: 42px;
        border-radius: 13px;
        padding: 10px 16px;
        border: 1px solid #e5e7eb;
        background: #ffffff;
        color: #333333;
        font-size: 13.5px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        transition: 0.2s ease;
        white-space: nowrap;
    }

    .btn-back-top:hover {
        background: #f5f5f5;
        color: #151515;
        text-decoration: none;
    }

    .user-form-panel {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: none;
    }

    .user-form-panel-header {
        padding: 20px 22px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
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

    .user-id-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        border: 1px solid #e5e7eb;
        background: #ffffff;
        color: #555555;
        border-radius: 999px;
        padding: 8px 13px;
        font-size: 13px;
        font-weight: 500;
        white-space: nowrap;
    }

    .user-id-chip i {
        color: #d71920;
        font-size: 12px;
    }

    .user-form-panel-body {
        padding: 22px;
    }

    .form-layout {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 20px;
        align-items: start;
    }

    .photo-card,
    .form-card {
        border: 1px solid #e5e7eb;
        background: #ffffff;
        border-radius: 18px;
        overflow: hidden;
    }

    .photo-card {
        padding: 20px;
        text-align: center;
    }

    .photo-title {
        margin: 0 0 14px;
        color: #151515;
        font-size: 15px;
        font-weight: 600;
    }

    .photo-preview-wrap {
        width: 160px;
        height: 160px;
        margin: 0 auto 16px;
        border-radius: 50%;
        border: 1px solid #ffd6d6;
        background: #fff1f1;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .foto-preview {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .photo-help {
        margin: 10px 0 0;
        color: #8a8a8a;
        font-size: 12.5px;
        line-height: 1.45;
        font-weight: 400;
    }

    .form-card-header {
        padding: 17px 18px;
        border-bottom: 1px solid #e5e7eb;
    }

    .form-card-header h6 {
        margin: 0;
        color: #151515;
        font-size: 16px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-card-header h6 i {
        color: #d71920;
        font-size: 14px;
    }

    .form-card-header p {
        margin: 6px 0 0;
        color: #8a8a8a;
        font-size: 13.5px;
        font-weight: 400;
    }

    .form-card-body {
        padding: 18px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .form-group {
        margin-bottom: 0;
    }

    .form-group.full {
        grid-column: span 2;
    }

    .form-group label {
        display: block;
        margin-bottom: 7px;
        color: #555555;
        font-size: 13px;
        font-weight: 500;
    }

    .form-control {
        min-height: 42px;
        border: 1px solid #dddddd;
        border-radius: 12px;
        padding: 9px 12px;
        font-size: 14px;
        color: #333333;
        font-weight: 400;
        box-shadow: none !important;
        outline: none;
        transition: 0.2s ease;
        background: #ffffff;
    }

    .form-control:focus {
        border-color: #d71920;
        box-shadow: 0 0 0 4px rgba(215, 25, 32, 0.08) !important;
    }

    .input-file {
        padding: 8px 12px;
        cursor: pointer;
    }

    .invalid-feedback {
        display: block;
        margin-top: 5px;
        font-size: 12px;
        font-weight: 400;
    }

    .form-footer {
        margin-top: 22px;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-form {
        min-height: 42px;
        border-radius: 12px;
        padding: 10px 16px;
        font-size: 13.5px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: 1px solid transparent;
        cursor: pointer;
        text-decoration: none;
        transition: 0.2s ease;
        white-space: nowrap;
    }

    .btn-submit {
        background: #d71920;
        color: #ffffff;
        border-color: #d71920;
    }

    .btn-submit:hover {
        background: #b9151b;
        border-color: #b9151b;
        color: #ffffff;
    }

    .btn-cancel {
        background: #ffffff;
        color: #333333;
        border-color: #dddddd;
    }

    .btn-cancel:hover {
        background: #f5f5f5;
        color: #151515;
        text-decoration: none;
    }

    @media (max-width: 992px) {
        .form-layout {
            grid-template-columns: 1fr;
        }

        .photo-preview-wrap {
            width: 140px;
            height: 140px;
        }
    }

    @media (max-width: 768px) {
        .user-form-header,
        .user-form-panel-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .btn-back-top {
            width: 100%;
        }

        .user-form-panel-body {
            padding: 18px;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full {
            grid-column: span 1;
        }

        .form-footer {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .btn-form {
            width: 100%;
        }
    }
</style>

<div class="user-form-page">

    <div class="user-form-header">
        <div class="user-form-title">
            <h4>{{ $judul }}</h4>
            <p>Perbarui informasi akun, hak akses, status, dan foto profil user.</p>
        </div>

        <a href="{{ route('backend.user.index') }}" class="btn-back-top">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    <form action="{{ route('backend.user.update', $edit->id_user) }}" method="post" enctype="multipart/form-data">
        @method('put')
        @csrf

        <div class="user-form-panel">
            <div class="user-form-panel-header">
                <div class="panel-title">
                    <h5>Edit Data User</h5>
                    <p>Pastikan data user sudah sesuai sebelum diperbarui.</p>
                </div>

                <div class="user-id-chip">
                    <i class="fas fa-id-card"></i>
                    ID User: {{ $edit->id_user }}
                </div>
            </div>

            <div class="user-form-panel-body">
                <div class="form-layout">

                    <div class="photo-card">
                        <h6 class="photo-title">Foto Profil</h6>

                        <div class="photo-preview-wrap">
                            @if ($edit->foto)
                                <img
                                    src="{{ asset('storage/img-user/' . $edit->foto) }}"
                                    class="foto-preview"
                                    alt="{{ $edit->nama }}"
                                >
                            @else
                                <img
                                    src="{{ asset('storage/img-user/img-default.jpg') }}"
                                    class="foto-preview"
                                    alt="Foto Default"
                                >
                            @endif
                        </div>

                        <div class="form-group">
                            <label>Upload Foto Baru</label>
                            <input
                                type="file"
                                name="foto"
                                class="form-control input-file @error('foto') is-invalid @enderror"
                                onchange="previewFoto()"
                                accept="image/*"
                            >

                            @error('foto')
                                <div class="invalid-feedback alert-danger">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <p class="photo-help">
                            Gunakan foto yang jelas agar profil user mudah dikenali.
                        </p>
                    </div>

                    <div class="form-card">
                        <div class="form-card-header">
                            <h6>
                                <i class="far fa-user"></i>
                                Informasi User
                            </h6>
                            <p>Lengkapi data utama user yang terdaftar pada sistem.</p>
                        </div>

                        <div class="form-card-body">
                            <div class="form-grid">

                                <div class="form-group">
                                    <label>Hak Akses</label>
                                    <select
                                        name="role"
                                        class="form-control @error('role') is-invalid @enderror"
                                    >
                                        <option value="" {{ old('role', $edit->role) == '' ? 'selected' : '' }}>
                                            - Pilih Hak Akses -
                                        </option>

                                        <option value="1" {{ old('role', $edit->role) == '1' ? 'selected' : '' }}>
                                            Super Admin
                                        </option>

                                        <option value="0" {{ old('role', $edit->role) == '0' ? 'selected' : '' }}>
                                            Admin
                                        </option>

                                        <option value="2" {{ old('role', $edit->role) == '2' ? 'selected' : '' }}>
                                            Customer
                                        </option>

                                        <option value="4" {{ old('role', $edit->role) == '4' ? 'selected' : '' }}>
                                            Mitra Showroom
                                        </option>

                                        <option value="3" {{ old('role', $edit->role) == '3' ? 'selected' : '' }}>
                                            Kasir
                                        </option>
                                    </select>

                                    @error('role')
                                        <span class="invalid-feedback alert-danger" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Status</label>
                                    <select
                                        name="status"
                                        class="form-control @error('status') is-invalid @enderror"
                                    >
                                        <option value="" {{ old('status', $edit->status) == '' ? 'selected' : '' }}>
                                            - Pilih Status -
                                        </option>

                                        <option value="1" {{ old('status', $edit->status) == '1' ? 'selected' : '' }}>
                                            Aktif
                                        </option>

                                        <option value="0" {{ old('status', $edit->status) == '0' ? 'selected' : '' }}>
                                            Nonaktif
                                        </option>
                                    </select>

                                    @error('status')
                                        <span class="invalid-feedback alert-danger" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group full">
                                    <label>Nama</label>
                                    <input
                                        type="text"
                                        name="nama"
                                        value="{{ old('nama', $edit->nama) }}"
                                        class="form-control @error('nama') is-invalid @enderror"
                                        placeholder="Masukkan nama user"
                                    >

                                    @error('nama')
                                        <span class="invalid-feedback alert-danger" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Email</label>
                                    <input
                                        type="text"
                                        name="email"
                                        value="{{ old('email', $edit->email) }}"
                                        class="form-control @error('email') is-invalid @enderror"
                                        placeholder="Masukkan email user"
                                    >

                                    @error('email')
                                        <span class="invalid-feedback alert-danger" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>No. HP</label>
                                    <input
                                        type="text"
                                        onkeypress="return hanyaAngka(event)"
                                        name="hp"
                                        value="{{ old('hp', $edit->hp) }}"
                                        class="form-control @error('hp') is-invalid @enderror"
                                        placeholder="Masukkan nomor HP"
                                    >

                                    @error('hp')
                                        <span class="invalid-feedback alert-danger" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                            </div>

                            <div class="form-footer">
                                <a href="{{ route('backend.user.index') }}" class="btn-form btn-cancel">
                                    <i class="fas fa-arrow-left"></i>
                                    Kembali
                                </a>

                                <button type="submit" class="btn-form btn-submit">
                                    <i class="fas fa-save"></i>
                                    Perbarui Data
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </form>

</div>

<script>
    function previewFoto() {
        const input = document.querySelector('input[name="foto"]');
        const preview = document.querySelector('.foto-preview');

        if (input && input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function (e) {
                preview.src = e.target.result;
            };

            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

<!-- contentAkhir -->
@endsection