@extends('admin.layouts.app')

@section('content')

<style>
    :root {
        --brand-red: #d71920;
        --brand-red-dark: #b9151b;
        --dark: #252a32;
        --text-value: #3f4650;
        --muted: #8a919b;
        --border: #eceef2;
        --soft-bg: #fafafa;
        --white: #ffffff;
    }

    .produk-show-page {
        padding: 8px 0 28px;
    }

    /* HEADER HALAMAN */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .page-title-wrap {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .page-icon {
        width: 48px;
        height: 48px;
        border-radius: 16px;
        background: #fff1f1;
        color: var(--brand-red);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }

    .page-title h4 {
        margin: 0;
        color: var(--dark);
        font-size: 24px;
        font-weight: 900;
        line-height: 1.2;
    }

    .page-title p {
        margin: 5px 0 0;
        color: var(--muted);
        font-size: 13.5px;
    }

    /* PANEL */
    .show-panel {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 22px;
        padding: 22px;
        height: 100%;
        box-shadow: 0 10px 26px rgba(17, 24, 39, 0.04);
    }

    .panel-title {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
        color: var(--dark);
        font-size: 18px;
        font-weight: 900;
    }

    .panel-title i {
        color: var(--brand-red);
        font-size: 17px;
    }

    /* BAGIAN DETAIL MOTOR */
    .product-top {
        display: flex;
        gap: 18px;
        align-items: flex-start;
        padding-bottom: 20px;
        margin-bottom: 18px;
        border-bottom: 1px solid var(--border);
    }

    .main-photo-wrap {
        width: 180px;
        height: 135px;
        flex-shrink: 0;
        border-radius: 18px;
        overflow: hidden;
        background: #f5f5f5;
        border: 1px solid var(--border);
    }

    .main-photo {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .product-summary {
        min-width: 0;
        flex: 1;
    }

    .product-summary h5 {
        margin: 2px 0 5px;
        font-size: 22px;
        font-weight: 900;
        color: var(--dark);
        line-height: 1.25;
    }

    .product-id {
        color: var(--muted);
        font-size: 12.5px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .product-price {
        margin-bottom: 12px;
        color: var(--brand-red);
        font-size: 22px;
        font-weight: 900;
        line-height: 1.2;
    }

    .summary-badge-wrap {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    /* DETAIL LIST, BUKAN CARD */
    .detail-list {
        margin: 0;
    }

    .detail-row {
        display: grid;
        grid-template-columns: 165px minmax(0, 1fr);
        align-items: center;
        gap: 16px;
        min-height: 50px;
        border-bottom: 1px solid var(--border);
    }

    .detail-row:last-child {
        border-bottom: none;
    }

    .detail-label {
        color: var(--muted);
        font-size: 13.5px;
        font-weight: 800;
    }

    .detail-value {
        color: var(--text-value);
        font-size: 14.5px;
        font-weight: 700;
    }

    .detail-value.price {
        color: var(--brand-red);
        font-weight: 800;
    }

    /* BADGE */
    .badge-soft {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 13px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 900;
        line-height: 1;
    }

    .badge-soft.success {
        background: #eaf8f0;
        color: #149253;
    }

    .badge-soft.warning {
        background: #fff3e2;
        color: #d97706;
    }

    .badge-soft.danger {
        background: #fdebec;
        color: #d71920;
    }

    .badge-soft.secondary {
        background: #f1f3f5;
        color: #6b7280;
    }

    /* DESKRIPSI */
    .deskripsi-section {
        margin-top: 20px;
    }

    .section-mini-title {
        color: var(--dark);
        font-size: 14px;
        font-weight: 900;
        margin-bottom: 10px;
    }

    .deskripsi-box {
        min-height: 92px;
        border: 1px solid var(--border);
        background: var(--soft-bg);
        border-radius: 16px;
        padding: 15px 16px;
        color: #58616d;
        font-size: 14px;
        line-height: 1.7;
        font-weight: 500;
    }

    /* FOTO TAMBAHAN */
    .foto-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 20px;
    }

    .foto-card {
        border: 1px solid var(--border);
        border-radius: 18px;
        overflow: hidden;
        background: var(--white);
    }

    .foto-card img {
        width: 100%;
        height: 150px;
        object-fit: cover;
        display: block;
    }

    .foto-card form {
        padding: 10px;
    }

    .btn-delete-foto {
        width: 100%;
        height: 38px;
        border-radius: 12px;
        border: 1px solid #ffd4d7;
        background: #fff4f4;
        color: var(--brand-red);
        font-size: 13px;
        font-weight: 800;
        transition: 0.2s ease;
    }

    .btn-delete-foto:hover {
        background: #ffe9eb;
        color: var(--brand-red-dark);
    }

    .empty-photo {
        min-height: 160px;
        border: 1px dashed #d9dde3;
        border-radius: 18px;
        background: #fbfbfb;
        color: var(--muted);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 10px;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .empty-photo i {
        font-size: 28px;
        color: #c5cad2;
    }

    /* TAMBAH FOTO */
    .add-photo-box {
        padding-top: 18px;
        border-top: 1px solid var(--border);
    }

    .add-photo-title {
        color: var(--dark);
        font-size: 15px;
        font-weight: 900;
        margin-bottom: 12px;
    }

    .form-control {
        height: 48px;
        border-radius: 14px;
        border: 1px solid #dfe3e8;
        padding: 11px 14px;
        font-size: 14px;
        color: var(--text-value);
        background: #fff;
        box-shadow: none !important;
    }

    .form-control:focus {
        border-color: var(--brand-red);
        box-shadow: 0 0 0 0.16rem rgba(215, 25, 32, 0.12) !important;
    }

    .photo-note {
        margin-top: 8px;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.5;
    }

    /* BUTTON */
    .btn-brand {
        background: var(--brand-red);
        border: 1px solid var(--brand-red);
        color: #fff;
        border-radius: 13px;
        padding: 10px 20px;
        font-weight: 800;
        box-shadow: none;
    }

    .btn-brand:hover {
        background: var(--brand-red-dark);
        border-color: var(--brand-red-dark);
        color: #fff;
    }

    .btn-soft {
        background: #6b7280;
        border: 1px solid #6b7280;
        color: #fff;
        border-radius: 13px;
        padding: 10px 22px;
        font-weight: 800;
        box-shadow: none;
    }

    .btn-soft:hover {
        background: #4b5563;
        border-color: #4b5563;
        color: #fff;
    }

    .show-footer {
        margin-top: 22px;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        flex-wrap: wrap;
    }

    @media (max-width: 991px) {
        .product-top {
            flex-direction: column;
        }

        .main-photo-wrap {
            width: 100%;
            height: 220px;
        }
    }

    @media (max-width: 768px) {
        .page-header {
            align-items: flex-start;
        }

        .page-title h4 {
            font-size: 21px;
        }

        .show-panel {
            padding: 18px;
        }

        .detail-row {
            grid-template-columns: 1fr;
            gap: 5px;
            padding: 13px 0;
        }

        .foto-grid {
            grid-template-columns: 1fr;
        }

        .show-footer {
            flex-direction: column-reverse;
        }

        .show-footer .btn {
            width: 100%;
        }
    }
</style>

<div class="container-fluid">
    <div class="produk-show-page">

        <div class="page-header">
            <div class="page-title-wrap">
                <div class="page-icon">
                    <i class="fas fa-images"></i>
                </div>

                <div class="page-title">
                    <h4>{{ $judul }}</h4>
                    <p>Detail data motor dan pengelolaan foto tambahan produk.</p>
                </div>
            </div>
        </div>

        <div class="row">

            <!-- Detail Produk -->
            <div class="col-lg-6 mb-4">
                <div class="show-panel">

                    <div class="panel-title">
                        <i class="fas fa-motorcycle"></i>
                        Detail Motor
                    </div>

                    <div class="product-top">
                        <div class="main-photo-wrap">
                            @if ($show->foto)
                                <img src="{{ asset('storage/img-produk/' . $show->foto) }}"
                                     class="main-photo"
                                     alt="{{ $show->nama_motor }}">
                            @else
                                <img src="{{ asset('storage/img-produk/img-default.jpg') }}"
                                     class="main-photo"
                                     alt="Foto Default">
                            @endif
                        </div>

                        <div class="product-summary">
                            <h5>{{ $show->nama_motor }}</h5>
                            <div class="product-id">ID Produk: {{ $show->id_produk }}</div>

                            <div class="product-price">
                                Rp {{ number_format($show->harga, 0, ',', '.') }}
                            </div>

                            <div class="summary-badge-wrap">
                                @if ($show->status == 'Tersedia')
                                    <span class="badge-soft success">
                                        <i class="fas fa-check-circle"></i>
                                        Tersedia
                                    </span>
                                @elseif ($show->status == 'Terjual')
                                    <span class="badge-soft secondary">
                                        <i class="fas fa-times-circle"></i>
                                        Terjual
                                    </span>
                                @else
                                    <span class="badge-soft secondary">Belum Diisi</span>
                                @endif

                               @if ($show->kondisi == 'sangat baik')
                                    <span class="badge-soft success">Sangat Baik</span>
                                @elseif ($show->kondisi == 'Baik')
                                    <span class="badge-soft warning">Baik</span>
                                @elseif ($show->kondisi == 'Cukup')
                                    <span class="badge-soft warning">Cukup</span>
                                @elseif ($show->kondisi == 'Perlu Perhatian')
                                    <span class="badge-soft danger">Perlu Perhatian</span>
                                @else
                                    <span class="badge-soft secondary">Belum Diisi</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="detail-list">

                        <div class="detail-row">
                            <div class="detail-label">Merk</div>
                            <div class="detail-value">{{ $show->merk ?? '-' }}</div>
                        </div>

                        <div class="detail-row">
                            <div class="detail-label">Tipe</div>
                            <div class="detail-value">
                                {{ $show->tipe ? ucfirst($show->tipe) : 'Belum Diisi' }}
                            </div>
                        </div>

                        <div class="detail-row">
                            <div class="detail-label">Tahun</div>
                            <div class="detail-value">{{ $show->tahun ?? '-' }}</div>
                        </div>

                        <div class="detail-row">
                            <div class="detail-label">Kapasitas Mesin</div>
                            <div class="detail-value">
                                {{ $show->kapasitas_mesin ? $show->kapasitas_mesin . ' cc' : '-' }}
                            </div>
                        </div>

                        <div class="detail-row">
                            <div class="detail-label">Harga</div>
                            <div class="detail-value price">
                                Rp {{ number_format($show->harga, 0, ',', '.') }}
                            </div>
                        </div>

                        <div class="detail-row">
                            <div class="detail-label">Kondisi</div>
                            <div class="detail-value">
                                @if ($show->kondisi == 'sangat baik')
                                    Sangat Baik
                                @elseif ($show->kondisi == 'Baik')
                                    Baik
                                @elseif ($show->kondisi == 'Cukup')
                                    Cukup
                                @elseif ($show->kondisi == 'Perlu Perhatian')
                                    Perlu Perhatian
                                @else
                                    Belum Diisi
                                @endif
                            </div>
                        </div>

                        <div class="detail-row">
                            <div class="detail-label">Status</div>
                            <div class="detail-value">
                                @if ($show->status == 'Tersedia')
                                    Tersedia
                                @elseif ($show->status == 'Terjual')
                                    Terjual
                                @else
                                    Belum Diisi
                                @endif
                            </div>
                        </div>

                    </div>

                    <div class="deskripsi-section">
                        <div class="section-mini-title">Deskripsi</div>
                        <div class="deskripsi-box">
                            {{ $show->deskripsi ? $show->deskripsi : 'Belum ada deskripsi produk.' }}
                        </div>
                    </div>

                </div>
            </div>

            <!-- Foto Tambahan -->
            <div class="col-lg-6 mb-4">
                <div class="show-panel">

                    <div class="panel-title">
                        <i class="fas fa-photo-video"></i>
                        Foto Tambahan
                    </div>

                    @if ($show->gambar && $show->gambar->count() > 0)
                        <div class="foto-grid">
                            @foreach($show->gambar as $gambar)
                                <div class="foto-card">
                                    <img src="{{ asset('storage/img-produk/' . $gambar->foto) }}"
                                         alt="Foto Tambahan">

                                    <form action="{{ route('backend.foto_produk.destroy', $gambar->id) }}"
                                          method="post"
                                          style="margin: 0;">
                                        @csrf
                                        @method('delete')

                                        <button type="submit"
                                                class="btn-delete-foto show_confirm"
                                                data-konf-delete="foto tambahan">
                                            <i class="fas fa-trash mr-1"></i>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-photo">
                            <i class="fas fa-image"></i>
                            Belum ada foto tambahan.
                        </div>
                    @endif

                    <div class="add-photo-box">
                        <form action="{{ route('backend.foto_produk.store') }}"
                              method="post"
                              enctype="multipart/form-data">
                            @csrf

                            <input type="hidden" name="id_produk" value="{{ $show->id_produk }}">

                            <div class="add-photo-title">
                                Tambah Foto Baru
                            </div>

                            <input type="file"
                                   name="foto_produk[]"
                                   class="form-control @error('foto_produk') is-invalid @enderror @error('foto_produk.*') is-invalid @enderror"
                                   multiple>

                            <div class="photo-note">
                                Kamu bisa memilih lebih dari satu foto. Format JPG, JPEG, PNG, GIF. Maksimal 1 MB per foto.
                            </div>

                            @error('foto_produk')
                                <span class="invalid-feedback d-block alert-danger" role="alert">
                                    {{ $message }}
                                </span>
                            @enderror

                            @error('foto_produk.*')
                                <span class="invalid-feedback d-block alert-danger" role="alert">
                                    {{ $message }}
                                </span>
                            @enderror

                            <button type="submit" class="btn btn-brand mt-3">
                                <i class="fas fa-plus mr-1"></i>
                                Simpan Foto
                            </button>
                        </form>
                    </div>

                </div>
            </div>

        </div>

        <div class="show-footer">
            <a href="{{ route('backend.produk.index') }}" class="btn btn-soft">
                Kembali
            </a>

            <a href="{{ route('backend.produk.edit', $show->id_produk) }}" class="btn btn-brand">
                Edit Produk
            </a>

            <form method="POST" action="{{ route('backend.produk.destroy', $show->id_produk) }}" class="m-0 d-inline">
                @csrf
                @method('DELETE')
                <input type="hidden" name="force" value="1">
                <button
                    type="submit"
                    class="btn btn-outline-danger show_confirm"
                    data-konf-delete="{{ $show->nama_motor }}"
                    data-confirm-title="Hapus permanen produk?"
                    data-confirm-message="Produk {{ $show->nama_motor }}, seluruh foto, dokumen, chat, dan riwayat terkait akan dihapus permanen!"
                    data-confirm-button="Ya, hapus permanen"
                >
                    <i class="fas fa-trash mr-1"></i> Hapus Permanen
                </button>
            </form>
        </div>

    </div>
</div>

@endsection