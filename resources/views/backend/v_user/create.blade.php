@extends('backend.v_layouts.app')

@section('content')
<!-- contentAwal -->

<style>
    .user-form-page {
        padding: 6px 0 24px;
    }

    .user-form-card {
        background: #ffffff;
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 35px rgba(0, 0, 0, 0.06);
        overflow: hidden;
    }

    .user-form-header {
        padding: 24px 28px 18px;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }

    .user-form-title h4 {
        margin: 0;
        font-size: 21px;
        font-weight: 700;
        color: #151515;
    }

    .user-form-title p {
        margin: 5px 0 0;
        font-size: 13px;
        color: #888;
    }

    .user-form-icon {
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

    .user-form-body {
        padding: 26px 28px;
    }

    .photo-upload-card {
        background: #fafafa;
        border: 1px solid #eeeeee;
        border-radius: 18px;
        padding: 22px;
        height: 100%;
    }

    .photo-upload-title {
        font-size: 14px;
        font-weight: 700;
        color: #171717;
        margin-bottom: 6px;
    }

    .photo-upload-desc {
        font-size: 12px;
        color: #888;
        line-height: 1.6;
        margin-bottom: 18px;
    }

    .photo-preview-box {
        width: 100%;
        min-height: 230px;
        border-radius: 16px;
        border: 1px dashed #d7d7d7;
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        margin-bottom: 16px;
        position: relative;
    }

    .photo-preview-box img {
        width: 100%;
        height: 230px;
        object-fit: cover;
        display: none;
    }

    .photo-placeholder {
        text-align: center;
        color: #999;
        padding: 20px;
    }

    .photo-placeholder i {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        background: #fff1f1;
        color: #d71920;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 10px;
    }

    .photo-placeholder span {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #555;
    }

    .photo-placeholder small {
        display: block;
        margin-top: 4px;
        font-size: 11px;
        color: #999;
    }

    .custom-file-input-user {
        border: 1px solid #eeeeee;
        background: #ffffff;
        border-radius: 12px;
        padding: 10px;
        font-size: 13px;
        width: 100%;
        color: #555;
    }

    .form-section-title {
        font-size: 15px;
        font-weight: 700;
        color: #151515;
        margin-bottom: 18px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f0f0f0;
    }

    .form-group-modern {
        margin-bottom: 18px;
    }

    .form-group-modern label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #222;
        margin-bottom: 8px;
    }

    .input-modern,
    .select-modern {
        width: 100%;
        border: 1px solid #eeeeee;
        background: #fafafa;
        border-radius: 12px;
        padding: 12px 14px;
        font-size: 13px;
        color: #333;
        outline: none;
        transition: 0.2s ease;
    }

    .input-modern:focus,
    .select-modern:focus {
        border-color: #d71920;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.08);
    }

    .input-modern::placeholder {
        color: #aaa;
    }

    .password-note {
        font-size: 12px;
        color: #888;
        margin-top: 8px;
        line-height: 1.5;
    }

    .invalid-feedback,
    .alert-danger {
        display: block;
        margin-top: 7px;
        font-size: 12px;
        color: #d71920;
        background: transparent;
        border: none;
        padding: 0;
    }

    .is-invalid {
        border-color: #d71920 !important;
    }

    .user-form-footer {
        padding: 18px 28px 24px;
        border-top: 1px solid #f0f0f0;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-save-user {
        background: #d71920;
        border: none;
        color: #fff;
        border-radius: 11px;
        padding: 11px 18px;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 8px 18px rgba(215, 25, 32, 0.22);
        transition: 0.2s ease;
    }

    .btn-save-user:hover {
        background: #b9151b;
        color: #fff;
        transform: translateY(-1px);
    }

    .btn-back-user {
        background: #f3f3f3;
        border: none;
        color: #222;
        border-radius: 11px;
        padding: 11px 18px;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: 0.2s ease;
    }

    .btn-back-user:hover {
        background: #111;
        color: #fff;
    }

    @media (max-width: 768px) {
        .user-form-header {
            align-items: flex-start;
            padding: 20px 18px 16px;
        }

        .user-form-body {
            padding: 20px 18px;
        }

        .user-form-footer {
            padding: 16px 18px 20px;
            justify-content: stretch;
        }

        .btn-save-user,
        .btn-back-user {
            width: 100%;
            justify-content: center;
        }

        .photo-preview-box {
            min-height: 190px;
        }

        .photo-preview-box img {
            height: 190px;
        }
    }
</style>

