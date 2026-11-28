@extends('penjual.layout')

@section('title', $mode === 'create' ? 'Tambah Unit Motor' : 'Edit Unit Motor')
@section('page_title', $mode === 'create' ? 'Tambah Unit Motor' : 'Edit Unit Motor')

@section('content')
<div class="card-clean" style="max-width:960px;">
    @if ($mode === 'edit' && $produk->status_iklan === 'Tayang')
        <div class="alert-box alert-warn">
            <i class="fa-solid fa-circle-info"></i>
            <strong>Perhatian Review Ulang:</strong> Unit ini sedang berstatus <strong>Tayang</strong>. Setiap perubahan pada data motor, foto, atau surat akan otomatis mengubah status menjadi <strong>Menunggu Review</strong> agar diverifikasi ulang oleh Admin.
        </div>
    @endif

    <form action="{{ $mode === 'create' ? route('penjual.produk.store') : route('penjual.produk.update', $produk->id_produk) }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @if ($mode === 'edit')
            @method('PUT')
        @endif

        <h4 style="margin:0 0 12px;font-size:15px;font-weight:800;border-bottom:1px solid var(--border);padding-bottom:8px;">
            1. Data Utama Motor
        </h4>
        <div class="form-grid">
            <div class="form-group">
                <label>Merk Motor *</label>
                <select name="merk" class="form-control" required>
                    <option value="">-- Pilih Merk --</option>
                    @foreach ($merks as $m)
                        <option value="{{ $m->nama }}" {{ old('merk', optional($produk)->merk) === $m->nama ? 'selected' : '' }}>{{ $m->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Model Motor (Pengelompokan Warna) *</label>
                <input type="text" name="model_motor" class="form-control" value="{{ old('model_motor', optional($produk)->model_motor) }}" placeholder="Contoh: NMAX 155, R15, Vario 160" required>
            </div>
            <div class="form-group">
                <label>Judul Iklan / Nama Unit *</label>
                <input type="text" name="nama_motor" class="form-control" value="{{ old('nama_motor', optional($produk)->nama_motor) }}" placeholder="Contoh: Yamaha R15 V3 Biru 2021" required>
            </div>
            <div class="form-group">
                <label>Tipe / Kategori</label>
                <select name="tipe" class="form-control">
                    @foreach (['Matic', 'Sport', 'Bebek', 'Naked', 'Trail', 'Klasik', 'Standar'] as $t)
                        <option value="{{ $t }}" {{ old('tipe', optional($produk)->tipe) === $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Tahun Pembuatan *</label>
                <input type="number" name="tahun" class="form-control" min="1980" max="{{ date('Y') + 1 }}" value="{{ old('tahun', optional($produk)->tahun ?? date('Y')) }}" required>
            </div>
            <div class="form-group">
                <label>Jarak Tempuh (KM) *</label>
                <input type="number" name="km" class="form-control" min="0" value="{{ old('km', optional($produk)->km ?? 0) }}" required>
            </div>
            <div class="form-group">
                <label>Kapasitas Mesin (CC) *</label>
                <input type="number" name="kapasitas_mesin" class="form-control" min="50" max="2500" value="{{ old('kapasitas_mesin', optional($produk)->kapasitas_mesin ?? 150) }}" required>
            </div>
            <div class="form-group">
                <label>Transmisi *</label>
                <select name="transmisi" class="form-control" required>
                    @foreach (['Otomatis', 'Manual', 'Semi-Otomatis'] as $tr)
                        <option value="{{ $tr }}" {{ old('transmisi', optional($produk)->transmisi) === $tr ? 'selected' : '' }}>{{ $tr }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Warna Unit *</label>
                <input type="text" name="warna" class="form-control" value="{{ old('warna', optional($produk)->warna) }}" placeholder="Contoh: Merah, Hitam, Biru, Silver" required>
            </div>
            <div class="form-group">
                <label>Kode Warna (untuk Preview &amp; 3D)</label>
                <input type="color" name="warna_hex" class="form-control" style="height:42px;padding:4px;" value="{{ old('warna_hex', optional($produk)->warna_hex ?? '#dc2626') }}">
            </div>
            <div class="form-group">
                <label>Kondisi Fisik &amp; Mesin *</label>
                <select name="kondisi" class="form-control" required>
                    @foreach (['sangat baik' => 'Sangat Baik', 'Baik' => 'Baik', 'Cukup' => 'Cukup', 'Perlu Perhatian' => 'Perlu Perhatian'] as $val => $lbl)
                        <option value="{{ $val }}" {{ strtolower((string) old('kondisi', optional($produk)->kondisi)) === strtolower($val) ? 'selected' : '' }}>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Kota Unit Berada *</label>
                <input type="text" name="kota" class="form-control" value="{{ old('kota', optional($produk)->kota_penjual ?? $profile->kota) }}" required>
            </div>
            <div class="form-group">
                <label>Harga Jual (Rupiah) *</label>
                <input type="number" name="harga" class="form-control" min="1000000" step="50000" value="{{ old('harga', optional($produk)->harga) }}" required>
            </div>
            <div class="form-group" style="justify-content:center;">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;margin-top:20px;">
                    <input type="checkbox" name="harga_nego" value="1" {{ old('harga_nego', optional($produk)->harga_nego) ? 'checked' : '' }}>
                    Harga Masih Bisa Nego
                </label>
            </div>
        </div>

        <div class="form-group">
            <label>Deskripsi Kondisi Unit *</label>
            <textarea name="deskripsi" rows="4" class="form-control" required>{{ old('deskripsi', optional($produk)->deskripsi) }}</textarea>
        </div>

        <h4 style="margin:20px 0 12px;font-size:15px;font-weight:800;border-bottom:1px solid var(--border);padding-bottom:8px;">
            2. Kelengkapan Surat &amp; Dokumen Privat (Hanya Pemilik &amp; Admin)
        </h4>
        <div class="form-grid">
            <div class="form-group">
                <label>Status Pajak *</label>
                <select name="status_pajak" class="form-control" required>
                    <option value="Hidup" {{ old('status_pajak', optional($produk)->status_pajak) === 'Hidup' ? 'selected' : '' }}>Pajak Hidup</option>
                    <option value="Mati" {{ old('status_pajak', optional($produk)->status_pajak) === 'Mati' ? 'selected' : '' }}>Pajak Mati</option>
                </select>
            </div>
            <div class="form-group">
                <label>Nomor Rangka (Privat — Tidak Tampil ke Publik)</label>
                <input type="text" name="nomor_rangka" class="form-control" value="{{ old('nomor_rangka', optional($produk)->nomor_rangka) }}" placeholder="Contoh: MH1JFZ114KK123456">
            </div>
        </div>

        <div style="display:flex;gap:18px;flex-wrap:wrap;margin-bottom:14px;">
            <label style="display:inline-flex;align-items:center;gap:6px;font-size:13.5px;font-weight:700;">
                <input type="checkbox" name="ada_stnk" value="1" {{ old('ada_stnk', optional($produk)->ada_stnk ?? true) ? 'checked' : '' }}> Ada STNK
            </label>
            <label style="display:inline-flex;align-items:center;gap:6px;font-size:13.5px;font-weight:700;">
                <input type="checkbox" name="ada_bpkb" value="1" {{ old('ada_bpkb', optional($produk)->ada_bpkb ?? true) ? 'checked' : '' }}> Ada BPKB
            </label>
            <label style="display:inline-flex;align-items:center;gap:6px;font-size:13.5px;font-weight:700;">
                <input type="checkbox" name="ada_faktur" value="1" {{ old('ada_faktur', optional($produk)->ada_faktur) ? 'checked' : '' }}> Ada Faktur
            </label>
        </div>

        <div class="form-group">
            <label>Upload Foto/PDF Surat (STNK/BPKB — Privat, maks 4MB)</label>
            @if ($mode === 'edit' && $produk->dokumen_surat)
                <div style="margin-bottom:6px;font-size:13px;">
                    Dokumen tersimpan: <a href="{{ route('produk.dokumen', $produk->id_produk) }}" target="_blank" style="color:var(--red);font-weight:700;">Buka Dokumen Saat Ini</a>
                </div>
            @endif
            <input type="file" name="dokumen_surat" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
        </div>

        <h4 style="margin:20px 0 12px;font-size:15px;font-weight:800;border-bottom:1px solid var(--border);padding-bottom:8px;">
            3. Foto Asli Unit &amp; Model 3D (Opsional)
        </h4>
        <div class="form-grid">
            <div class="form-group">
                <label>Foto Utama Motor {{ $mode === 'create' ? '*' : '(kosongkan jika tidak diganti)' }}</label>
                @if ($mode === 'edit' && $produk->foto)
                    <img src="{{ asset('storage/img-produk/' . $produk->foto) }}" style="height:80px;width:fit-content;border-radius:10px;border:1px solid var(--border);margin-bottom:6px;">
                @endif
                <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp" {{ $mode === 'create' ? 'required' : '' }}>
            </div>
            <div class="form-group">
                <label>Foto Tambahan / Galeri (maks 6 foto, masing-masing 2MB)</label>
                <input type="file" name="foto_tambahan[]" class="form-control" accept=".jpg,.jpeg,.png,.webp" multiple>
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label>Upload Model 3D (.glb / .gltf, maks 15MB, opsional)</label>
                <input type="file" name="model_3d_file" class="form-control" accept=".glb,.gltf">
            </div>
            <div class="form-group">
                <label>Atau Pilih Preset Model 3D Tersedia</label>
                <select name="model_3d" class="form-control">
                    <option value="">-- Tanpa Model 3D --</option>
                    @foreach ($availableModels as $mdl)
                        <option value="{{ $mdl }}" {{ old('model_3d', optional($produk)->model_3d) === $mdl ? 'selected' : '' }}>{{ $mdl }}</option>
                    @endforeach
                </select>
                @if ($mode === 'edit' && $produk->model_3d)
                    <label style="font-size:12px;color:var(--red);margin-top:4px;display:inline-flex;align-items:center;gap:6px;">
                        <input type="checkbox" name="hapus_model_3d" value="1"> Hapus model 3D dari unit ini
                    </label>
                @endif
            </div>
        </div>

        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:20px;padding-top:16px;border-top:1px solid var(--border);">
            <button type="submit" name="aksi" value="review" class="btn-red">
                <i class="fa-solid fa-paper-plane"></i> Simpan &amp; Kirim Review Admin
            </button>
            <button type="submit" name="aksi" value="draft" class="btn-dark">
                <i class="fa-solid fa-floppy-disk"></i> Simpan Sebagai Draft
            </button>
            <a href="{{ route('penjual.produk.index') }}" class="btn-outline">Batal</a>
        </div>
    </form>

    @if ($mode === 'edit' && $produk->fotoProduk && $produk->fotoProduk->count() > 0)
        <div style="margin-top:24px;padding-top:16px;border-top:1px solid var(--border);">
            <h4 style="margin:0 0 10px;font-size:14px;font-weight:800;">Foto Galeri Tersimpan</h4>
            <div style="display:flex;gap:12px;flex-wrap:wrap;">
                @foreach ($produk->fotoProduk as $fp)
                    <div style="border:1px solid var(--border);border-radius:10px;padding:6px;text-align:center;">
                        <img src="{{ asset('storage/img-produk/' . $fp->foto) }}" style="width:90px;height:70px;object-fit:cover;border-radius:6px;display:block;margin-bottom:6px;">
                        <form action="{{ route('penjual.produk.foto.destroy', $fp->id) }}" method="POST" style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-outline" style="padding:3px 8px;font-size:11px;color:var(--red);border-color:var(--red);">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
