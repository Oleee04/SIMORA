@extends('admin.layouts.app')

@section('content')
<style>
    .adm-profil-grid {
        display: grid;
        grid-template-columns: 320px minmax(0, 1fr);
        gap: 20px;
        align-items: start;
    }
    @media (max-width: 991px) {
        .adm-profil-grid {
            grid-template-columns: 1fr;
        }
    }
    .adm-profil-summary {
        text-align: center;
        padding: 28px 22px 24px;
    }
    .adm-profil-avatar-wrap {
        width: 104px;
        height: 104px;
        margin: 0 auto 16px;
        border-radius: 50%;
        padding: 3px;
        background: linear-gradient(135deg, #ff2436, #b91c1c);
        box-shadow: 0 12px 26px rgba(225, 29, 46, 0.28);
    }
    .adm-profil-avatar {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
        display: block;
        background: var(--adm-surface, #101015);
    }
    .adm-profil-name {
        margin: 0 0 4px;
        font-size: 19px;
        font-weight: 800;
        color: var(--adm-text, #ffffff);
    }
    .adm-profil-email {
        font-size: 13px;
        color: var(--adm-muted, #9ca3af);
        margin-bottom: 14px;
        word-break: break-word;
    }
    .adm-profil-meta-list {
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid var(--adm-border, rgba(255, 255, 255, 0.08));
        text-align: left;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .adm-profil-meta-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        font-size: 13px;
    }
    .adm-profil-meta-label {
        color: var(--adm-muted, #9ca3af);
        font-weight: 600;
    }
    .adm-profil-meta-val {
        color: var(--adm-text, #f4f4f5);
        font-weight: 700;
        text-align: right;
    }
    .adm-profil-sec-title {
        font-size: 14px;
        font-weight: 800;
        color: var(--adm-text, #ffffff);
        margin: 0 0 4px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .adm-profil-sec-title i {
        color: #e11d2e;
    }
    .adm-profil-sec-sub {
        font-size: 12.5px;
        color: var(--adm-muted, #9ca3af);
        margin: 0 0 16px;
    }
    .adm-profil-divider {
        border: 0;
        border-top: 1px solid var(--adm-border, rgba(255, 255, 255, 0.08));
        margin: 22px 0;
    }
    .adm-profil-btn-cancel {
        padding: 10px 18px;
        border-radius: 12px;
        font-size: 13.5px;
        font-weight: 700;
        border: 1px solid var(--adm-border-strong, rgba(255, 255, 255, 0.14));
        background: var(--adm-surface, #101015);
        color: var(--adm-text, #f4f4f5) !important;
        text-decoration: none;
        transition: .18s ease;
    }
    .adm-profil-btn-cancel:hover {
        border-color: #e11d2e;
        color: #ffffff !important;
        background: rgba(225, 29, 46, 0.16);
    }
    html[data-theme="light"] .adm-profil-btn-cancel:hover {
        color: #dc2626 !important;
        background: #fef2f2;
    }
    .adm-profil-btn-save {
        padding: 10px 22px;
        border-radius: 12px;
        font-size: 13.5px;
        font-weight: 800;
        border: none;
        background: linear-gradient(135deg, #ff2436 0%, #dc2626 100%);
        color: #ffffff !important;
        box-shadow: 0 10px 22px rgba(225, 29, 46, 0.28);
        cursor: pointer;
        transition: .18s ease;
    }
    .adm-profil-btn-save:hover {
        transform: translateY(-1px);
        box-shadow: 0 12px 26px rgba(225, 29, 46, 0.36);
    }
</style>

<div class="adm-header">
    <div>
        <h3 class="adm-title">Profil Administrator</h3>
        <p class="adm-subtitle">
            Peran Anda: <strong>{{ $user->roleLabel() }}</strong> â€” kelola informasi akun, foto profil, dan kata sandi secara berkala.
        </p>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success" style="border-radius:14px;margin-bottom:18px;">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger" style="border-radius:14px;margin-bottom:18px;">
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="adm-profil-grid">
    <!-- Kartu Ringkasan Akun -->
    <div class="adm-card adm-profil-summary">
        <div class="adm-profil-avatar-wrap">
            <img
                id="adminProfilPreview"
                src="{{ $user->foto ? asset('storage/img-user/' . $user->foto) : asset('storage/img-user/img-default.jpg') }}"
                alt="{{ $user->nama }}"
                class="adm-profil-avatar"
            >
        </div>

        <h4 class="adm-profil-name">{{ $user->nama }}</h4>
        <div class="adm-profil-email">{{ $user->email }}</div>
        <span class="adm-pill danger"><i class="fas fa-shield-halved"></i> {{ $user->roleLabel() }}</span>

        <div class="adm-profil-meta-list">
            <div class="adm-profil-meta-row">
                <span class="adm-profil-meta-label">ID Pengguna</span>
                <span class="adm-profil-meta-val">{{ $user->id_user }}</span>
            </div>
            <div class="adm-profil-meta-row">
                <span class="adm-profil-meta-label">Nomor HP</span>
                <span class="adm-profil-meta-val">{{ $user->hp ?: '-' }}</span>
            </div>
            <div class="adm-profil-meta-row">
                <span class="adm-profil-meta-label">Status Akun</span>
                <span class="adm-pill success">Aktif</span>
            </div>
        </div>
    </div>

    <!-- Kartu Form Edit Profil & Keamanan -->
    <div class="adm-card">
        <div class="adm-card-head">
            <h5 class="adm-card-title mb-0"><i class="fas fa-user-pen me-2" style="color:#e11d2e;"></i> Pengaturan Akun</h5>
        </div>

        <div class="adm-card-body">
            <form action="{{ route('backend.profil.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <h6 class="adm-profil-sec-title"><i class="fas fa-id-card"></i> Informasi Dasar</h6>
                <p class="adm-profil-sec-sub">Pastikan nama, nomor WhatsApp, dan email aktif untuk notifikasi sistem.</p>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="{{ old('nama', $user->nama) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nomor HP / WhatsApp</label>
                        <input type="text" name="hp" class="form-control" value="{{ old('hp', $user->hp) }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Foto Profil (Opsional)</label>
                        <input type="file" name="foto" id="adminFotoInput" class="form-control" accept="image/*">
                    </div>
                </div>

                <hr class="adm-profil-divider">

                <h6 class="adm-profil-sec-title"><i class="fas fa-lock"></i> Keamanan &amp; Kata Sandi</h6>
                <p class="adm-profil-sec-sub">Kosongkan kolom password di bawah jika tidak ingin mengganti kata sandi.</p>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Password Baru</label>
                        <input type="password" name="password" class="form-control" autocomplete="new-password" placeholder="Minimal 6 karakter">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password" placeholder="Ulangi password baru">
                    </div>
                </div>

                <div class="d-flex justify-content-end align-items-center gap-2 mt-4">
                    <a href="{{ route('backend.beranda') }}" class="adm-profil-btn-cancel">Batal</a>
                    <button type="submit" class="adm-profil-btn-save">
                        <i class="fas fa-floppy-disk me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function () {
        var input = document.getElementById('adminFotoInput');
        var preview = document.getElementById('adminProfilPreview');
        if (!input || !preview) return;
        input.addEventListener('change', function () {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) { preview.src = e.target.result; };
                reader.readAsDataURL(input.files[0]);
            }
        });
    })();
</script>
@endsection
