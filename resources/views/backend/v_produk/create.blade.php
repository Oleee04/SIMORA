@extends('backend.v_layouts.app')

@section('content')

<style>
    :root {
        --brand-red: #dc2626;
        --brand-red-dark: #b91c1c;
        --brand-red-soft: #fff1f1;
        --dark: #111827;
        --muted: #6b7280;
        --muted-light: #9ca3af;
        --border: #e5e7eb;
        --soft-bg: #f9fafb;
        --white: #ffffff;
        --danger-bg: #fff1f2;
        --danger-text: #dc2626;
    }

    .produk-page {
        padding: 4px 0 28px;
    }

    .produk-title-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .produk-title h3 {
        margin: 0;
        font-size: 25px;
        font-weight: 900;
        color: var(--dark);
        letter-spacing: -0.5px;
        line-height: 1.2;
    }

    .produk-title p {
        margin: 7px 0 0;
        font-size: 14px;
        color: var(--muted);
        line-height: 1.45;
    }

    .btn-primary-red,
    .btn-outline-dark {
        min-height: 44px;
        border-radius: 13px;
        padding: 10px 18px;
        font-size: 13.5px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        transition: 0.2s ease;
        white-space: nowrap;
        cursor: pointer;
        border: 1px solid transparent;
        box-shadow: none !important;
    }

    .btn-primary-red {
        background: var(--brand-red);
        color: var(--white);
        border-color: var(--brand-red);
    }

    .btn-primary-red:hover {
        background: var(--brand-red-dark);
        border-color: var(--brand-red-dark);
        color: var(--white);
        text-decoration: none;
    }

    .btn-outline-dark {
        background: var(--white);
        color: var(--dark);
        border-color: var(--border);
    }

    .btn-outline-dark:hover {
        background: var(--dark);
        border-color: var(--dark);
        color: var(--white);
        text-decoration: none;
    }

    .produk-form-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 22px;
        box-shadow: 0 12px 28px rgba(17, 24, 39, 0.045);
        overflow: hidden;
    }

    .produk-form-header {
        padding: 18px 22px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
    }

    .produk-form-header h5 {
        margin: 0;
        font-size: 19px;
        font-weight: 900;
        color: var(--dark);
        line-height: 1.25;
    }

    .produk-form-header p {
        margin: 5px 0 0;
        font-size: 12.5px;
        color: var(--muted);
        line-height: 1.45;
    }

    .produk-form-body {
        padding: 22px;
    }

    .form-layout {
        display: grid;
        grid-template-columns: 320px minmax(0, 1fr);
        gap: 22px;
        align-items: start;
    }

    .photo-panel {
        position: sticky;
        top: 20px;
    }

    .photo-box {
        border: 1px solid var(--border);
        border-radius: 20px;
        background: var(--soft-bg);
        padding: 14px;
    }

    .foto-preview {
        width: 100%;
        height: 225px;
        object-fit: cover;
        border-radius: 16px;
        background: #f3f4f6;
        border: 1px solid var(--border);
        display: block;
        margin-bottom: 14px;
    }

    .photo-title {
        font-size: 14px;
        font-weight: 900;
        color: var(--dark);
        margin-bottom: 6px;
    }

    .photo-desc {
        font-size: 12.5px;
        color: var(--muted);
        line-height: 1.45;
        margin-bottom: 12px;
    }

    .file-input {
        width: 100%;
        min-height: 43px;
        border-radius: 13px;
        border: 1px solid var(--border);
        background: var(--white);
        color: var(--dark);
        font-size: 13px;
        padding: 9px 12px;
        outline: none !important;
        box-shadow: none !important;
    }

    .file-input:focus {
        border-color: var(--brand-red);
        box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.08) !important;
    }

    .photo-note {
        margin-top: 12px;
        padding: 10px 12px;
        border-radius: 14px;
        background: var(--white);
        border: 1px solid var(--border);
        color: var(--muted);
        font-size: 12px;
        line-height: 1.45;
        display: flex;
        gap: 8px;
        align-items: flex-start;
    }

    .photo-note i {
        color: var(--brand-red);
        margin-top: 2px;
    }

    .form-panel {
        min-width: 0;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        column-gap: 16px;
        row-gap: 17px;
    }

    .form-group {
        margin-bottom: 0;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 800;
        color: var(--dark);
    }

    .form-control {
        width: 100%;
        height: 43px;
        border-radius: 13px;
        border: 1px solid var(--border);
        background: var(--white);
        color: var(--dark);
        font-size: 13.5px;
        padding: 10px 13px;
        box-shadow: none !important;
        outline: none !important;
        transition: 0.2s ease;
    }

    .form-control::placeholder {
        color: var(--muted-light);
    }

    .form-control:hover {
        border-color: #d1d5db;
    }

    .form-control:focus {
        border-color: var(--brand-red);
        box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.08) !important;
        background: var(--white);
        color: var(--dark);
    }

    select.form-control {
        padding: 9px 13px;
        cursor: pointer;
        appearance: auto;
        -webkit-appearance: menulist;
        -moz-appearance: menulist;
    }

    textarea.form-control {
        min-height: 118px;
        height: auto;
        resize: vertical;
        line-height: 1.5;
        padding-top: 12px;
        padding-bottom: 12px;
    }

    .field-help {
        margin-top: 6px;
        font-size: 11.8px;
        color: var(--muted-light);
        line-height: 1.4;
    }

    .invalid-feedback {
        font-size: 12.5px;
        margin-top: 6px;
        font-weight: 700;
        color: var(--danger-text);
    }

    .is-invalid {
        border-color: var(--danger-text) !important;
    }

    .form-footer {
        margin-top: 22px;
        padding-top: 18px;
        border-top: 1px solid var(--border);
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-save {
        min-width: 150px;
    }

    .produk-page input,
    .produk-page select,
    .produk-page textarea,
    .produk-page .btn,
    .produk-page .form-control {
        box-shadow: none !important;
    }

    @media (max-width: 992px) {
        .form-layout {
            grid-template-columns: 1fr;
        }

        .photo-panel {
            position: static;
        }

        .foto-preview {
            height: 260px;
        }
    }

    @media (max-width: 768px) {
        .produk-page {
            padding: 0 0 22px;
        }

        .produk-title-row {
            display: block;
        }

        .produk-title h3 {
            font-size: 23px;
        }

        .produk-title-row .btn-outline-dark {
            margin-top: 14px;
            width: 100%;
        }

        .produk-form-header {
            padding: 16px;
        }

        .produk-form-body {
            padding: 16px;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .foto-preview {
            height: 190px;
        }

        .form-footer {
            flex-direction: column-reverse;
        }

        .form-footer a,
        .form-footer button {
            width: 100%;
        }
    }
</style>

<div class="container-fluid">
    <div class="produk-page">

        <div class="produk-title-row">
            <div class="produk-title">
                <h3>{{ $judul }}</h3>
                <p>Input data motor bekas secara lengkap agar stok produk showroom mudah dikelola.</p>
            </div>

            <a href="{{ route('backend.produk.index') }}" class="btn-outline-dark">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
        </div>

       <form action="{{ route('backend.produk.store') }}" method="post" enctype="multipart/form-data" novalidate>
            @csrf

            <div class="produk-form-card">
                <div class="produk-form-header">
                    <div>
                        <h5>Form Data Motor</h5>
                        <p>Lengkapi informasi motor, harga, status, dan foto produk.</p>
                    </div>
                </div>

                <div class="produk-form-body">
                    <div class="form-layout">

                        <div class="photo-panel">
                            <div class="photo-box">
                                <img 
                                    src="{{ asset('storage/img-produk/img-default.jpg') }}"
                                    class="foto-preview"
                                    id="fotoPreview"
                                    alt="Foto Default"
                                >

                                <div class="photo-title">Foto Motor</div>
                                <div class="photo-desc">
                                    Pilih foto utama yang jelas agar data produk lebih mudah dikenali.
                                </div>

                                <input 
                                    type="file"
                                    name="foto"
                                    id="fotoInput"
                                    class="form-control file-input @error('foto') is-invalid @enderror"
                                    accept="image/*"
                                    required
                                >

                                <div class="photo-note">
                                    <i class="fas fa-circle-info"></i>
                                    <span>Format JPG, JPEG, PNG, atau GIF. Ukuran maksimal 1 MB.</span>
                                </div>

                                @error('foto')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-panel">
                            <div class="form-grid">

                                <div class="form-group">
                                    <label class="form-label">Nama Motor</label>
                                    <input 
                                        type="text"
                                        name="nama_motor"
                                        value="{{ old('nama_motor') }}"
                                        class="form-control @error('nama_motor') is-invalid @enderror"
                                        placeholder="Contoh: Honda Beat Street"
                                        required
                                    >
                                    @error('nama_motor')
                                        <span class="invalid-feedback d-block" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Merk</label>
                                    <select name="merk" class="form-control @error('merk') is-invalid @enderror" required>
                                        <option value="">Pilih merk motor</option>
                                        @foreach (($merks ?? \App\Models\Merk::aktif()->get()) as $m)
                                            <option value="{{ $m->nama }}" {{ old('merk') == $m->nama ? 'selected' : '' }}>{{ $m->nama }}</option>
                                        @endforeach
                                    </select>
                                    @error('merk')
                                        <span class="invalid-feedback d-block" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Tipe</label>
                                    <input 
                                        type="text"
                                        name="tipe"
                                        value="{{ old('tipe') }}"
                                        class="form-control @error('tipe') is-invalid @enderror"
                                        placeholder="Contoh: Matic, Sport, Bebek, Trail"
                                        required
                                    >
                                    @error('tipe')
                                        <span class="invalid-feedback d-block" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Tahun</label>
                                    <input 
                                        type="text"
                                        name="tahun"
                                        value="{{ old('tahun') }}"
                                        class="form-control @error('tahun') is-invalid @enderror"
                                        placeholder="Contoh: 2021"
                                        maxlength="4"
                                        required
                                    >
                                    @error('tahun')
                                        <span class="invalid-feedback d-block" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Kapasitas Mesin</label>
                                    <input 
                                        type="text"
                                        name="kapasitas_mesin"
                                        value="{{ old('kapasitas_mesin') }}"
                                        class="form-control @error('kapasitas_mesin') is-invalid @enderror"
                                        placeholder="Contoh: 150"
                                        required
                                    >
                                    <div class="field-help">Isi angka saja, contoh: 150.</div>
                                    @error('kapasitas_mesin')
                                        <span class="invalid-feedback d-block" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Jarak Tempuh (KM)</label>
                                    <input 
                                        type="text"
                                        name="km"
                                        value="{{ old('km') }}"
                                        class="form-control @error('km') is-invalid @enderror"
                                        placeholder="Contoh: 12000"
                                        required
                                    >
                                    <div class="field-help">Isi angka kilometer tanpa titik.</div>
                                    @error('km')
                                        <span class="invalid-feedback d-block" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Kondisi</label>
                                    <select name="kondisi" class="form-control @error('kondisi') is-invalid @enderror" required>
                                        <option value="sangat baik" {{ old('kondisi') == 'sangat baik' ? 'selected' : '' }}>Sangat Baik</option>
                                        <option value="Baik" {{ old('kondisi') == 'Baik' ? 'selected' : '' }}>Baik</option>
                                        <option value="Cukup" {{ old('kondisi') == 'Cukup' ? 'selected' : '' }}>Cukup</option>
                                        <option value="Perlu Perhatian" {{ old('kondisi') == 'Perlu Perhatian' ? 'selected' : '' }}>Perlu Perhatian</option>
                                    </select>
                                    @error('kondisi')
                                        <span class="invalid-feedback d-block" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                                        <option value="Tersedia" {{ old('status') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                                        <option value="Terjual" {{ old('status') == 'Terjual' ? 'selected' : '' }}>Terjual</option>
                                    </select>
                                    @error('status')
                                        <span class="invalid-feedback d-block" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group full">
                                    <label class="form-label">Harga</label>
                                    <input 
                                        type="text"
                                        name="harga"
                                        value="{{ old('harga') }}"
                                        class="form-control @error('harga') is-invalid @enderror"
                                        placeholder="Contoh: 15000000"
                                        required
                                    >
                                    <div class="field-help">Isi nominal tanpa titik atau koma. Contoh: 15000000.</div>
                                    @error('harga')
                                        <span class="invalid-feedback d-block" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Pilih Model 3D (.glb) Opsional</label>
                                    <select name="model_3d" class="form-control">
                                        <option value="">-- Gunakan Foto Studio (Tanpa Model 3D) --</option>
                                        @foreach (($availableModels ?? []) as $mdl)
                                            <option value="{{ $mdl }}" {{ old('model_3d') == $mdl ? 'selected' : '' }}>{{ basename($mdl) }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Atau Unggah Model 3D Baru (.glb, maks 15MB)</label>
                                    <input type="file" name="model_3d_file" class="form-control" accept=".glb">
                                </div>

                                <div class="form-group full">
                                    <label class="form-label">Deskripsi</label>
                                    <textarea 
                                        name="deskripsi"
                                        class="form-control @error('deskripsi') is-invalid @enderror"
                                        rows="4"
                                        placeholder="Tuliskan kondisi motor, kelengkapan surat, pajak, atau informasi penting lainnya"
                                        required
                                    >{{ old('deskripsi') }}</textarea>
                                    @error('deskripsi')
                                        <span class="invalid-feedback d-block" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                            </div>
                        </div>

                    </div>

                    <div class="form-footer">
                        <a href="{{ route('backend.produk.index') }}" class="btn-outline-dark">
                            Batal
                        </a>

                        <button type="submit" class="btn-primary-red btn-save">
                            <i class="fas fa-save"></i>
                            Simpan Produk
                        </button>
                    </div>
                </div>
            </div>

        </form>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const fotoInput = document.getElementById('fotoInput');
        const fotoPreview = document.getElementById('fotoPreview');
        const STORAGE_KEY = 'fotoPreviewData';

        // Restore preview jika ada data tersimpan (setelah validasi gagal)
        const savedPhoto = sessionStorage.getItem(STORAGE_KEY);
        if (savedPhoto) {
            fotoPreview.setAttribute('src', savedPhoto);
        }

        fotoInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (event) {
                    fotoPreview.setAttribute('src', event.target.result);
                    // Simpan ke sessionStorage
                    sessionStorage.setItem(STORAGE_KEY, event.target.result);
                };
                reader.readAsDataURL(file);
            }
        });

        // Hapus sessionStorage jika form berhasil submit
        document.querySelector('form').addEventListener('submit', function () {
            // Biarkan tersimpan dulu, hapus hanya jika redirect ke halaman lain
        });
    });
</script>

@endsection