<div class="container-fluid user-form-page">
    <div class="row">
        <div class="col-12">
            <div class="user-form-card">

                <form class="form-horizontal"
                      action="{{ route('backend.user.store') }}"
                      method="post"
                      enctype="multipart/form-data">
                    @csrf

                    <div class="user-form-header">
                        <div class="user-form-title">
                            <h4>{{ $judul }}</h4>
                            <p>Tambahkan data akun admin atau super admin untuk mengelola sistem showroom.</p>
                        </div>

                        <div class="user-form-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                    </div>

                    <div class="user-form-body">
                        <div class="row">

                            <div class="col-md-4 mb-4 mb-md-0">
                                <div class="photo-upload-card">
                                    <div class="photo-upload-title">Foto Profil</div>
                                    <div class="photo-upload-desc">
                                        Unggah foto user agar data akun lebih mudah dikenali oleh admin.
                                    </div>

                                    <div class="photo-preview-box">
                                        <img class="foto-preview" id="fotoPreviewUser">
                                        <div class="photo-placeholder" id="photoPlaceholder">
                                            <i class="fas fa-camera"></i>
                                            <span>Belum ada foto</span>
                                            <small>Preview foto akan muncul di sini</small>
                                        </div>
                                    </div>

                                    <input type="file"
                                           name="foto"
                                           class="custom-file-input-user @error('foto') is-invalid @enderror"
                                           onchange="previewFoto()"
                                           accept="image/*">

                                    @error('foto')
                                        <div class="invalid-feedback alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="form-section-title">
                                    Informasi Akun User
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group-modern">
                                            <label>Hak Akses</label>
                                            <select name="role" class="select-modern @error('role') is-invalid @enderror">
                                                <option value="" {{ old('role') == '' ? 'selected' : '' }}>
                                                    Pilih Hak Akses
                                                </option>
                                                    <option value="2" {{ old('role') == '2' ? 'selected' : '' }}>
                                                    Customer
                                                </option>
                                                <option value="4" {{ old('role') == '4' ? 'selected' : '' }}>
                                                    Mitra Showroom
                                                </option>
                                                <option value="3" {{ old('role') == '3' ? 'selected' : '' }}>
                                                    Kasir
                                                </option>
                                                <option value="1" {{ old('role') == '1' ? 'selected' : '' }}>
                                                    Super Admin
                                                </option>
                                                <option value="0" {{ old('role') == '0' ? 'selected' : '' }}>
                                                    Admin
                                                </option>
                                            </select>

                                            @error('role')
                                                <span class="invalid-feedback alert-danger" role="alert">
                                                    {{ $message }}
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group-modern">
                                            <label>Nama</label>
                                            <input type="text"
                                                   name="nama"
                                                   value="{{ old('nama') }}"
                                                   class="input-modern @error('nama') is-invalid @enderror"
                                                   placeholder="Masukkan nama user">

                                            @error('nama')
                                                <span class="invalid-feedback alert-danger" role="alert">
                                                    {{ $message }}
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group-modern">
                                    <label>Email</label>
                                    <input type="text"
                                           name="email"
                                           value="{{ old('email') }}"
                                           class="input-modern @error('email') is-invalid @enderror"
                                           placeholder="Masukkan email user">

                                    @error('email')
                                        <span class="invalid-feedback alert-danger" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group-modern">
                                    <label>Nomor HP</label>
                                    <input type="text"
                                           onkeypress="return hanyaAngka(event)"
                                           name="hp"
                                           value="{{ old('hp') }}"
                                           class="input-modern @error('hp') is-invalid @enderror"
                                           placeholder="Masukkan nomor HP">

                                    @error('hp')
                                        <span class="invalid-feedback alert-danger" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group-modern">
                                            <label>Password</label>
                                            <input type="password"
                                                   name="password"
                                                   class="input-modern @error('password') is-invalid @enderror"
                                                   placeholder="Masukkan password">

                                            @error('password')
                                                <span class="invalid-feedback alert-danger" role="alert">
                                                    {{ $message }}
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group-modern">
                                            <label>Konfirmasi Password</label>
                                            <input type="password"
                                                   name="password_confirmation"
                                                   class="input-modern"
                                                   placeholder="Ulangi password">
                                        </div>
                                    </div>
                                </div>

                                <div class="password-note">
                                    Gunakan password yang mudah diingat tetapi tetap aman. Pastikan konfirmasi password sama dengan password yang dimasukkan.
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="user-form-footer">
                        <a href="{{ route('backend.user.index') }}" class="btn-back-user">
                            <i class="fas fa-arrow-left"></i>
                            Kembali
                        </a>

                        <button type="submit" class="btn-save-user">
                            <i class="fas fa-save"></i>
                            Simpan User
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

<script>
    function previewFoto() {
        const inputFoto = document.querySelector('input[name="foto"]');
        const preview = document.querySelector('.foto-preview');
        const placeholder = document.getElementById('photoPlaceholder');

        if (inputFoto.files && inputFoto.files[0]) {
            const reader = new FileReader();

            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.style.display = 'block';

                if (placeholder) {
                    placeholder.style.display = 'none';
                }
            }

            reader.readAsDataURL(inputFoto.files[0]);
        }
    }
</script>

<!-- contentAkhir -->
@endsection