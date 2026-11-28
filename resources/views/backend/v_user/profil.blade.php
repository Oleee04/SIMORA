@extends('backend.v_layouts.app')

@section('content')
<div class="adm-header">
    <div>
        <h3 class="adm-title">Profil Administrator</h3>
        <p class="adm-subtitle">
            Peran Anda: <strong class="text-white">{{ $user->roleLabel() }}</strong> — perbarui informasi akun dan kata sandi secara berkala.
        </p>
    </div>
</div>

<div class="adm-card" style="max-width:740px;">
    <div class="adm-card-head">
        <div class="d-flex align-items-center gap-3">
            <img
                src="{{ $user->foto ? asset('storage/img-user/' . $user->foto) : asset('storage/img-user/img-default.jpg') }}"
                alt="{{ $user->nama }}"
                style="width:52px;height:52px;border-radius:50%;object-fit:cover;border:2px solid rgba(225,29,46,0.45);"
            >
            <div>
                <h5 class="adm-card-title mb-0">{{ $user->nama }}</h5>
                <div class="text-muted" style="font-size:12.5px;">{{ $user->email }}</div>
            </div>
        </div>
        <span class="adm-pill danger">{{ $user->roleLabel() }}</span>
    </div>

    <div class="adm-card-body">
        @if ($errors->any())
            <div class="alert alert-danger" style="border-radius:12px;">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('backend.profil.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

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

            <div class="mb-3">
                <label class="form-label fw-bold">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Foto Profil (Opsional)</label>
                <input type="file" name="foto" class="form-control" accept="image/*">
            </div>

            <hr class="my-4">
            <p class="text-muted mb-3" style="font-size:13px;">Kosongkan password jika tidak ingin mengganti password.</p>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Password Baru</label>
                    <input type="password" name="password" class="form-control" autocomplete="new-password">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password">
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-3">
                <a href="{{ route('backend.beranda') }}" class="btn btn-dark">Batal</a>
                <button type="submit" class="btn btn-danger fw-bold px-4">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
