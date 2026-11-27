@extends('v_layouts.app')

@section('content')
<div class="produk-page" style="padding:8px 0 36px;">
    <h2 style="font-size:28px;font-weight:900;color:#111;margin-bottom:16px;">Motor <span style="color:#dc2626;">Favorit</span> Saya</h2>

    @if (session('success'))
        <div class="alert alert-success" style="border-radius:12px;">{{ session('success') }}</div>
    @endif

    @if ($favorits->count() > 0)
        <div class="produk-grid">
            @foreach ($favorits as $fav)
                @php
                    $row = $fav->produk;
                    $imgSrc = ($row->foto && file_exists(public_path('storage/img-produk/' . $row->foto)))
                        ? asset('storage/img-produk/' . $row->foto)
                        : asset('image/no-image.png');
                @endphp
                <article class="motor-card">
                    <div class="motor-image">
                        <img src="{{ $imgSrc }}" alt="{{ $row->nama_motor }}" loading="lazy">
                    </div>
                    <div class="motor-body">
                        <h3 class="motor-price">Rp {{ number_format($row->harga, 0, ',', '.') }}</h3>
                        <h2 class="motor-name"><a href="{{ route('produk.detail', $row->id_produk) }}">{{ $row->nama_motor }}</a></h2>
                        <div class="motor-spec-line">
                            <span>{{ $row->tahun }}</span>
                            <span>{{ number_format($row->km ?? 0, 0, ',', '.') }} KM</span>
                            <span>{{ $row->kota_penjual ?: 'Lokasi belum diisi' }}</span>
                        </div>
                        <div class="motor-actions" style="display:flex;gap:8px;margin-top:12px;">
                            <a href="{{ route('produk.detail', $row->id_produk) }}" class="btn-detail-motor" style="flex:1;">Lihat Detail</a>
                            <form action="{{ route('favorit.toggle', $row->id_produk) }}" method="POST" style="margin:0;">
                                @csrf
                                <button type="submit" class="btn-reset-katalog" title="Hapus Favorit"><i class="fa fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="empty-produk">
            <i class="fa fa-heart-o"></i>
            <h3>Belum Ada Motor Favorit</h3>
            <p>Klik tombol "Simpan Favorit" pada halaman detail motor yang Anda minati.</p>
            <a href="{{ route('produk.all') }}" class="btn-cari-katalog" style="margin-top:12px;text-decoration:none;">Jelajahi Motor</a>
        </div>
    @endif
</div>
@endsection
