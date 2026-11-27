@extends('v_layouts.app')

@section('content')

<div class="produk-page">

    <div class="produk-header">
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
