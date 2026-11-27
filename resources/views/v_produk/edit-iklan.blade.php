@extends('v_layouts.app')

@section('content')
<div class="produk-page" style="max-width: 860px; margin: 12px auto 40px;">
    <h2 style="font-size: 26px; font-weight: 900; color: #111; margin-bottom: 16px;">Edit Iklan Motor ({{ $produk->id_produk }})</h2>

    @if ($errors->any())
        <div class="alert alert-danger" style="border-radius: 12px;">
            <ul style="margin:0;padding-left:18px;">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('iklan.saya.update', $produk->id_produk) }}" method="POST" style="background:#fff;border:1.5px solid #e5e7eb;border-radius:16px;padding:24px;">
        @csrf
        @method('PUT')

        <div class="catalog-filter-grid" style="grid-template-columns: repeat(2, minmax(0, 1fr));">
            <div class="cf-field">
                <label>Jenis Iklan</label>
                <select name="jenis_iklan" class="cf-input" required>
                    <option value="Jual Sendiri" {{ old('jenis_iklan', $produk->jenis_iklan) == 'Jual Sendiri' ? 'selected' : '' }}>Jual Sendiri</option>
                    <option value="Titip Jual" {{ old('jenis_iklan', $produk->jenis_iklan) == 'Titip Jual' ? 'selected' : '' }}>Titip Jual</option>
                </select>
            </div>
            <div class="cf-field">
                <label>Merk</label>
                <select name="merk" class="cf-input" required>
                    @foreach ($merks as $m)
                        <option value="{{ $m->nama }}" {{ old('merk', $produk->merk) == $m->nama ? 'selected' : '' }}>{{ $m->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="cf-field">
                <label>Nama / Model Motor</label>
                <input type="text" name="nama_motor" class="cf-input" value="{{ old('nama_motor', $produk->nama_motor) }}" required>
            </div>
            <div class="cf-field">
                <label>Kota / Lokasi</label>
                <input type="text" name="kota" class="cf-input" value="{{ old('kota', $produk->kota_penjual) }}" required>
            </div>
            <div class="cf-field">
                <label>Tahun</label>
                <input type="number" name="tahun" class="cf-input" value="{{ old('tahun', $produk->tahun) }}" required>
            </div>
            <div class="cf-field">
                <label>Harga (Rp)</label>
                <input type="number" name="harga" class="cf-input" value="{{ old('harga', (int) $produk->harga) }}" required>
            </div>
            <div class="cf-field">
                <label>Kilometer (KM)</label>
                <input type="number" name="km" class="cf-input" value="{{ old('km', $produk->km) }}" required>
            </div>
            <div class="cf-field">
                <label>Kapasitas Mesin (CC)</label>
                <input type="number" name="kapasitas_mesin" class="cf-input" value="{{ old('kapasitas_mesin', $produk->kapasitas_mesin) }}" required>
            </div>
            <div class="cf-field">
                <label>Kondisi</label>
                <select name="kondisi" class="cf-input" required>
                    <option value="sangat baik" {{ strtolower(old('kondisi', $produk->kondisi)) == 'sangat baik' ? 'selected' : '' }}>Sangat Baik</option>
                    <option value="Baik" {{ old('kondisi', $produk->kondisi) == 'Baik' ? 'selected' : '' }}>Baik</option>
                    <option value="Cukup" {{ old('kondisi', $produk->kondisi) == 'Cukup' ? 'selected' : '' }}>Cukup</option>
                    <option value="Perlu Perhatian" {{ old('kondisi', $produk->kondisi) == 'Perlu Perhatian' ? 'selected' : '' }}>Perlu Perhatian</option>
                </select>
            </div>
            <div class="cf-field">
                <label>Status Pajak</label>
                <select name="status_pajak" class="cf-input" required>
                    <option value="Hidup" {{ old('status_pajak', $produk->status_pajak) == 'Hidup' ? 'selected' : '' }}>Hidup</option>
                    <option value="Mati" {{ old('status_pajak', $produk->status_pajak) == 'Mati' ? 'selected' : '' }}>Mati</option>
                </select>
            </div>
        </div>

        <div class="cf-field" style="margin-top: 12px;">
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="4" class="cf-input" style="height:auto;">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
        </div>

        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:18px;flex-wrap:wrap;">
            <a href="{{ route('iklan.saya.index') }}" class="btn-reset-katalog">Batal</a>
            <button type="submit" name="aksi" value="draft" class="btn-reset-katalog">Simpan Draft</button>
            <button type="submit" name="aksi" value="review" class="btn-cari-katalog">Kirim Review Admin</button>
        </div>
    </form>
</div>
@endsection
