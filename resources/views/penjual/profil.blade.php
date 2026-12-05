@extends('penjual.layout')

@section('title', 'Profil Showroom')
@section('page_title', 'Profil Showroom')

@section('content')
<div class="card-clean" style="max-width:820px;">
    <h3 style="margin:0 0 6px;font-size:18px;font-weight:800;">Identitas &amp; Alamat Showroom</h3>
    <p style="margin:0 0 18px;font-size:13.5px;color:var(--muted);">Informasi ini tampil di halaman publik showroom dan detail setiap unit motor Anda.</p>

    <form action="{{ route('penjual.showroom.profil.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div class="form-group">
                <label>Nama Showroom *</label>
                <input type="text" name="nama_showroom" class="form-control" value="{{ old('nama_showroom', $profile->nama_showroom) }}" required>
            </div>
            <div class="form-group">
                <label>Kota / Kabupaten *</label>
                <input type="text" name="kota" class="form-control" value="{{ old('kota', $profile->kota) }}" placeholder="Contoh: Jakarta Pusat" required>
            </div>
        </div>

        <div class="form-group">
            <label>Alamat Lengkap Showroom *</label>
            <input type="text" name="alamat" class="form-control" value="{{ old('alamat', $profile->alamat) }}" required>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label>Nomor WhatsApp / Telepon *</label>
                <input type="text" name="kontak_wa" class="form-control" value="{{ old('kontak_wa', $profile->kontak_wa) }}" required>
            </div>
            <div class="form-group">
                <label>Jam Operasional</label>
                <input type="text" name="jam_operasional" class="form-control" value="{{ old('jam_operasional', $profile->jam_operasional) }}" placeholder="Senin - Minggu, 09:00 - 18:00 WIB">
            </div>
        </div>

        <div class="form-group">
            <label>Deskripsi Showroom</label>
            <textarea name="deskripsi" rows="4" class="form-control">{{ old('deskripsi', $profile->deskripsi) }}</textarea>
        </div>

        <div class="form-group">
            <label>Logo Showroom (JPG/PNG/WEBP, maks 2MB)</label>
            @if ($profile->logo)
                <div style="margin-bottom:8px;">
                    <img src="{{ asset('storage/img-showroom/' . $profile->logo) }}" alt="Logo Showroom" style="height:64px;border-radius:10px;border:1px solid var(--border);">
                </div>
            @endif
            <input type="file" name="logo" class="form-control" accept=".jpg,.jpeg,.png,.webp">
        </div>

        <button type="submit" class="btn-red">
            <i class="fa-solid fa-floppy-disk"></i> Simpan Profil Showroom
        </button>
    </form>
</div>

<div class="card-clean" style="max-width:820px;margin-top:20px;border-color:rgba(220,38,38,0.35);">
    <h3 style="margin:0 0 6px;font-size:18px;font-weight:800;color:#ef4444;">Hapus Akun Showroom</h3>
    <p style="margin:0 0 16px;font-size:13.5px;color:var(--muted);">
        Menghapus akun akan menghapus permanen akun showroom, profil, seluruh produk, foto, dokumen, chat, dan riwayat terkait. Pastikan tidak ada pesanan aktif, pengajuan pencairan, atau saldo tersisa sebelum melanjutkan.
    </p>

    <form action="{{ route('penjual.showroom.akun.destroy') }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus akun showroom Anda? Tindakan ini tidak dapat dibatalkan.');">
        @csrf
        @method('DELETE')

        <div class="form-grid">
            <div class="form-group">
                <label>Password Akun *</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password akun showroom" required>
            </div>
            <div class="form-group">
                <label>Konfirmasi (ketik <strong>HAPUS</strong>) *</label>
                <input type="text" name="confirmation" class="form-control" placeholder="HAPUS" required>
            </div>
        </div>

        <button type="submit" class="btn-red" style="background:#991b1b;">
            <i class="fa-solid fa-trash"></i> Hapus Akun Showroom
        </button>
    </form>
</div>
@endsection
