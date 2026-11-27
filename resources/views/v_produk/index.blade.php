@extends('v_layouts.app')

@section('content')

<div class="produk-page">

    <div class="produk-header">
        <div class="produk-top">
            <h2 class="produk-title">
                Pilihan Motor <span>Bekas</span>
            </h2>

            <p class="produk-subtitle">
                Temukan motor bekas yang sesuai dengan kebutuhanmu.
            </p>
        </div>

        <div class="catalog-filter">
            <form action="{{ route('produk.all') }}" method="GET" class="catalog-filter-form">

                <div class="catalog-filter-item">
                    <label class="catalog-filter-label">Merk</label>

                    <div class="custom-select" data-placeholder="Semua Merk">
                        <input type="hidden" name="merk" class="custom-select-input" value="{{ request('merk') }}">

                        <button type="button" class="custom-select-trigger">
                            <span>
                                @if (request('merk'))
                                    {{ request('merk') }}
                                @else
                                    Semua Merk
                                @endif
                            </span>
                            <i class="fa fa-chevron-down"></i>
                        </button>

                        <ul class="custom-select-menu">
                            <li class="custom-select-option {{ request('merk') == '' ? 'active' : '' }}" data-value="">Semua Merk</li>
                            <li class="custom-select-option {{ request('merk') == 'Yamaha' ? 'active' : '' }}" data-value="Yamaha">Yamaha</li>
                            <li class="custom-select-option {{ request('merk') == 'Honda' ? 'active' : '' }}" data-value="Honda">Honda</li>
                            <li class="custom-select-option {{ request('merk') == 'Suzuki' ? 'active' : '' }}" data-value="Suzuki">Suzuki</li>
                            <li class="custom-select-option {{ request('merk') == 'Kawasaki' ? 'active' : '' }}" data-value="Kawasaki">Kawasaki</li>
                            <li class="custom-select-option {{ request('merk') == 'Benelli' ? 'active' : '' }}" data-value="Benelli">Benelli</li>
                            <li class="custom-select-option {{ request('merk') == 'Yadea' ? 'active' : '' }}" data-value="Yadea">Yadea</li>
                        </ul>
                    </div>
                </div>

                <div class="catalog-filter-item">
                    <label class="catalog-filter-label">Tahun</label>

                    <div class="custom-select" data-placeholder="Semua Tahun">
                        <input type="hidden" name="tahun" class="custom-select-input" value="{{ request('tahun') }}">

                        <button type="button" class="custom-select-trigger">
                            <span>
                                @if (request('tahun'))
                                    {{ request('tahun') }}
                                @else
                                    Semua Tahun
                                @endif
                            </span>
                            <i class="fa fa-chevron-down"></i>
                        </button>

                        <ul class="custom-select-menu">
                            <li class="custom-select-option {{ request('tahun') == '' ? 'active' : '' }}" data-value="">Semua Tahun</li>
                            @for ($tahun = date('Y'); $tahun >= 2015; $tahun--)
                                <li class="custom-select-option {{ request('tahun') == $tahun ? 'active' : '' }}" data-value="{{ $tahun }}">
                                    {{ $tahun }}
                                </li>
                            @endfor
                        </ul>
                    </div>
                </div>

                <div class="catalog-filter-item">
                    <label class="catalog-filter-label">Tipe</label>
                    <input type="text" name="tipe" class="catalog-control"
                        placeholder="Semua Tipe"
                        value="{{ request('tipe') }}">
                </div>

                <div class="catalog-filter-item">
                    <label class="catalog-filter-label">Harga</label>

                    <div class="custom-select" data-placeholder="Semua Harga">
                        <input type="hidden" name="harga" class="custom-select-input" value="{{ request('harga') }}">

                        <button type="button" class="custom-select-trigger">
                            <span>
                                @if (request('harga') == 'dibawah_10')
                                    Di bawah Rp 10 juta
                                @elseif (request('harga') == '10_15')
                                    Rp 10 - 15 juta
                                @elseif (request('harga') == '15_20')
                                    Rp 15 - 20 juta
                                @elseif (request('harga') == '20_25')
                                    Rp 20 - 25 juta
                                @elseif (request('harga') == 'diatas_25')
                                    Di atas Rp 25 juta
                                @else
                                    Semua Harga
                                @endif
                            </span>
                            <i class="fa fa-chevron-down"></i>
                        </button>

                        <ul class="custom-select-menu">
                            <li class="custom-select-option {{ request('harga') == '' ? 'active' : '' }}" data-value="">Semua Harga</li>
                            <li class="custom-select-option {{ request('harga') == 'dibawah_10' ? 'active' : '' }}" data-value="dibawah_10">Di bawah Rp 10 juta</li>
                            <li class="custom-select-option {{ request('harga') == '10_15' ? 'active' : '' }}" data-value="10_15">Rp 10 - 15 juta</li>
                            <li class="custom-select-option {{ request('harga') == '15_20' ? 'active' : '' }}" data-value="15_20">Rp 15 - 20 juta</li>
                            <li class="custom-select-option {{ request('harga') == '20_25' ? 'active' : '' }}" data-value="20_25">Rp 20 - 25 juta</li>
                            <li class="custom-select-option {{ request('harga') == 'diatas_25' ? 'active' : '' }}" data-value="diatas_25">Di atas Rp 25 juta</li>
                        </ul>
                    </div>
                </div>

                <button type="submit" class="btn-cari-katalog">
                    <i class="fa fa-search"></i> Cari
                </button>

                <a href="{{ route('produk.all') }}" class="btn-reset-katalog">
                    <i class="fa fa-refresh"></i> Reset
                </a>

            </form>

            @if (request()->filled('merk') || request()->filled('tahun') || request()->filled('tipe') || request()->filled('harga'))
                <div class="filter-info">

                    @if (request()->filled('merk'))
                        <span class="filter-chip">
                            {{ request('merk') }}
                        </span>
                    @endif

                    @if (request()->filled('tahun'))
                        <span class="filter-chip">
                            Tahun {{ request('tahun') }}
                        </span>
                    @endif

                    @if (request()->filled('tipe'))
                        <span class="filter-chip">
                            {{ request('tipe') }}
                        </span>
                    @endif

                    @if (request()->filled('harga'))
                        <span class="filter-chip">
                            @if (request('harga') == 'dibawah_10')
                                Di bawah Rp 10 juta
                            @elseif (request('harga') == '10_15')
                                Rp 10 - 15 juta
                            @elseif (request('harga') == '15_20')
                                Rp 15 - 20 juta
                            @elseif (request('harga') == '20_25')
                                Rp 20 - 25 juta
                            @elseif (request('harga') == 'diatas_25')
                                Di atas Rp 25 juta
                            @endif
                        </span>
                    @endif

                </div>
            @endif
        </div>

        <p class="produk-result-text">
            Menampilkan {{ $produk->total() }} motor
        </p>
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

                            @if ($row->status == 'Tersedia')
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
                                $katalogImgSrc = asset('storage/img-produk/thumb_md_' . $row->foto);
                            } elseif ($fotoOrigPath && file_exists($fotoOrigPath)) {
                                $katalogImgSrc = asset('storage/img-produk/' . $row->foto);
                            } else {
                                $katalogImgSrc = asset('image/no-image.png');
                            }
                        @endphp
                        <img src="{{ $katalogImgSrc }}" alt="{{ $row->nama_motor }}" onerror="this.onerror=null;this.src='{{ asset('image/no-image.png') }}';">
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
                            <a href="{{ route('produk.detail', $row->id_produk) }}" class="btn-detail-motor" title="Detail Motor">
                                Detail <i class="fa fa-arrow-right"></i>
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

            @if (request()->filled('merk') || request()->filled('tahun') || request()->filled('tipe') || request()->filled('harga'))
                <h3>Motor Tidak Ditemukan</h3>
                <p>Coba ubah atau hapus filter untuk melihat pilihan motor lainnya.</p>
            @else
                <h3>Belum Ada Motor Tersedia</h3>
                <p>Data motor akan tampil setelah admin menambahkan produk.</p>
            @endif
        </div>
    @endif

</div>

@endsection
