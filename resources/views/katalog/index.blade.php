@extends('layouts.app')

@section('content')
@php
    $hasAdvancedFilter = request()->filled('harga_min')
        || request()->filled('tahun_min')
        || request()->filled('km_max')
        || request()->filled('cc_min')
        || request()->filled('kota')
        || request()->filled('status_pajak')
        || request()->filled('jarak');
@endphp

<div class="produk-page">

    <div class="mp-section-head" style="margin-bottom:18px;">
        <div>
            <span class="mp-section-tag mp-section-tag--red">KATALOG MARKETPLACE</span>
            <h1 class="mp-section-title">Daftar Motor <span>Bekas</span></h1>
            <p style="margin:6px 0 0;color:#4b5563;font-size:14px;font-weight:500;">
                Temukan unit siap pakai dari showroom terverifikasi. Filter cepat berdasarkan merk, budget, tahun, kilometer, dan lokasi.
            </p>
        </div>
        <a href="{{ route('spk.rekomendasi') }}" class="mp-btn-outline">
            <i class="fa fa-trophy" style="color:#dc2626;"></i> Rekomendasi
        </a>
    </div>

    @if ($errors->any())
        <div class="simora-state-box simora-state-error" role="alert">
            <i class="fa fa-exclamation-circle" aria-hidden="true"></i>
            <div>
                <strong>Filter pencarian tidak valid</strong>
                <ul style="margin:4px 0 0;padding-left:18px;">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- FILTER CARD RINGKAS & RAPI --}}
    <div class="catalog-filter">
        <form action="{{ route('produk.all') }}" method="GET" id="catalogFilterForm">
            <div class="catalog-filter-grid">
                <div class="cf-field">
                    <label for="filterQ">Cari Motor</label>
                    <input type="text" id="filterQ" name="q" class="cf-input"
                        placeholder="Merk, model, warna (misal: NMAX, R15)..."
                        value="{{ request('q') }}">
                </div>

                <div class="cf-field">
                    <label for="filterShowroom">Showroom</label>
                    <select id="filterShowroom" name="showroom" class="cf-input">
                        <option value="">Semua Showroom</option>
                        @foreach (($showroomList ?? collect()) as $sr)
                            <option value="{{ $sr['id_user'] }}" {{ request('showroom') == $sr['id_user'] ? 'selected' : '' }}>
                                {{ $sr['nama'] }} ({{ $sr['total'] }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="cf-field">
                    <label for="filterMerk">Merk</label>
                    <select id="filterMerk" name="merk" class="cf-input">
                        <option value="">Semua Merk</option>
                        @foreach (($merks ?? collect()) as $m)
                            <option value="{{ $m->nama }}" {{ request('merk') == $m->nama ? 'selected' : '' }}>{{ $m->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="cf-field">
                    <label for="filterSort">Urutkan</label>
                    <select id="filterSort" name="sort" class="cf-input">
                        <option value="terbaru" {{ ($sortAktif ?? 'terbaru') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                        <option value="termurah" {{ ($sortAktif ?? '') == 'termurah' ? 'selected' : '' }}>Harga Termurah</option>
                        <option value="termahal" {{ ($sortAktif ?? '') == 'termahal' ? 'selected' : '' }}>Harga Termahal</option>
                        <option value="terdekat" {{ ($sortAktif ?? '') == 'terdekat' ? 'selected' : '' }}>Terdekat</option>
                    </select>
                </div>

                <div class="cf-field">
                    <label for="filterHargaMax">Budget Maksimal (Rp)</label>
                    <input type="number" id="filterHargaMax" name="harga_max" class="cf-input" min="0" step="500000"
                        placeholder="Contoh: 25000000" value="{{ request('harga_max') }}">
                </div>

                <div class="cf-field">
                    <label for="filterKota">Kota / Lokasi</label>
                    <input type="text" id="filterKota" name="kota" class="cf-input" list="kotaSuggestions"
                        placeholder="Semua Kota" value="{{ request('kota') }}">
                    <datalist id="kotaSuggestions">
                        @foreach (($kotaList ?? collect()) as $kotaItem)
                            <option value="{{ $kotaItem }}"></option>
                        @endforeach
                    </datalist>
                </div>

                <div class="cf-actions" style="grid-column: span 2; justify-content: flex-end;">
                    <button type="submit" class="btn-cari-katalog" id="btnSubmitFilter">
                        <i class="fa fa-search" aria-hidden="true"></i> Cari Motor
                    </button>
                    <a href="{{ route('produk.all') }}" class="btn-reset-katalog">
                        <i class="fa fa-refresh" aria-hidden="true"></i> Reset
                    </a>
                </div>
            </div>

            {{-- FILTER LANJUTAN (COLLAPSIBLE AGAR HALAMAN BERSIH) --}}
            <details {{ $hasAdvancedFilter ? 'open' : '' }} style="margin-top:16px;padding-top:14px;border-top:1.5px dashed #e2e8f0;">
                <summary style="font-size:13px;font-weight:800;color:#111111;cursor:pointer;list-style:none;display:inline-flex;align-items:center;gap:7px;">
                    <i class="fa fa-sliders" style="color:#dc2626;"></i> Filter Lanjutan (Harga Min, Tahun, KM, CC, Pajak, Jarak)
                </summary>
                <div class="catalog-filter-grid" style="margin-top:14px;">
                    <div class="cf-field">
                        <label for="filterHargaMin">Harga Min (Rp)</label>
                        <input type="number" id="filterHargaMin" name="harga_min" class="cf-input" min="0" step="500000"
                            placeholder="5000000" value="{{ request('harga_min') }}">
                    </div>
                    <div class="cf-field">
                        <label for="filterTahunMin">Tahun Min</label>
                        <input type="number" id="filterTahunMin" name="tahun_min" class="cf-input" min="1980" max="{{ date('Y') + 1 }}"
                            placeholder="2018" value="{{ request('tahun_min') }}">
                    </div>
                    <div class="cf-field">
                        <label for="filterKmMax">KM Maksimal</label>
                        <input type="number" id="filterKmMax" name="km_max" class="cf-input" min="0" step="1000"
                            placeholder="30000" value="{{ request('km_max') }}">
                    </div>
                    <div class="cf-field">
                        <label for="filterCcMin">CC Minimal</label>
                        <input type="number" id="filterCcMin" name="cc_min" class="cf-input" min="50" step="10"
                            placeholder="110" value="{{ request('cc_min') }}">
                    </div>
                    <div class="cf-field">
                        <label for="filterPajak">Status Pajak</label>
                        <select id="filterPajak" name="status_pajak" class="cf-input">
                            <option value="">Semua</option>
                            <option value="Hidup" {{ request('status_pajak') == 'Hidup' ? 'selected' : '' }}>Pajak Hidup</option>
                            <option value="Mati" {{ request('status_pajak') == 'Mati' ? 'selected' : '' }}>Pajak Mati</option>
                        </select>
                    </div>
                    <div class="cf-field">
                        <label for="filterJarak">Jarak Maks (KM)</label>
                        <div style="display:flex;gap:6px;">
                            <input type="number" id="filterJarak" name="jarak" class="cf-input" min="1" max="500"
                                placeholder="25" value="{{ request('jarak') }}">
                            <button type="button" id="btnUseMyLocation" class="cf-loc-btn" title="Ambil lokasi saya">
                                <i class="fa fa-crosshairs" aria-hidden="true"></i>
                            </button>
                        </div>
                        <input type="hidden" id="filterLat" name="lat" value="{{ request('lat') }}">
                        <input type="hidden" id="filterLng" name="lng" value="{{ request('lng') }}">
                    </div>
                </div>
            </details>
        </form>

        @auth
            <form action="{{ route('pencarian.simpan.store') }}" method="POST" style="margin-top:14px;padding-top:14px;border-top:1.5px solid #f1f5f9;display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                @csrf
                @foreach (['q','showroom','merk','harga_min','harga_max','tahun_min','km_max','cc_min','kota','status_pajak','sort'] as $paramKey)
                    @if (request()->filled($paramKey))
                        <input type="hidden" name="{{ $paramKey }}" value="{{ request($paramKey) }}">
                    @endif
                @endforeach
                <input type="text" name="nama" class="cf-input" style="max-width:260px;height:38px;" placeholder="Simpan filter ini (mis. Vario Jakarta)" required>
                <button type="submit" class="btn-reset-katalog" style="height:38px;padding:0 14px;font-size:12.5px;">
                    <i class="fa fa-bookmark-o"></i> Simpan Pencarian
                </button>
                <a href="{{ route('pencarian.simpan.index') }}" style="font-size:13px;font-weight:800;color:#dc2626;text-decoration:none;">
                    Lihat Tersimpan &rarr;
                </a>
            </form>
        @endauth
    </div>

    {{-- RINGKASAN JUMLAH HASIL --}}
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:18px;">
        <div style="font-size:14px;font-weight:800;color:#111111;">
            Menampilkan <span style="color:#dc2626;">{{ $produk->total() }}</span> motor tersedia
        </div>
    </div>

    {{-- GRID PRODUK FLAGSHIP (SAMA DENGAN BERANDA) --}}
    @if ($produk->count() > 0)
        <div class="mp-product-grid">
            @foreach ($produk as $row)
                <a href="{{ route('produk.detail', $row->id_produk) }}" class="mp-card">
                    <div class="mp-card-media">
                        <div class="mp-card-badges">
                            <span class="mp-badge mp-badge--black">{{ $row->merk ?? '-' }}</span>
                            @if ($row->warna)
                                <span class="mp-badge mp-badge--white">
                                    <span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:{{ $row->warna_hex ?? '#111' }};border:1px solid #111;margin-right:4px;"></span>{{ $row->warna }}
                                </span>
                            @endif
                        </div>
                        <img src="{{ $row->foto ? asset('storage/img-produk/' . $row->foto) : asset('image/no-image.png') }}"
                             onerror="this.onerror=null;this.src='{{ asset('image/no-image.png') }}';"
                             alt="{{ $row->nama_motor }}">
                    </div>
                    <div class="mp-card-body">
                        <h3 class="mp-card-title">{{ $row->nama_motor }}</h3>
                        <div class="mp-card-price">Rp {{ number_format($row->harga, 0, ',', '.') }}</div>
                        <div class="mp-card-specs">
                            <span class="mp-spec-pill">{{ $row->tahun }}</span>
                            <span class="mp-spec-pill">{{ $row->transmisi ?? 'Otomatis' }}</span>
                            <span class="mp-spec-pill">{{ $row->kapasitas_mesin }} CC</span>
                            <span class="mp-spec-pill">{{ number_format($row->km, 0, ',', '.') }} KM</span>
                        </div>
                        <div class="mp-card-seller">
                            <span>
                                @if (optional($row->user)->is_verified)
                                    <i class="fa fa-check-circle" style="color:#16a34a;"></i>
                                @endif
                                {{ $row->nama_penjual ?: optional($row->user)->nama }}
                            </span>
                            <span><i class="fa fa-map-marker" style="color:#dc2626;"></i> {{ $row->kota_penjual ?: 'Indonesia' }}</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div style="margin-top:30px;display:flex;justify-content:center;">
            {{ $produk->links() }}
        </div>
    @else
        <div class="catalog-filter" style="text-align:center;padding:42px 20px;">
            <i class="fa fa-motorcycle" style="font-size:36px;color:#dc2626;margin-bottom:10px;"></i>
            <h3 style="margin:0 0 6px;font-weight:900;">Motor Tidak Ditemukan</h3>
            <p style="margin:0 0 16px;color:#4b5563;font-size:14px;">Coba ubah kata kunci atau reset filter pencarian Anda.</p>
            <a href="{{ route('produk.all') }}" class="btn-cari-katalog">Reset Semua Filter</a>
        </div>
    @endif

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnLoc = document.getElementById('btnUseMyLocation');
    if (btnLoc && navigator.geolocation) {
        btnLoc.addEventListener('click', function () {
            navigator.geolocation.getCurrentPosition(function (pos) {
                document.getElementById('filterLat').value = pos.coords.latitude.toFixed(6);
                document.getElementById('filterLng').value = pos.coords.longitude.toFixed(6);
                btnLoc.style.background = '#16a34a';
                btnLoc.style.color = '#ffffff';
            });
        });
    }
});
</script>
@endsection
