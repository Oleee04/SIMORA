@extends('v_layouts.app')

@section('content')

<style>
    .detail-page {
        padding: 10px 0 28px;
    }

    .detail-top {
        display: grid;
        grid-template-columns: 1.08fr .92fr;
        gap: 42px;
        align-items: stretch;
    }

    /* =========================
       LEFT GALLERY - NO CARD
    ========================= */
    .detail-gallery {
        background: transparent;
        border: none;
        border-radius: 0;
        box-shadow: none;
        padding: 0;
    }

    .detail-gallery-inner {
        display: grid;
        grid-template-columns: 84px 1fr;
        gap: 20px;
        align-items: stretch;
    }

    .detail-thumbnail-row {
        display: flex;
        flex-direction: column;
        gap: 13px;
        overflow-y: auto;
        overflow-x: hidden;
        max-height: 520px;
        padding: 2px 2px 2px 0;
    }

    .detail-thumbnail {
        width: 82px;
        height: 74px;
        border: 1.5px solid #e5e5e5;
        border-radius: 16px;
        background: #fff;
        padding: 8px;
        flex: 0 0 auto;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: .25s ease;
        cursor: pointer;
    }

    .detail-thumbnail:hover {
        border-color: #111;
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(0, 0, 0, .08);
    }

    .detail-thumbnail.active {
        border-color: #e50914;
        box-shadow: 0 10px 22px rgba(229, 9, 20, .14);
    }

    .detail-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
        pointer-events: none;
    }

    .detail-main-image {
        position: relative;
        min-height: 520px;
        background: #ffffff;
        border: none;
        border-radius: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
        overflow: hidden;
    }

    .detail-main-image img {
        position: relative;
        z-index: 1;
        max-width: 88%;
        max-height: 88%;
        width: auto;
        height: auto;
        object-fit: contain;
        display: block;
        transition: .25s ease;
    }

    .detail-main-image:hover img {
        transform: scale(1.025);
    }

    .detail-badge-area {
        position: absolute;
        top: 22px;
        left: 24px;
        right: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        z-index: 3;
    }

    .detail-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 9px 16px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .3px;
        line-height: 1;
        white-space: nowrap;
    }

    .badge-merk {
        background: #0f1115;
        color: #fff;
        box-shadow: 0 8px 18px rgba(0, 0, 0, .15);
    }

    .badge-ready {
        background: #f2fff6;
        color: #18a54a;
        border: 1px solid #98e1b1;
    }

    .badge-sold {
        background: #fff3f4;
        color: #e50914;
        border: 1px solid #f1b8bc;
    }

    /* =========================
       RIGHT DETAIL - NO CARD
    ========================= */
    .detail-info {
        background: transparent;
        border: none;
        border-radius: 0;
        box-shadow: none;
        padding: 28px 0 28px 38px;
        border-left: 1px solid #eeeeee;
        display: flex;
        flex-direction: column;
    }

    .detail-label {
        color: #e50914;
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 12px;
    }

    .detail-title {
        margin: 0 0 10px;
        color: #111;
        font-size: 42px;
        font-weight: 900;
        line-height: 1.08;
        letter-spacing: -1.4px;
    }

    .detail-price {
        margin: 0 0 22px;
        color: #e50914;
        font-size: 40px;
        font-weight: 900;
        line-height: 1.1;
        letter-spacing: -1px;
    }

    .detail-meta-line {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0;
        margin: 0 0 24px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eeeeee;
        color: #444;
        font-size: 14px;
        font-weight: 700;
        line-height: 1.5;
    }

    .detail-meta-line span {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 0 12px;
        border-right: 1px solid #dddddd;
        white-space: nowrap;
    }

    .detail-meta-line span:first-child {
        padding-left: 0;
    }

    .detail-meta-line span:last-child {
        border-right: none;
        padding-right: 0;
    }

    .detail-meta-line i {
        color: #222;
        font-size: 13px;
    }

    .detail-meta-line .meta-condition {
        color: #e50914;
        font-weight: 800;
    }

    .detail-meta-line .meta-condition i {
        color: #e50914;
    }

    .short-desc-box {
        margin-bottom: 26px;
        padding: 18px 20px;
        background: #fafafa;
        border: 1px solid #eeeeee;
        border-radius: 18px;
    }

    .short-desc-box h4 {
        margin: 0 0 8px;
        color: #111;
        font-size: 17px;
        font-weight: 900;
        letter-spacing: -.3px;
    }

    .short-desc-box p {
        margin: 0;
        color: #555;
        font-size: 14px;
        line-height: 1.75;
        font-weight: 500;
    }

    .detail-note {
        margin: 0 0 24px;
        color: #777;
        font-size: 13px;
        line-height: 1.7;
    }

    .detail-note strong {
        color: #111;
        font-weight: 800;
    }

    .detail-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-top: auto;
    }

    .form-pesan-detail {
        margin: 0;
        width: 100%;
    }

    .btn-pesan-detail,
    .btn-wa-detail,
    .btn-back-full {
        width: 100%;
        height: 54px;
        border-radius: 16px;
        font-size: 15px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        transition: .25s ease;
    }

    .btn-pesan-detail {
        border: none;
        background: linear-gradient(135deg, #ff111c 0%, #e50914 100%);
        color: #fff;
        box-shadow: 0 12px 24px rgba(229, 9, 20, .22);
    }

    .btn-pesan-detail:hover {
        background: linear-gradient(135deg, #d90812 0%, #b70710 100%);
        transform: translateY(-2px);
        box-shadow: 0 15px 30px rgba(229, 9, 20, .30);
    }

    .btn-pesan-detail:disabled {
        background: #bdbdbd;
        box-shadow: none;
        cursor: not-allowed;
        transform: none;
    }

    .btn-wa-detail {
        border: 1px solid #7edc99;
        background: #fff;
        color: #1ea952 !important;
    }

    .btn-wa-detail:hover {
        background: #1ea952;
        border-color: #1ea952;
        color: #fff !important;
        transform: translateY(-2px);
    }

    .btn-back-full {
        grid-column: 1 / -1;
        border: 1px solid #dddddd;
        background: #fff;
        color: #111 !important;
    }

    .btn-back-full:hover {
        background: #111;
        border-color: #111;
        color: #fff !important;
        transform: translateY(-2px);
    }

    /* =========================
       RESPONSIVE
    ========================= */
    @media (max-width: 991px) {
        .detail-top {
            grid-template-columns: 1fr;
            gap: 30px;
        }

        .detail-info {
            padding: 0;
            border-left: none;
        }

        .detail-main-image {
            min-height: 420px;
        }

        .detail-title {
            font-size: 34px;
        }

        .detail-price {
            font-size: 34px;
        }
    }

    @media (max-width: 576px) {
        .detail-gallery-inner {
            grid-template-columns: 1fr;
        }

        .detail-main-image {
            min-height: 320px;
            padding: 24px;
            border-radius: 0;
        }

        .detail-thumbnail-row {
            order: 2;
            flex-direction: row;
            max-height: none;
            overflow-x: auto;
            overflow-y: hidden;
            padding-bottom: 4px;
        }

        .detail-thumbnail {
            width: 82px;
            height: 70px;
        }

        .detail-title {
            font-size: 28px;
        }

        .detail-price {
            font-size: 30px;
        }

        .detail-meta-line {
            gap: 8px;
        }

        .detail-meta-line span {
            border-right: none;
            padding: 0;
        }

        .detail-actions {
            grid-template-columns: 1fr;
        }

        .btn-back-full {
            grid-column: auto;
        }
    }
</style>

<div class="detail-page">

    <div class="detail-top">

        <div class="detail-gallery">
            <div class="detail-gallery-inner">

                <div class="detail-thumbnail-row">
                    @php
                        $thumbLg = ($row->foto && file_exists(public_path('storage/img-produk/thumb_lg_' . $row->foto)))
                            ? asset('storage/img-produk/thumb_lg_' . $row->foto)
                            : (($row->foto && file_exists(public_path('storage/img-produk/' . $row->foto)))
                                ? asset('storage/img-produk/' . $row->foto)
                                : asset('image/no-image.png'));
                        $thumbSm = ($row->foto && file_exists(public_path('storage/img-produk/thumb_sm_' . $row->foto)))
                            ? asset('storage/img-produk/thumb_sm_' . $row->foto)
                            : $thumbLg;
                    @endphp
                    <div
                        class="detail-thumbnail active"
                        data-image="{{ $thumbLg }}"
                    >
                        <img src="{{ $thumbSm }}" alt="{{ $row->nama_motor }}" onerror="this.onerror=null;this.src='{{ asset('image/no-image.png') }}';">
                    </div>

                    @if (isset($fotoProdukTambahan))
                        @foreach ($fotoProdukTambahan as $item)
                            @if (
                                (isset($item->id_produk) && $item->id_produk == $row->id_produk) ||
                                (isset($item->produk_id) && $item->produk_id == $row->id_produk)
                            )
                                <div
                                    class="detail-thumbnail"
                                    data-image="{{ asset('storage/img-produk/' . $item->foto) }}"
                                >
                                    <img src="{{ asset('storage/img-produk/' . $item->foto) }}" alt="{{ $row->nama_motor }}" onerror="this.onerror=null;this.src='{{ asset('image/no-image.png') }}';">
                                </div>
                            @endif
                        @endforeach
                    @endif
                </div>

                <div class="detail-main-image">
                    <div class="detail-badge-area">
                        <span class="detail-badge badge-merk">
                            {{ $row->merk ?? '-' }}
                        </span>

                        @if ($row->status == 'Tersedia')
                            <span class="detail-badge badge-ready">
                                {{ $row->status }}
                            </span>
                        @else
                            <span class="detail-badge badge-sold">
                                {{ $row->status }}
                            </span>
                        @endif
                    </div>

                    <img
                        id="mainDetailImage"
                        src="{{ $thumbLg }}"
                        alt="{{ $row->nama_motor }}"
                        onerror="this.onerror=null;this.src='{{ asset('image/no-image.png') }}';"
                    >
                </div>

            </div>
        </div>

        <div class="detail-info">
            <div class="detail-label">Detail Motor</div>

            <h2 class="detail-title">
                {{ $row->nama_motor }}
            </h2>

            <h3 class="detail-price">
                Rp {{ number_format($row->harga, 0, ',', '.') }}
                <span style="font-size: 13px; font-weight: 800; padding: 4px 10px; border-radius: 999px; background: #f3f4f6; color: #111827; vertical-align: middle; margin-left: 8px;">
                    {{ ($row->harga_nego ?? true) ? 'Bisa Nego' : 'Harga Pas' }}
                </span>
            </h3>

            <div class="detail-meta-line">
                <span>
                    <i class="fa fa-calendar"></i>
                    {{ $row->tahun ?? '-' }}
                </span>

                <span>
                    <i class="fa fa-sliders"></i>
                    {{ $row->tipe ?? '-' }}
                </span>

                <span>
                    <i class="fa fa-cogs"></i>
                    {{ $row->kapasitas_mesin ?? '-' }} CC
                </span>

                <span>
                    <i class="fa fa-dashboard"></i>
                    {{ $row->km ? number_format($row->km, 0, ',', '.') . ' KM' : '-' }}
                </span>

                <span class="meta-condition">
                    <i class="fa fa-check-circle"></i>
                    {{ $row->kondisi ?? '-' }}
                </span>
            </div>

            <div class="short-desc-box">
                <h4>Deskripsi Motor</h4>
                <p>
                    {{ $row->deskripsi_publik ? \Illuminate\Support\Str::limit(strip_tags($row->deskripsi_publik), 180) : 'Motor siap pakai dan informasi deskripsi belum tersedia.' }}
                </p>
            </div>

            {{-- Informasi Penjual Berdasarkan Data Asli --}}
            @php
                $penjualNama = $row->nama_penjual ?: (optional($row->user)->nama ?: 'Showroom SIMORA');
                $penjualPeran = optional($row->user)->roleLabel() ?? 'Showroom';
                $penjualKota = $row->kota_penjual ?: 'Lokasi belum diisi';
            @endphp
            <div class="marketplace-seller-box" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px 18px; margin: 20px 0;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; flex-wrap: wrap; gap: 8px;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="width: 36px; height: 36px; border-radius: 50%; background: #fee2e2; color: #dc2626; display: flex; align-items: center; justify-content: center; font-size: 15px;">
                            <i class="fa fa-user"></i>
                        </div>
                        <div>
                            <h4 style="margin: 0; font-size: 14px; font-weight: 800; color: #0f172a;">
                                <a href="{{ route('penjual.profil', $row->id_user) }}" style="color:#0f172a;text-decoration:underline;">
                                    {{ $penjualNama }}
                                </a>
                                @if (optional($row->user)->is_verified)
                                    <span style="margin-left:6px;padding:2px 8px;border-radius:999px;background:#dcfce7;color:#166534;font-size:11px;font-weight:800;">
                                        <i class="fa fa-check-circle"></i> Terverifikasi
                                    </span>
                                @endif
                            </h4>
                            <span style="font-size: 12px; color: #475569; font-weight: 600;">
                                {{ $penjualPeran }} • <a href="{{ route('penjual.profil', $row->id_user) }}" style="color:#dc2626;font-weight:700;">Lihat Profil Penjual</a>
                            </span>
                        </div>
                    </div>
                    <span style="background: #f1f5f9; color: #1e293b; font-size: 12px; font-weight: 700; padding: 4px 10px; border-radius: 20px;">
                        <i class="fa fa-map-marker"></i> {{ $penjualKota }}
                    </span>
                </div>
                <div style="font-size: 12px; color: #475569; padding-top: 8px; border-top: 1px dashed #cbd5e1;">
                    <i class="fa fa-info-circle"></i> Periksa kondisi fisik motor dan kelengkapan surat (STNK/BPKB) secara langsung sebelum melakukan pembayaran.
                </div>
            </div>

            <p class="detail-note">
                <strong>Catatan:</strong> Pastikan data motor sudah sesuai sebelum melakukan pemesanan.
                Kamu bisa menghubungi admin untuk menanyakan informasi lebih lanjut sebelum melakukan pemesanan.
            </p>

            <div class="detail-actions">
                @if ($row->status == 'Tersedia')
                    @if ($row->usesCart())
                        <form action="{{ route('order.addToCart', $row->id_produk) }}" method="post" class="form-pesan-detail">
                            @csrf
                            <button type="submit" class="btn-pesan-detail">
                                <i class="fa fa-shopping-cart"></i> Pesan Motor (Keranjang)
                            </button>
                        </form>
                    @else
                        <div style="grid-column: 1 / -1; background: #fff7ed; border: 1.5px solid #fdba74; color: #7c2d12; padding: 12px 14px; border-radius: 12px; font-size: 13px; font-weight: 700;">
                            <i class="fa fa-handshake-o"></i> Iklan <strong>Jual Sendiri</strong> — transaksi langsung dengan penjual tanpa keranjang.
                        </div>
                    @endif
                @else
                    <button type="button" class="btn-pesan-detail" disabled>
                        <i class="fa fa-ban"></i> Motor Terjual
                    </button>
                @endif

                <a href="{{ route('lokasi') }}" class="btn-wa-detail">
                    <i class="fa fa-whatsapp"></i> Konsultasi WA
                </a>

                <a href="{{ route('produk.all') }}" class="btn-back-full">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            </div>

            {{-- Aksi Marketplace: Chat & Tawar, Favorit, Bandingkan, Bagikan, & Laporkan --}}
            @php
                $shareUrl = urlencode(route('produk.detail', $row->id_produk));
                $shareText = urlencode('Lihat motor ' . $row->nama_motor . ' (' . $row->tahun . ') Rp ' . number_format($row->harga, 0, ',', '.') . ' di SIMORA: ');
            @endphp
            <div style="margin-top:16px;padding-top:14px;border-top:1px solid #e5e7eb;display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
                @if ($row->status == 'Tersedia')
                    <form action="{{ route('chat.start', $row->id_produk) }}" method="POST" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn-cari-katalog" style="min-height:40px;padding:8px 14px;font-size:13px;">
                            <i class="fa fa-comments"></i> Chat &amp; Tawar Penjual
                        </button>
                    </form>
                @endif

                <form action="{{ route('favorit.toggle', $row->id_produk) }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn-reset-katalog" style="min-height:40px;padding:8px 12px;font-size:13px;">
                        <i class="fa fa-heart-o"></i> Favorit
                    </button>
                </form>

                <form action="{{ route('bandingkan.toggle', $row->id_produk) }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn-reset-katalog" style="min-height:40px;padding:8px 12px;font-size:13px;">
                        <i class="fa fa-balance-scale"></i> Bandingkan
                    </button>
                </form>

                <a href="https://wa.me/?text={{ $shareText . $shareUrl }}" target="_blank" rel="noopener" class="btn-reset-katalog" style="min-height:40px;padding:8px 12px;font-size:13px;text-decoration:none;">
                    <i class="fa fa-whatsapp"></i> Bagikan WA
                </a>

                <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" class="btn-reset-katalog" style="min-height:40px;padding:8px 12px;font-size:13px;text-decoration:none;">
                    <i class="fa fa-facebook"></i> Facebook
                </a>

                <a href="https://twitter.com/intent/tweet?text={{ $shareText }}&url={{ $shareUrl }}" target="_blank" rel="noopener" class="btn-reset-katalog" style="min-height:40px;padding:8px 12px;font-size:13px;text-decoration:none;">
                    <i class="fa fa-share-alt"></i> X
                </a>
            </div>

            @auth
                <form action="{{ route('laporan.store') }}" method="POST" style="margin-top:12px;display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                    @csrf
                    <input type="hidden" name="target_tipe" value="iklan">
                    <input type="hidden" name="target_id" value="{{ $row->id_produk }}">
                    <select name="alasan" class="cf-input" style="height:36px;width:auto;font-size:12.5px;" required>
                        <option value="">Laporkan iklan ini...</option>
                        <option value="Harga atau informasi tidak sesuai">Harga / info tidak sesuai</option>
                        <option value="Indikasi penipuan">Indikasi penipuan</option>
                        <option value="Motor sudah terjual / duplikat">Motor sudah terjual / duplikat</option>
                    </select>
                    <button type="submit" class="btn-reset-katalog" style="min-height:36px;padding:5px 11px;font-size:12.5px;">
                        <i class="fa fa-flag"></i> Laporkan
                    </button>
                </form>
            @endauth
        </div>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const mainImage = document.getElementById('mainDetailImage');
        const thumbnails = document.querySelectorAll('.detail-thumbnail');

        thumbnails.forEach(function (thumbnail) {
            thumbnail.addEventListener('click', function () {
                const newImage = this.getAttribute('data-image');

                if (newImage && mainImage) {
                    mainImage.src = newImage;
                }

                thumbnails.forEach(function (item) {
                    item.classList.remove('active');
                });

                this.classList.add('active');
            });
        });
    });
</script>

@endsection