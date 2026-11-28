@extends('v_layouts.app')

@section('content')
<div class="produk-page">

    {{-- KARTU 5 KEBUTUHAN (GAYA POSTER HORIZONTAL, MINIM TEKS) --}}
    @include('v_marketplace.partials.kebutuhan-cards', ['needCards' => $needCards, 'kebutuhanAktif' => $kebutuhanAktif])

    {{-- FILTER RINGKAS MERK & BUDGET --}}
    <div class="catalog-filter" style="padding:14px 20px;margin-bottom:24px;">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                <span class="mp-badge mp-badge--red">{{ strtoupper($presetAktif['label']) }}</span>
                <span style="font-size:13.5px;font-weight:700;color:#4b5563;">{{ $presetAktif['deskripsi'] }}</span>
            </div>

            <form method="GET" action="{{ route('spk.rekomendasi') }}" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;margin:0;">
                <input type="hidden" name="kebutuhan" value="{{ $kebutuhanAktif }}">
                <select name="merk" class="cf-input" style="width:145px;height:38px;">
                    <option value="">Semua Merk</option>
                    @foreach ($merks as $m)
                        <option value="{{ $m->nama }}" {{ $merkFilter === $m->nama ? 'selected' : '' }}>{{ $m->nama }}</option>
                    @endforeach
                </select>
                <input type="number" name="harga_max" value="{{ $hargaMax }}" class="cf-input" style="width:165px;height:38px;" placeholder="Budget maks (Rp)" step="500000">
                <button type="submit" class="btn-cari-katalog" style="height:38px;padding:0 16px;font-size:12.5px;">Terapkan</button>
            </form>
        </div>
    </div>

    {{-- HASIL REKOMENDASI MOTOR TERBAIK --}}
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:16px;">
        <h2 class="mp-section-title" style="font-size:22px;">
            Rekomendasi Motor — <span>{{ $presetAktif['label'] }}</span>
        </h2>
        <span style="font-size:13px;font-weight:800;color:#4b5563;">{{ count($hasil['ranking']) }} motor tersedia</span>
    </div>

    @if (count($hasil['ranking']) > 0)
        <div class="mp-product-grid">
            @foreach (array_slice($hasil['ranking'], 0, 12) as $idx => $item)
                @php $unit = $produkMap[$item['id_produk']] ?? null; @endphp
                @if ($unit)
                    <a href="{{ route('produk.detail', $unit->id_produk) }}" class="mp-card" style="{{ $idx === 0 ? 'border-color:#dc2626;' : '' }}">
                        <div class="mp-card-media">
                            <div class="mp-card-badges">
                                <span class="mp-badge {{ $idx < 3 ? 'mp-badge--red' : 'mp-badge--black' }}">
                                    #{{ $item['ranking'] }} {{ $idx === 0 ? 'TERBAIK' : '' }}
                                </span>
                                <span class="mp-badge mp-badge--black">{{ $unit->merk ?? '-' }}</span>
                            </div>
                            <img src="{{ $unit->foto ? asset('storage/img-produk/' . $unit->foto) : asset('image/no-image.png') }}"
                                 onerror="this.onerror=null;this.src='{{ asset('image/no-image.png') }}';"
                                 alt="{{ $unit->nama_motor }}">
                        </div>
                        <div class="mp-card-body">
                            <h3 class="mp-card-title">{{ $unit->nama_motor }}</h3>
                            <div class="mp-card-price">Rp {{ number_format($unit->harga, 0, ',', '.') }}</div>
                            <div class="mp-card-specs">
                                <span class="mp-spec-pill">{{ $unit->tahun }}</span>
                                <span class="mp-spec-pill">{{ $unit->kapasitas_mesin }} CC</span>
                                <span class="mp-spec-pill">{{ number_format($unit->km, 0, ',', '.') }} KM</span>
                                <span class="mp-spec-pill">{{ ucfirst($unit->kondisi) }}</span>
                            </div>
                            <div class="mp-card-seller">
                                <span><i class="fa fa-check-circle" style="color:#16a34a;"></i> {{ $unit->nama_penjual ?: optional($unit->user)->nama }}</span>
                                <span><i class="fa fa-map-marker" style="color:#dc2626;"></i> {{ $unit->kota_penjual ?: 'Indonesia' }}</span>
                            </div>
                        </div>
                    </a>
                @endif
            @endforeach
        </div>
    @else
        <div class="catalog-filter" style="text-align:center;padding:36px;">
            <strong>Tidak ada unit motor tayang yang cocok dengan filter Anda.</strong>
        </div>
    @endif
</div>
@endsection
