@extends('v_layouts.app')

@section('content')

<div class="produk-page">

    @if ($isSimpleMode ?? false)
        @php
            $simpleBrandList = [
                ['nama' => 'Honda', 'tag' => 'Terlaris'],
                ['nama' => 'Yamaha', 'tag' => 'Sport & Matic'],
                ['nama' => 'Suzuki', 'tag' => 'Tangguh'],
                ['nama' => 'Kawasaki', 'tag' => 'Sport'],
                ['nama' => 'Vespa', 'tag' => 'Klasik'],
            ];
            $simplePriceRanges = [
                ['label' => 'Di Bawah Rp 15 Jt', 'sub' => 'Harian & Ekonomis', 'badge' => 'HEMAT', 'accent' => 'red', 'params' => ['harga_max' => 15000000]],
                ['label' => 'Rp 15 – 25 Juta', 'sub' => 'Pilihan Terpopuler', 'badge' => 'POPULER', 'accent' => 'dark', 'params' => ['harga_min' => 15000000, 'harga_max' => 25000000]],
                ['label' => 'Rp 25 – 40 Juta', 'sub' => 'Matic Besar & Sport', 'badge' => 'PREMIUM', 'accent' => 'red', 'params' => ['harga_min' => 25000000, 'harga_max' => 40000000]],
                ['label' => 'Di Atas Rp 40 Jt', 'sub' => 'Koleksi & Performa', 'badge' => 'FLAGSHIP', 'accent' => 'dark', 'params' => ['harga_min' => 40000000]],
            ];
        @endphp

        {{-- Bagian Merk & Kisaran Harga (Khusus Mode Sederhana) --}}
        <section class="simple-discover" aria-label="Jelajah Berdasarkan Merk dan Kisaran Harga">
            <div class="simple-discover-block simple-discover-brands">
                <div class="simple-block-head">
                    <span class="simple-sticker simple-sticker--dark"><i class="fa fa-flag-checkered" aria-hidden="true"></i> MERK FAVORIT</span>
                    <h2 class="simple-block-title">Pilih <span>Merk Motor</span></h2>
                </div>
                <div class="simple-brand-grid">
                    @foreach ($simpleBrandList as $b)
                        <a href="{{ route('produk.all', ['merk' => $b['nama']]) }}" class="simple-brand-tile">
                            <span class="simple-brand-tile-icon" aria-hidden="true"><i class="fa fa-motorcycle"></i></span>
                            <span class="simple-brand-tile-body">
                                <strong>{{ $b['nama'] }}</strong>
                                <small>{{ $b['tag'] }}</small>
                            </span>
                            <i class="fa fa-arrow-right simple-brand-tile-arrow" aria-hidden="true"></i>
                        </a>
                    @endforeach
                    <a href="{{ route('produk.all') }}" class="simple-brand-tile simple-brand-tile--all">
                        <span class="simple-brand-tile-icon" aria-hidden="true"><i class="fa fa-th-large"></i></span>
                        <span class="simple-brand-tile-body">
                            <strong>Semua Merk</strong>
                            <small>Buka Katalog Lengkap</small>
                        </span>
                        <i class="fa fa-arrow-right simple-brand-tile-arrow" aria-hidden="true"></i>
                    </a>
                </div>
            </div>

            <div class="simple-discover-block simple-discover-prices">
                <div class="simple-block-head">
                    <span class="simple-sticker simple-sticker--red"><i class="fa fa-tags" aria-hidden="true"></i> KISARAN HARGA</span>
                    <h2 class="simple-block-title">Sesuaikan <span>Budget Anda</span></h2>
                </div>
                <div class="simple-price-grid">
                    @foreach ($simplePriceRanges as $pr)
                        <a href="{{ route('produk.all', $pr['params']) }}" class="simple-price-tile simple-price-tile--{{ $pr['accent'] }}">
                            <span class="simple-price-badge">{{ $pr['badge'] }}</span>
                            <strong>{{ $pr['label'] }}</strong>
                            <span>{{ $pr['sub'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <div class="produk-header">
        @if ($isSimpleMode ?? false)
            <span class="simple-sticker simple-sticker--red" style="margin-bottom:10px;">
                <i class="fa fa-fire" aria-hidden="true"></i> MOTOR TERBARU
            </span>
        @endif
        <h2 class="produk-title">
            Pilihan Motor <span>Bekas</span>
        </h2>
    </div>

    @if ($produk->count() > 0)
        <div class="produk-grid">
            @foreach ($produk as $row)
                <div class="motor-card" data-nama="{{ $row->nama_motor }}" data-tipe="{{ $row->tipe }}" data-cc="{{ $row->kapasitas_mesin }}" data-harga="{{ (int) $row->harga }}" data-tahun="{{ $row->tahun }}">

                    <div class="motor-image">
                        <div class="motor-badge-area">
                            <span class="motor-badge badge-merk">
                                {{ $row->merk ?? '-' }}
                            </span>

                            @if ($row->isUnggulanAktif())
                                <span class="motor-badge" style="background:#dc2626;color:#ffffff;">
                                    <i class="fa fa-star"></i> Unggulan
                                </span>
                            @elseif ($row->status == 'Tersedia')
                                <span class="motor-badge badge-ready">
                                    {{ $row->status }}
                                </span>
                            @else
                                <span class="motor-badge badge-sold">
                                    {{ $row->status }}
                                </span>
                            @endif
                        </div>

                        @php
                            $fotoPath = $row->foto ? public_path('storage/img-produk/thumb_md_' . $row->foto) : null;
                            $fotoOrigPath = $row->foto ? public_path('storage/img-produk/' . $row->foto) : null;
                            if ($fotoPath && file_exists($fotoPath)) {
                                $berandaImgSrc = asset('storage/img-produk/thumb_md_' . $row->foto);
                            } elseif ($fotoOrigPath && file_exists($fotoOrigPath)) {
                                $berandaImgSrc = asset('storage/img-produk/' . $row->foto);
                            } else {
                                $berandaImgSrc = asset('image/no-image.png');
                            }
                        @endphp
                        <img src="{{ $berandaImgSrc }}" alt="{{ $row->nama_motor }}" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='{{ asset('image/no-image.png') }}';">
                    </div>

                    <div class="motor-body">
                        <h2 class="motor-name">
                            <a href="{{ route('produk.detail', $row->id_produk) }}">
                                {{ $row->nama_motor }}
                            </a>
                        </h2>

                        <h3 class="motor-price">
                            Rp {{ number_format($row->harga, 0, ',', '.') }}
                        </h3>

                        <div class="motor-spec-line">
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
                        </div>

                        <div class="motor-condition">
                            <i class="fa fa-check"></i>
                            <span>Kondisi: {{ $row->kondisi ?? '-' }}</span>
                        </div>

                        <div class="motor-dealer-line" style="display: flex; align-items: center; justify-content: space-between; font-size: 12px; color: #475569; margin-top: 6px; padding-top: 6px; border-top: 1px dashed #e2e8f0;">
                            <span style="color: #111827; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
                                <i class="fa fa-user-o"></i> {{ $row->nama_penjual ?: (optional($row->user)->nama ?: 'Showroom SIMORA') }}
                            </span>
                            <span style="color: #64748b; display: inline-flex; align-items: center; gap: 3px;">
                                <i class="fa fa-map-marker"></i> {{ $row->kota_penjual ?: 'Lokasi belum diisi' }}
                            </span>
                        </div>

                        <div class="motor-actions">
                            <a href="{{ route('produk.detail', $row->id_produk) }}" class="btn-detail-motor" title="Lihat Detail Motor">
                                Lihat Detail <i class="fa fa-arrow-right" aria-hidden="true"></i>
                            </a>

                            @if ($row->status == 'Tersedia')
                                <form action="{{ route('order.addToCart', $row->id_produk) }}" method="post" class="form-pesan">
                                    @csrf
                                    <button type="submit" class="btn-pesan">
                                        <i class="fa fa-shopping-cart"></i> Pesan Motor
                                    </button>
                                </form>
                            @else
                                <button type="button" class="btn-pesan" disabled>
                                    <i class="fa fa-ban"></i> Terjual
                                </button>
                            @endif
                        </div>
                    </div>

                </div>
            @endforeach
        </div>

        <div class="produk-pagination">
            {{ $produk->links('vendor.pagination.custom') }}
        </div>
    @else
        <div class="empty-produk">
            <i class="fa fa-motorcycle"></i>
            <h3>Belum Ada Motor Tersedia</h3>
            <p>Data motor akan tampil setelah admin menambahkan produk.</p>
        </div>
    @endif

</div>

@endsection
