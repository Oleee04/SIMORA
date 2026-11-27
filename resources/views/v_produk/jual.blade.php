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
            Dapatkan penawaran harga terbaik langsung dari calon pembeli dan jaringan mitra showroom se-Jabodetabek. Unit Anda akan otomatis tayang di katalog marketplace dan <strong>3D Virtual Showroom</strong> interaktif.
        </p>
    </div>

    {{-- 3 Value Points --}}
    <div class="jual-benefits-grid">
        <div class="jual-benefit-card">
            <div class="jual-benefit-icon">
                <i class="fa fa-shield"></i>
            </div>
            <div class="jual-benefit-text">
                <h4>Verified Dealer Partner</h4>
                <p>Unit melalui verifikasi data legalitas agar pembeli percaya dan cepat laku.</p>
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

            {{-- Bagian 1: Data Penjual / Mitra --}}
            <h3 class="jual-section-title">
                <i class="fa fa-user-circle"></i> 1. Informasi Penjual / Mitra Showroom
            </h3>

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
                        <option value="Honda" {{ old('merk') == 'Honda' ? 'selected' : '' }}>Honda</option>
                        <option value="Yamaha" {{ old('merk') == 'Yamaha' ? 'selected' : '' }}>Yamaha</option>
                        <option value="Suzuki" {{ old('merk') == 'Suzuki' ? 'selected' : '' }}>Suzuki</option>
                        <option value="Kawasaki" {{ old('merk') == 'Kawasaki' ? 'selected' : '' }}>Kawasaki</option>
                        <option value="Vespa" {{ old('merk') == 'Vespa' ? 'selected' : '' }}>Vespa</option>
                        <option value="Lainnya" {{ old('merk') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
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

            {{-- Bagian 3: Foto & Dokumen --}}
            <h3 class="jual-section-title" style="margin-top: 24px;">
                <i class="fa fa-camera"></i> 3. Foto & Deskripsi Unit
            </h3>

            <div class="form-grid-2">
                <div class="form-group-item">
                    <label>Upload Foto Utama Motor (Format JPG/PNG, Maks. 5MB)</label>
                    <input type="file" name="foto" class="form-input-control" accept="image/jpeg,image/png,image/jpg">
                    <small style="color: #64748b; font-size: 11.5px; margin-top: 4px;">Foto sudut samping atau depan yang jelas disarankan untuk tampilan terbaik di 3D Virtual Showroom.</small>
                </div>

                <div class="form-group-item">
                    <label>Catatan Kelengkapan & Pajak</label>
                    <textarea name="deskripsi" class="form-input-control" rows="3" placeholder="Contoh: BPKB & STNK lengkap atas nama pribadi, pajak hidup s/d Nov 2026, kunci cadangan ada.">{{ old('deskripsi') }}</textarea>
                </div>
            </div>

            <div class="form-submit-box">
                <div style="font-size: 12.5px; color: #64748b;">
                    <i class="fa fa-check-square-o" style="color: #16a34a;"></i> Dengan menerbitkan unit, Anda menyetujui syarat & ketentuan marketplace SIMORA.
                </div>
                <button type="submit" class="btn-submit-jual">
                    <i class="fa fa-paper-plane"></i> Terbitkan Motor ke Marketplace
                </button>
            </div>

        </div>

    </form>

</div>
@endsection
