@extends('backend.v_layouts.app')

@section('content')
<div class="container-fluid py-3">
    <div class="card border-0 shadow-sm" style="border-radius:16px; max-width:720px;">
        <div class="card-body p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <h4 class="mb-1 fw-bold" style="color:#111827;">Profil Saya</h4>
                    <p class="text-muted mb-0" style="font-size:13px;">
                        Peran Anda: <strong>{{ $user->roleLabel() }}</strong> (peran hanya dapat diubah oleh Super Admin).
                    </p>
                </div>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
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

                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama', $user->nama) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Nomor HP / WhatsApp</label>
                    <input type="text" name="hp" class="form-control" value="{{ old('hp', $user->hp) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Foto Profil (Opsional)</label>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                </div>

                <hr class="my-4">
                <p class="text-muted mb-2" style="font-size:13px;">Kosongkan password jika tidak ingin mengganti password.</p>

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
                    <a href="{{ route('backend.beranda') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-danger fw-bold px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
