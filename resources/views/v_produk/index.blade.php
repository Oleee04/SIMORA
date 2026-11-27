@extends('v_layouts.app')

@section('content')

<div class="produk-page">

    <div class="produk-header">
        <div class="produk-top">
            <h2 class="produk-title">
                Daftar Motor <span>Bekas</span>
            </h2>
            <p class="produk-subtitle">
                Cari dan filter motor bekas berdasarkan merk, harga, tahun, kilometer, kapasitas mesin, lokasi, dan status pajak.
            </p>
        </div>

        {{-- State Error Validasi --}}
        @if ($errors->any())
            <div class="simora-state-box simora-state-error" role="alert">
                <i class="fa fa-exclamation-circle" aria-hidden="true"></i>
                <div>
                    <strong>Filter pencarian tidak valid</strong>
                    <ul style="margin: 4px 0 0; padding-left: 18px;">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="catalog-filter catalog-filter-v2">
            <form action="{{ route('produk.all') }}" method="GET" class="catalog-filter-grid" id="catalogFilterForm">

                <div class="cf-field cf-search">
                    <label for="filterQ">Cari Motor</label>
                    <input type="text" id="filterQ" name="q" class="cf-input"
                        placeholder="Contoh: Vario, NMAX, Beat, Jakarta..."
                        value="{{ request('q') }}">
                </div>

                <div class="cf-field">
                    <label for="filterMerk">Merk</label>
                    <select id="filterMerk" name="merk" class="cf-input">
                        <option value="">Semua Merk</option>
                        @foreach (($merks ?? collect()) as $m)
                            <option value="{{ $m->nama }}" {{ request('merk') == $m->nama ? 'selected' : '' }}>
                                {{ $m->nama }}
                            </option>
                        @endforeach
                        <option value="lainnya" {{ request('merk') == 'lainnya' ? 'selected' : '' }}>Merk Lainnya</option>
                    </select>
                </div>

                <div class="cf-field">
                    <label for="filterSort">Urutkan</label>
                    <select id="filterSort" name="sort" class="cf-input">
                        <option value="terbaru" {{ ($sortAktif ?? 'terbaru') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                        <option value="termurah" {{ ($sortAktif ?? '') == 'termurah' ? 'selected' : '' }}>Termurah</option>
                        <option value="termahal" {{ ($sortAktif ?? '') == 'termahal' ? 'selected' : '' }}>Termahal</option>
                        <option value="terdekat" {{ ($sortAktif ?? '') == 'terdekat' ? 'selected' : '' }}>Terdekat</option>
                    </select>
                </div>

                <div class="cf-field">
                    <label for="filterHargaMin">Harga Min (Rp)</label>
                    <input type="number" id="filterHargaMin" name="harga_min" class="cf-input" min="0" step="500000"
                        placeholder="5000000" value="{{ request('harga_min') }}">
                </div>

                <div class="cf-field">
                    <label for="filterHargaMax">Harga Maks (Rp)</label>
                    <input type="number" id="filterHargaMax" name="harga_max" class="cf-input" min="0" step="500000"
                        placeholder="30000000" value="{{ request('harga_max') }}">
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
                    <label for="filterKota">Kota / Lokasi</label>
                    <input type="text" id="filterKota" name="kota" class="cf-input" list="kotaSuggestions"
                        placeholder="Semua Kota" value="{{ request('kota') }}">
                    <datalist id="kotaSuggestions">
                        @foreach (($kotaList ?? collect()) as $kotaItem)
                            <option value="{{ $kotaItem }}"></option>
                        @endforeach
                    </datalist>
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
                        <button type="button" id="btnUseMyLocation" class="cf-loc-btn" title="Ambil koordinat lokasi saya">
                            <i class="fa fa-crosshairs" aria-hidden="true"></i>
                        </button>
                    </div>
                    <input type="hidden" id="filterLat" name="lat" value="{{ request('lat') }}">
                    <input type="hidden" id="filterLng" name="lng" value="{{ request('lng') }}">
                </div>

                <div class="cf-actions">
                    <button type="submit" class="btn-cari-katalog" id="btnSubmitFilter">
                        <i class="fa fa-search" aria-hidden="true"></i> Cari Motor
                    </button>
                    <a href="{{ route('produk.all') }}" class="btn-reset-katalog">
                        <i class="fa fa-refresh" aria-hidden="true"></i> Reset
                    </a>
                </div>

            </form>

            {{-- State Loading saat submit filter --}}
            <div class="simora-state-box simora-state-loading" id="catalogLoadingState" style="display:none;" aria-live="polite">
                <i class="fa fa-spinner fa-spin" aria-hidden="true"></i>
                <span>Memuat daftar motor sesuai filter Anda...</span>
            </div>

            {{-- Simpan Pencarian Saat Ini --}}
            @auth
                <form action="{{ route('pencarian.simpan.store') }}" method="POST" style="margin-top:12px;padding-top:12px;border-top:1px dashed #e5e7eb;display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                    @csrf
                    @foreach (['q','merk','harga_min','harga_max','tahun_min','km_max','cc_min','kota','status_pajak','sort'] as $paramKey)
                        @if (request()->filled($paramKey))
                            <input type="hidden" name="{{ $paramKey }}" value="{{ request($paramKey) }}">
                        @endif
                    @endforeach
                    <input type="text" name="nama" class="cf-input" style="max-width:260px;height:38px;" placeholder="Nama pencarian (mis. Vario Jakarta)" required>
                    <button type="submit" class="btn-reset-katalog" style="min-height:38px;padding:6px 14px;font-size:13px;">
                        <i class="fa fa-bookmark-o"></i> Simpan Pencarian Ini
                    </button>
                    <a href="{{ route('pencarian.simpan.index') }}" style="font-size:13px;font-weight:700;color:#dc2626;">Lihat Tersimpan</a>
                </form>
            @endauth
        </div>

        <p class="produk-result-text">
            Menampilkan <strong>{{ $produk->total() }}</strong> motor tersedia
            @if (request()->filled('q'))
                untuk kata kunci "<strong>{{ request('q') }}</strong>"
            @endif
        </p>
    </div>

    @if ($produk->count() > 0)
        <div class="produk-grid">
            @foreach ($produk as $row)
                @php
                    $fotoPath = $row->foto ? public_path('storage/img-produk/thumb_md_' . $row->foto) : null;
                    $fotoOrigPath = $row->foto ? public_path('storage/img-produk/' . $row->foto) : null;
                    if ($fotoPath && file_exists($fotoPath)) {
                        $imgSrc = asset('storage/img-produk/thumb_md_' . $row->foto);
                    } elseif ($fotoOrigPath && file_exists($fotoOrigPath)) {
                        $imgSrc = asset('storage/img-produk/' . $row->foto);
                    } else {
                        $imgSrc = asset('image/no-image.png');
                    }
                    $lokasiTampil = $row->kota_penjual ?: 'Lokasi belum diisi';
                @endphp

                <article class="motor-card" data-nama="{{ $row->nama_motor }}" data-merk="{{ $row->merk }}" data-harga="{{ (int) $row->harga }}" data-tahun="{{ $row->tahun }}">
                    <div class="motor-image">
                        <div class="motor-badge-area">
                            <span class="motor-badge badge-merk">{{ $row->merk ?? '-' }}</span>
                            @if ($row->isUnggulanAktif())
                                <span class="motor-badge" style="background:#dc2626;color:#ffffff;">
                                    <i class="fa fa-star" aria-hidden="true"></i> Unggulan
                                </span>
                            @endif
                            @if ($row->status_pajak)
                                <span class="motor-badge {{ $row->status_pajak === 'Hidup' ? 'badge-ready' : 'badge-sold' }}">
                                    Pajak {{ $row->status_pajak }}
                                </span>
                            @endif
                        </div>

                        <img src="{{ $imgSrc }}" alt="{{ $row->nama_motor }}" loading="lazy" decoding="async"
                            onerror="this.onerror=null;this.src='{{ asset('image/no-image.png') }}';">
                    </div>

                    <div class="motor-body">
                        <h3 class="motor-price">
                            Rp {{ number_format($row->harga, 0, ',', '.') }}
                        </h3>

                        <h2 class="motor-name">
                            <a href="{{ route('produk.detail', $row->id_produk) }}">
                                {{ $row->nama_motor }}
                            </a>
                        </h2>

                        <div class="motor-spec-line">
                            <span><i class="fa fa-calendar" aria-hidden="true"></i> {{ $row->tahun ?? '-' }}</span>
                            <span><i class="fa fa-dashboard" aria-hidden="true"></i> {{ $row->km ? number_format($row->km, 0, ',', '.') . ' KM' : '-' }}</span>
                            <span><i class="fa fa-cogs" aria-hidden="true"></i> {{ $row->kapasitas_mesin ?? '-' }} CC</span>
                        </div>

                        <div class="motor-dealer-line">
                            <span><i class="fa fa-map-marker" aria-hidden="true"></i> {{ $lokasiTampil }}</span>
                            @if (isset($row->jarak_km) && $row->jarak_km !== null)
                                <strong>{{ number_format((float) $row->jarak_km, 1) }} km</strong>
                            @endif
                        </div>

                        <div class="motor-actions">
                            <a href="{{ route('produk.detail', $row->id_produk) }}" class="btn-detail-motor">
                                Lihat Detail <i class="fa fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="produk-pagination">
            {{ $produk->links('vendor.pagination.custom') }}
        </div>
    @else
        {{-- State Kosong --}}
        <div class="empty-produk simora-state-empty">
            <i class="fa fa-motorcycle" aria-hidden="true"></i>
            <h3>Motor Tidak Ditemukan</h3>
            <p>Belum ada motor yang sesuai dengan pencarian atau filter Anda. Coba ubah kata kunci atau reset filter.</p>
            <a href="{{ route('produk.all') }}" class="btn-cari-katalog" style="margin-top: 12px; text-decoration: none;">
                Tampilkan Semua Motor
            </a>
        </div>
    @endif

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('catalogFilterForm');
    const loadingBox = document.getElementById('catalogLoadingState');
    const locBtn = document.getElementById('btnUseMyLocation');
    const latInput = document.getElementById('filterLat');
    const lngInput = document.getElementById('filterLng');

    if (form && loadingBox) {
        form.addEventListener('submit', function () {
            loadingBox.style.display = 'flex';
        });
    }

    if (locBtn && navigator.geolocation) {
        locBtn.addEventListener('click', function () {
            locBtn.disabled = true;
            navigator.geolocation.getCurrentPosition(
                function (pos) {
                    if (latInput) latInput.value = pos.coords.latitude.toFixed(6);
                    if (lngInput) lngInput.value = pos.coords.longitude.toFixed(6);
                    locBtn.disabled = false;
                    locBtn.title = 'Lokasi aktif';
                    locBtn.classList.add('is-active');
                },
                function () {
                    locBtn.disabled = false;
                    alert('Gagal mengambil lokasi perangkat. Pastikan izin lokasi diaktifkan.');
                }
            );
        });
    }
});
</script>

@endsection
