@extends('v_layouts.app')

@section('content')
<style>
    .jual-page {
        max-width: 1040px;
        margin: 30px auto 60px;
        padding: 0 15px;
    }

    .jual-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 20px;
        padding: 38px 30px;
        color: #ffffff;
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.15);
    }

    .jual-hero::after {
        content: '';
        position: absolute;
        top: -40px;
        right: -40px;
        width: 220px;
        height: 220px;
        background: radial-gradient(circle, rgba(229, 9, 20, 0.25) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .jual-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(229, 9, 20, 0.2);
        border: 1px solid rgba(229, 9, 20, 0.4);
        color: #ff4d58;
        font-size: 11.5px;
        font-weight: 800;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        padding: 5px 12px;
        border-radius: 20px;
        margin-bottom: 12px;
    }

    .jual-hero h1 {
        font-size: 28px;
        font-weight: 900;
        margin: 0 0 10px;
        color: #ffffff;
    }

    .jual-hero h1 span {
        color: #e50914;
    }

    .jual-hero p {
        font-size: 14px;
        color: #cbd5e1;
        margin: 0;
        max-width: 680px;
        line-height: 1.6;
    }

    .jual-benefits-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 30px;
    }

    .jual-benefit-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        display: flex;
        align-items: flex-start;
        gap: 14px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
    }

    .jual-benefit-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background: #fee2e2;
        color: #e50914;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .jual-benefit-text h4 {
        margin: 0 0 4px;
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
    }

    .jual-benefit-text p {
        margin: 0;
        font-size: 12.5px;
        color: #64748b;
        line-height: 1.5;
    }

    .jual-form-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 30px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.03);
    }

    .jual-section-title {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 16px;
        padding-bottom: 10px;
        border-bottom: 2px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .jual-section-title i {
        color: #e50914;
    }

    .form-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
        margin-bottom: 18px;
    }

    .form-grid-3 {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 18px;
        margin-bottom: 18px;
    }

    .form-group-item {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .form-group-item label {
        font-size: 12.5px;
        font-weight: 700;
        color: #334155;
        margin: 0;
    }

    .form-input-control {
        width: 100%;
        padding: 10px 14px;
        font-size: 13.5px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #ffffff;
        color: #0f172a;
        outline: none;
        transition: all 0.2s ease;
    }

    .form-input-control:focus {
        border-color: #e50914;
        box-shadow: 0 0 0 3px rgba(229, 9, 20, 0.12);
    }

    .form-submit-box {
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .btn-submit-jual {
        background: linear-gradient(135deg, #ff111c 0%, #e50914 100%);
        color: #ffffff;
        border: none;
        border-radius: 10px;
        padding: 14px 28px;
        font-size: 14px;
        font-weight: 800;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
        box-shadow: 0 8px 18px rgba(229, 9, 20, 0.25);
    }

    .btn-submit-jual:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 24px rgba(229, 9, 20, 0.35);
        color: #ffffff;
    }

    .jual-success-alert {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 24px;
        display: flex;
        align-items: flex-start;
        gap: 16px;
    }

    .jual-success-alert i {
        font-size: 26px;
        color: #16a34a;
        margin-top: 2px;
    }

    .jual-success-alert h3 {
        margin: 0 0 6px;
        font-size: 16px;
        font-weight: 800;
        color: #14532d;
    }

    .jual-success-alert p {
        margin: 0 0 12px;
        font-size: 13px;
        color: #166534;
        line-height: 1.5;
    }

    @media (max-width: 860px) {
        .jual-benefits-grid,
        .form-grid-3 {
            grid-template-columns: 1fr;
        }
        .form-grid-2 {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="jual-page">

    {{-- Hero Marketplace --}}
    <div class="jual-hero">
        <div class="jual-hero-badge">
            <i class="fa fa-handshake-o"></i> Marketplace & Titip Jual Otomotif
        </div>
        <h1>Jual Motor Bekas Anda di <span>SIMORA</span></h1>
        <p>
            Pasang iklan motor bekas Anda agar dilihat calon pembeli di katalog marketplace dan <strong>Virtual Showroom 3D</strong> setelah melalui review admin SIMORA.
        </p>
    </div>

    {{-- 3 Value Points --}}
    <div class="jual-benefits-grid">
        <div class="jual-benefit-card">
            <div class="jual-benefit-icon">
                <i class="fa fa-check-square-o"></i>
            </div>
            <div class="jual-benefit-text">
                <h4>Review Admin Sebelum Tayang</h4>
                <p>Setiap iklan diperiksa kelengkapan datanya oleh admin sebelum ditampilkan ke publik.</p>
            </div>
        </div>

        <div class="jual-benefit-card">
            <div class="jual-benefit-icon">
                <i class="fa fa-cube"></i>
            </div>
            <div class="jual-benefit-text">
                <h4>Tayang di 3D Virtual Showroom</h4>
                <p>Pengunjung pameran dapat melihat unit motor Anda dalam visual 3D interaktif.</p>
            </div>
        </div>

        <div class="jual-benefit-card">
            <div class="jual-benefit-icon">
                <i class="fa fa-money"></i>
            </div>
            <div class="jual-benefit-text">
                <h4>Harga Transparan & Cepat Cair</h4>
                <p>Bebas biaya pendaftaran awal, negosiasi harga transparan dan aman.</p>
            </div>
        </div>
    </div>

    {{-- Success Notification --}}
    @if(session('success_submission'))
        @php $sub = session('success_submission'); @endphp
        <div class="jual-success-alert">
            <i class="fa fa-check-circle"></i>
            <div style="flex: 1;">
                <h3>Pengajuan Motor Berhasil Dikirim & Menunggu Review Admin</h3>
                <p>
                    Unit <strong>{{ $sub['nama_motor'] }}</strong> (ID: {{ $sub['id_produk'] }}) milik <strong>{{ $sub['nama_penjual'] }}</strong> senilai <strong>Rp {{ number_format($sub['harga'], 0, ',', '.') }}</strong> telah diterima dengan status <strong>Menunggu Review</strong>. Unit akan tayang di marketplace setelah disetujui oleh admin SIMORA.
                </p>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="{{ route('produk.all') }}" class="btn-submit-jual" style="padding: 9px 18px; font-size: 13px; text-decoration: none;">
                        <i class="fa fa-motorcycle"></i> Lihat Katalog Marketplace
                    </a>
                    <a href="https://wa.me/6281234567890?text=Halo%20Admin%20SIMORA%2C%20saya%20sudah%20mengajukan%20jual%20motor%20{{ urlencode($sub['nama_motor']) }}%20(ID%3A%20{{ $sub['id_produk'] }})" target="_blank" class="btn-submit-jual" style="background: #16a34a; padding: 9px 18px; font-size: 13px; text-decoration: none;">
                        <i class="fa fa-whatsapp"></i> Konfirmasi ke Tim Kurator WA
                    </a>
                </div>
            </div>
        </div>
    @endif

    {{-- Error validation alerts --}}
    @if($errors->any())
        <div class="alert alert-danger" style="border-radius: 12px; margin-bottom: 24px;">
            <strong style="display: block; margin-bottom: 6px;"><i class="fa fa-exclamation-triangle"></i> Mohon lengkapi formulir dengan benar:</strong>
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Main Form --}}
    <form action="{{ route('jual.motor.proses') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="jual-form-card">

            {{-- Bagian 1: Jenis Iklan & Data Penjual --}}
            <h3 class="jual-section-title">
                <i class="fa fa-user-circle"></i> 1. Jenis Iklan &amp; Informasi Penjual
            </h3>

            <div class="form-grid-2" style="margin-bottom: 16px;">
                <div class="form-group-item">
                    <label>Jenis Iklan <span style="color: #e50914;">*</span></label>
                    <select name="jenis_iklan" class="form-input-control" required>
                        <option value="Jual Sendiri" {{ old('jenis_iklan', 'Jual Sendiri') == 'Jual Sendiri' ? 'selected' : '' }}>
                            Jual Sendiri (Pembeli transaksi langsung ke penjual, tanpa keranjang)
                        </option>
                        <option value="Titip Jual" {{ old('jenis_iklan') == 'Titip Jual' ? 'selected' : '' }}>
                            Titip Jual Showroom (Memakai keranjang &amp; proses kasir SIMORA)
                        </option>
                    </select>
                </div>

                <div class="form-group-item">
                    <label>Sifat Harga <span style="color: #e50914;">*</span></label>
                    <select name="harga_nego" class="form-input-control">
                        <option value="1" {{ old('harga_nego', '1') == '1' ? 'selected' : '' }}>Bisa Nego</option>
                        <option value="0" {{ old('harga_nego') === '0' ? 'selected' : '' }}>Harga Pas (Nett)</option>
                    </select>
                </div>
            </div>

            <div class="form-grid-3">
                <div class="form-group-item">
                    <label>Nama Lengkap / Nama Mitra <span style="color: #e50914;">*</span></label>
                    <input type="text" name="nama_penjual" class="form-input-control" placeholder="Contoh: Budi Santoso / Mitra Menteng" value="{{ old('nama_penjual', auth()->check() ? auth()->user()->nama : '') }}" required>
                </div>

                <div class="form-group-item">
                    <label>Nomor WhatsApp Aktif <span style="color: #e50914;">*</span></label>
                    <input type="text" name="no_wa" class="form-input-control" placeholder="Contoh: 08123456789" value="{{ old('no_wa', auth()->check() ? auth()->user()->hp : '') }}" required>
                </div>

                <div class="form-group-item">
                    <label>Kota / Lokasi Showroom <span style="color: #e50914;">*</span></label>
                    <input type="text" name="kota" class="form-input-control" placeholder="Contoh: Jakarta Selatan" value="{{ old('kota', 'Jakarta') }}" required>
                </div>
            </div>

            {{-- Bagian 2: Spesifikasi Motor --}}
            <h3 class="jual-section-title" style="margin-top: 24px;">
                <i class="fa fa-motorcycle"></i> 2. Spesifikasi Unit Motor
            </h3>

            <div class="form-grid-3">
                <div class="form-group-item">
                    <label>Merk Motor <span style="color: #e50914;">*</span></label>
                    <select name="merk" class="form-input-control" required>
                        <option value="">-- Pilih Merk --</option>
                        @foreach (($merks ?? \App\Models\Merk::aktif()->get()) as $m)
                            <option value="{{ $m->nama }}" {{ old('merk') == $m->nama ? 'selected' : '' }}>{{ $m->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group-item">
                    <label>Tipe / Model Motor <span style="color: #e50914;">*</span></label>
                    <input type="text" name="nama_motor" class="form-input-control" placeholder="Contoh: Vario 160 ABS Grande" value="{{ old('nama_motor') }}" required>
                </div>

                <div class="form-group-item">
                    <label>Kategori Transmisi</label>
                    <select name="tipe" class="form-input-control">
                        <option value="Matic">Matic</option>
                        <option value="Bebek">Bebek / Moped</option>
                        <option value="Sport">Sport</option>
                        <option value="Trail">Trail / Dual Sport</option>
                    </select>
                </div>
            </div>

            <div class="form-grid-3">
                <div class="form-group-item">
                    <label>Tahun Pembuatan <span style="color: #e50914;">*</span></label>
                    <input type="number" name="tahun" class="form-input-control" min="2000" max="2030" placeholder="Contoh: 2023" value="{{ old('tahun', 2023) }}" required>
                </div>

                <div class="form-group-item">
                    <label>Kapasitas Mesin (CC)</label>
                    <input type="number" name="kapasitas_mesin" class="form-input-control" placeholder="Contoh: 160" value="{{ old('kapasitas_mesin', 150) }}">
                </div>

                <div class="form-group-item">
                    <label>Kilometer Tempuh (KM)</label>
                    <input type="number" name="km" class="form-input-control" placeholder="Contoh: 8500" value="{{ old('km', 5000) }}">
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group-item">
                    <label>Kondisi Fisik & Mesin <span style="color: #e50914;">*</span></label>
                    <select name="kondisi" class="form-input-control" required>
                        <option value="Sangat Baik">Sangat Baik (Mulus, Servis Rutin)</option>
                        <option value="Baik">Baik (Pemakaian Wajar)</option>
                        <option value="Cukup">Cukup (Ada Lecet Pemakaian Halus)</option>
                        <option value="Perlu Perhatian">Perlu Perhatian (Ada Catatan Perbaikan)</option>
                    </select>
                </div>

                <div class="form-group-item">
                    <label>Ekspektasi Harga Jual (Rp) <span style="color: #e50914;">*</span></label>
                    <input type="number" name="harga" class="form-input-control" step="100000" placeholder="Contoh: 18500000" value="{{ old('harga') }}" required>
                </div>
            </div>

            {{-- Bagian 3: Kelengkapan Surat & Dokumen Rahasia (Khusus Admin) --}}
            <h3 class="jual-section-title" style="margin-top: 24px;">
                <i class="fa fa-file-text-o"></i> 3. Kelengkapan Surat &amp; Verifikasi Admin
            </h3>

            <div class="form-grid-3">
                <div class="form-group-item">
                    <label>Transmisi</label>
                    <select name="transmisi" class="form-input-control">
                        <option value="Otomatis" {{ old('transmisi') == 'Otomatis' ? 'selected' : '' }}>Otomatis (Matic)</option>
                        <option value="Manual" {{ old('transmisi') == 'Manual' ? 'selected' : '' }}>Manual (Kopling)</option>
                        <option value="Semi-Otomatis" {{ old('transmisi') == 'Semi-Otomatis' ? 'selected' : '' }}>Semi-Otomatis (Bebek)</option>
                    </select>
                </div>

                <div class="form-group-item">
                    <label>Status Pajak</label>
                    <select name="status_pajak" class="form-input-control">
                        <option value="Hidup" {{ old('status_pajak', 'Hidup') == 'Hidup' ? 'selected' : '' }}>Pajak Hidup</option>
                        <option value="Mati" {{ old('status_pajak') == 'Mati' ? 'selected' : '' }}>Pajak Mati</option>
                    </select>
                </div>

                <div class="form-group-item">
                    <label>Kelengkapan Surat</label>
                    <div style="display:flex;gap:14px;align-items:center;height:42px;font-size:13.5px;font-weight:700;">
                        <label style="display:inline-flex;align-items:center;gap:5px;margin:0;"><input type="checkbox" name="ada_stnk" value="1" checked> STNK</label>
                        <label style="display:inline-flex;align-items:center;gap:5px;margin:0;"><input type="checkbox" name="ada_bpkb" value="1" checked> BPKB</label>
                        <label style="display:inline-flex;align-items:center;gap:5px;margin:0;"><input type="checkbox" name="ada_faktur" value="1"> Faktur</label>
                    </div>
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group-item">
                    <label>Nomor Rangka <small style="color:#dc2626;">(Rahasia — hanya dilihat Admin)</small></label>
                    <input type="text" name="nomor_rangka" class="form-input-control" placeholder="Contoh: MH1JM8110NK123456" value="{{ old('nomor_rangka') }}" maxlength="60">
                </div>

                <div class="form-group-item">
                    <label>Upload Foto/PDF STNK/BPKB <small style="color:#dc2626;">(Privat — hanya dilihat Admin)</small></label>
                    <input type="file" name="dokumen_surat" class="form-input-control" accept=".jpg,.jpeg,.png,.pdf">
                </div>
            </div>

            {{-- Bagian 4: Foto & Deskripsi --}}
            <h3 class="jual-section-title" style="margin-top: 24px;">
                <i class="fa fa-camera"></i> 4. Foto &amp; Deskripsi Unit
            </h3>

            <div class="form-grid-2">
                <div class="form-group-item">
                    <label>Upload Foto Utama Motor (JPG/PNG, Maks. 5MB)</label>
                    <input type="file" name="foto" class="form-input-control" accept="image/jpeg,image/png,image/jpg">
                    <label style="margin-top:10px;">Foto Tambahan (Opsional, bisa pilih beberapa)</label>
                    <input type="file" name="foto_tambahan[]" class="form-input-control" accept="image/jpeg,image/png,image/jpg" multiple>
                </div>

                <div class="form-group-item">
                    <label>Catatan Kondisi &amp; Deskripsi Unit</label>
                    <textarea name="deskripsi" class="form-input-control" rows="5" placeholder="Jelaskan kondisi mesin, bodi, riwayat servis, dan catatan lainnya. Jangan tulis nomor HP pribadi di sini.">{{ old('deskripsi') }}</textarea>
                </div>
            </div>

            <div class="form-submit-box">
                <a href="{{ route('iklan.saya.index') }}" style="font-size:13.5px;font-weight:700;color:#111827;text-decoration:underline;">
                    <i class="fa fa-list"></i> Lihat Iklan Saya
                </a>
                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                    <button type="submit" name="aksi" value="draft" class="btn-submit-jual" style="background:#111827;box-shadow:none;">
                        <i class="fa fa-save"></i> Simpan sebagai Draft
                    </button>
                    <button type="submit" name="aksi" value="review" class="btn-submit-jual">
                        <i class="fa fa-paper-plane"></i> Kirim untuk Review Admin
                    </button>
                </div>
            </div>

        </div>

    </form>

</div>
@endsection
