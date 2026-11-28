@extends('v_layouts.app')

@section('content')
<div class="produk-page">

    {{-- HEADER SPK TOPSIS --}}
    <section class="mp-hero" style="padding:28px 32px;margin-bottom:24px;">
        <div style="position:relative;z-index:2;">
            <span class="mp-hero-pill"><i class="fa fa-calculator"></i> SPK METODE TOPSIS REAL-TIME</span>
            <h1 class="mp-hero-title" style="font-size:clamp(24px,3.2vw,36px);margin-bottom:8px;">
                Rekomendasi Motor Berdasarkan <span>Kebutuhan Anda</span>
            </h1>
            <p class="mp-hero-sub" style="margin-bottom:18px;">
                Pilih kebutuhan berkendara Anda di bawah ini. Sistem otomatis menyesuaikan bobot &amp; sifat kriteria (Benefit/Cost) lalu menghitung peringkat terbaik dari seluruh unit yang sedang <strong>Tayang</strong> menggunakan metode <strong>TOPSIS</strong>.
            </p>

            {{-- FILTER TAMBAHAN MERK & BUDGET --}}
            <form method="GET" action="{{ route('spk.rekomendasi') }}" class="mp-search-bar" style="grid-template-columns:1fr 1fr auto;max-width:760px;">
                <input type="hidden" name="kebutuhan" value="{{ $kebutuhanAktif }}">
                <select name="merk" class="mp-search-input">
                    <option value="">Semua Merk</option>
                    @foreach ($merks as $m)
                        <option value="{{ $m->nama }}" {{ $merkFilter === $m->nama ? 'selected' : '' }}>{{ $m->nama }}</option>
                    @endforeach
                </select>
                <input type="number" name="harga_max" value="{{ $hargaMax }}" class="mp-search-input" placeholder="Budget maks (Rp, opsional)" step="500000">
                <button type="submit" class="mp-search-btn"><i class="fa fa-refresh"></i> Hitung Ulang</button>
            </form>
        </div>
    </section>

    {{-- PILIHAN 5 KEBUTUHAN + STANDAR --}}
    <div style="margin-bottom:24px;">
        <div style="font-size:13px;font-weight:900;color:#111;text-transform:uppercase;letter-spacing:.6px;margin-bottom:12px;">
            1. Pilih Profil Kebutuhan Anda
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(175px,1fr));gap:12px;">
            @foreach ($presets as $kode => $pr)
                @php $isAktif = $kebutuhanAktif === $kode; @endphp
                <a href="{{ route('spk.rekomendasi', array_filter(['kebutuhan' => $kode, 'merk' => $merkFilter, 'harga_max' => $hargaMax])) }}"
                   style="text-decoration:none;padding:14px 15px;border-radius:18px;border:2px solid {{ $isAktif ? '#dc2626' : '#111111' }};background:{{ $isAktif ? '#111111' : '#ffffff' }};color:{{ $isAktif ? '#ffffff' : '#111111' }};box-shadow:{{ $isAktif ? '5px 5px 0 #dc2626' : '4px 4px 0 #111111' }};display:flex;flex-direction:column;gap:6px;transition:transform .15s ease;">
                    <div style="display:flex;align-items:center;gap:9px;">
                        <span style="width:34px;height:34px;border-radius:10px;background:{{ $isAktif ? '#dc2626' : '#fee2e2' }};color:{{ $isAktif ? '#ffffff' : '#dc2626' }};display:inline-flex;align-items:center;justify-content:center;font-size:15px;">
                            <i class="fa {{ $pr['ikon'] }}"></i>
                        </span>
                        <strong style="font-size:14px;font-weight:900;line-height:1.2;">{{ $pr['label'] }}</strong>
                    </div>
                    <div style="font-size:11.5px;line-height:1.45;color:{{ $isAktif ? '#d4d4d8' : '#4b5563' }};">
                        {{ $pr['deskripsi'] }}
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    {{-- RINGKASAN BOBOT KRITERIA AKTIF --}}
    <div class="catalog-filter" style="padding:16px 20px;margin-bottom:24px;">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;margin-bottom:12px;">
            <div>
                <span class="mp-badge mp-badge--red">PROFIL AKTIF: {{ strtoupper($presetAktif['label']) }}</span>
                <span style="font-size:13px;font-weight:700;color:#4b5563;margin-left:8px;">{{ $presetAktif['deskripsi'] }}</span>
            </div>
            <span style="font-size:12px;font-weight:800;color:#111;">Total Bobot = 100%</span>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:10px;">
            @foreach ($hasil['kriteria'] as $kode => $kr)
                <div style="background:#f4f6fa;border:1.5px solid #e2e8f0;border-radius:12px;padding:11px 14px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <strong style="font-size:13.5px;color:#111;">{{ $kode }} — {{ $kr['nama'] }}</strong>
                        <span style="background:#dc2626;color:#fff;font-size:11.5px;font-weight:900;padding:2px 9px;border-radius:999px;">{{ $kr['persentase'] }}</span>
                    </div>
                    <div style="font-size:11.5px;color:#4b5563;margin-top:4px;">
                        Sifat: <strong style="color:{{ $kr['atribut'] === 'benefit' ? '#15803d' : '#b91c1c' }};">{{ strtoupper($kr['atribut']) }}</strong>
                        @if (!empty($kr['deskripsi']))
                            <div style="margin-top:2px;">{{ $kr['deskripsi'] }}</div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- HASIL RANKING TOPSIS --}}
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:16px;">
        <h2 class="mp-section-title" style="font-size:22px;">
            Hasil Ranking TOPSIS — <span>{{ $presetAktif['label'] }}</span>
        </h2>
        <span style="font-size:13.5px;font-weight:800;color:#4b5563;">
            Dianalisis dari {{ count($hasil['ranking']) }} unit tayang
        </span>
    </div>

    @if (count($hasil['ranking']) > 0)
        <div class="mp-product-grid">
            @foreach ($hasil['ranking'] as $idx => $item)
                @php $unit = $produkMap[$item['id_produk']] ?? null; @endphp
                @if ($unit)
                    <a href="{{ route('produk.detail', $unit->id_produk) }}" class="mp-card" style="{{ $idx === 0 ? 'border-color:#dc2626;' : '' }}">
                        <div class="mp-card-media">
                            <div class="mp-card-badges">
                                <span class="mp-badge {{ $idx < 3 ? 'mp-badge--red' : 'mp-badge--black' }}">
                                    #{{ $item['ranking'] }} {{ $idx === 0 ? 'TERBAIK' : '' }}
                                </span>
                                <span class="mp-badge mp-badge--black">Skor V: {{ number_format($item['nilai_preferensi'], 4) }}</span>
                            </div>
                            <img src="{{ $unit->foto ? asset('storage/img-produk/' . $unit->foto) : asset('image/no-image.png') }}"
                                 onerror="this.onerror=null;this.src='{{ asset('image/no-image.png') }}';"
                                 alt="{{ $unit->nama_motor }}">
                        </div>
                        <div class="mp-card-body">
                            <div style="font-size:11.5px;font-weight:800;color:#dc2626;text-transform:uppercase;margin-bottom:3px;">
                                {{ $unit->merk }} • {{ $unit->warna ?? 'Standar' }}
                            </div>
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
                                <span>D+ {{ number_format($item['D_plus'] ?? 0, 3) }} | D- {{ number_format($item['D_minus'] ?? 0, 3) }}</span>
                            </div>
                        </div>
                    </a>
                @endif
            @endforeach
        </div>

        {{-- TRANSPARANSI PERHITUNGAN TOPSIS (TOP 10) --}}
        <details class="catalog-filter" style="margin-top:28px;padding:18px 20px;">
            <summary style="font-size:15px;font-weight:900;color:#111;cursor:pointer;">
                <i class="fa fa-table" style="color:#dc2626;"></i> Lihat Rincian Perhitungan TOPSIS (Solusi Ideal A+/A-, Jarak D+/D-, dan Nilai Preferensi V — Top 10)
            </summary>
            <div style="margin-top:14px;overflow-x:auto;">
                <div style="display:flex;gap:14px;flex-wrap:wrap;margin-bottom:12px;font-size:12.5px;">
                    @foreach ($hasil['kriteria'] as $k => $kr)
                        <span class="mp-spec-pill">
                            <strong>{{ $k }}</strong>: A+ = {{ number_format($hasil['idealPositif'][$k] ?? 0, 4) }}, A- = {{ number_format($hasil['idealNegatif'][$k] ?? 0, 4) }}
                        </span>
                    @endforeach
                </div>
                <table class="table table-bordered table-sm" style="font-size:13px;background:#fff;margin:0;">
                    <thead style="background:#111;color:#fff;">
                        <tr>
                            <th>Rank</th>
                            <th>Kode</th>
                            <th>Nama Motor</th>
                            <th class="text-right">Jarak D+</th>
                            <th class="text-right">Jarak D-</th>
                            <th class="text-right">Nilai Preferensi (V)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (array_slice($hasil['ranking'], 0, 10) as $rk)
                            <tr>
                                <td style="font-weight:900;">#{{ $rk['ranking'] }}</td>
                                <td>{{ $rk['kode_alternatif'] }}</td>
                                <td style="font-weight:700;">{{ $rk['nama_motor'] }}</td>
                                <td class="text-right">{{ number_format($rk['D_plus'] ?? 0, 4) }}</td>
                                <td class="text-right">{{ number_format($rk['D_minus'] ?? 0, 4) }}</td>
                                <td class="text-right" style="font-weight:900;color:#dc2626;">{{ number_format($rk['nilai_preferensi'], 4) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </details>
    @else
        <div class="catalog-filter" style="text-align:center;padding:36px;">
            <strong>Tidak ada unit motor tayang yang cocok dengan filter Anda.</strong>
        </div>
    @endif
</div>
@endsection
