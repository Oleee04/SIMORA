@extends('v_layouts.app')

@section('content')
<div class="produk-page">

    {{-- KARTU 5 KEBUTUHAN (GAYA POSTER HORIZONTAL, MINIM TEKS) --}}
    @include('v_marketplace.partials.kebutuhan-cards', ['needCards' => $needCards, 'kebutuhanAktif' => $kebutuhanAktif])

    {{-- FILTER RINGKAS + BOBOT AKTIF --}}
    <div class="catalog-filter" style="padding:16px 20px;margin-bottom:24px;">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:14px;">
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <span class="mp-badge mp-badge--red">{{ strtoupper($presetAktif['label']) }}</span>
                @foreach ($hasil['kriteria'] as $kode => $kr)
                    <span class="mp-spec-pill">
                        <strong>{{ $kode }} {{ $kr['nama'] }}</strong> {{ $kr['persentase'] }}
                        <span style="color:{{ $kr['atribut'] === 'benefit' ? '#15803d' : '#dc2626' }};">({{ strtoupper($kr['atribut']) }})</span>
                    </span>
                @endforeach
            </div>

            <form method="GET" action="{{ route('spk.rekomendasi') }}" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;margin:0;">
                <input type="hidden" name="kebutuhan" value="{{ $kebutuhanAktif }}">
                <select name="merk" class="cf-input" style="width:140px;height:38px;">
                    <option value="">Semua Merk</option>
                    @foreach ($merks as $m)
                        <option value="{{ $m->nama }}" {{ $merkFilter === $m->nama ? 'selected' : '' }}>{{ $m->nama }}</option>
                    @endforeach
                </select>
                <input type="number" name="harga_max" value="{{ $hargaMax }}" class="cf-input" style="width:160px;height:38px;" placeholder="Budget maks (Rp)" step="500000">
                <button type="submit" class="btn-cari-katalog" style="height:38px;padding:0 14px;font-size:12.5px;">Hitung</button>
            </form>
        </div>
    </div>

    {{-- HASIL RANKING MOTOR TERBAIK --}}
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:16px;">
        <h2 class="mp-section-title" style="font-size:22px;">
            Ranking Motor — <span>{{ $presetAktif['label'] }}</span>
        </h2>
        <span style="font-size:13px;font-weight:800;color:#4b5563;">{{ count($hasil['ranking']) }} unit dihitung</span>
    </div>

    @if (count($hasil['ranking']) > 0)
        <div class="mp-product-grid" style="margin-bottom:30px;">
            @foreach (array_slice($hasil['ranking'], 0, 12) as $idx => $item)
                @php $unit = $produkMap[$item['id_produk']] ?? null; @endphp
                @if ($unit)
                    <a href="{{ route('produk.detail', $unit->id_produk) }}" class="mp-card" style="{{ $idx === 0 ? 'border-color:#dc2626;' : '' }}">
                        <div class="mp-card-media">
                            <div class="mp-card-badges">
                                <span class="mp-badge {{ $idx < 3 ? 'mp-badge--red' : 'mp-badge--black' }}">#{{ $item['ranking'] }}</span>
                                <span class="mp-badge mp-badge--black">V = {{ number_format($item['nilai_preferensi'], 4) }}</span>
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
                                <span>D+ {{ number_format($item['D_plus'] ?? 0, 3) }}</span>
                            </div>
                        </div>
                    </a>
                @endif
            @endforeach
        </div>

        {{-- PANEL PERHITUNGAN TOPSIS LANGSUNG DI HALAMAN CUSTOMER --}}
        <section class="catalog-filter" style="padding:22px;">
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:14px;">
                <div>
                    <span class="mp-section-tag">TRANSPARANSI SPK</span>
                    <h3 style="margin:0;font-size:20px;font-weight:900;color:#111;">Perhitungan TOPSIS — {{ $presetAktif['label'] }}</h3>
                </div>
                <span style="font-size:12px;font-weight:700;color:#4b5563;">Menampilkan Top 10 Alternatif</span>
            </div>

            <div class="spk-calc-tabs" role="tablist">
                <button type="button" class="spk-calc-tab active" data-calc-tab="step1">1. Matriks Keputusan (X)</button>
                <button type="button" class="spk-calc-tab" data-calc-tab="step2">2. Normalisasi (R)</button>
                <button type="button" class="spk-calc-tab" data-calc-tab="step3">3. Terbobot (Y) &amp; A+/A-</button>
                <button type="button" class="spk-calc-tab" data-calc-tab="step4">4. Jarak D+/D- &amp; Skor V</button>
            </div>

            @php
                $top10Ids = array_column(array_slice($hasil['ranking'], 0, 10), 'id_produk');
                $xById = collect($hasil['matriksKeputusan'])->keyBy('id_produk');
                $rById = collect($hasil['normalisasiR'])->keyBy('id_produk');
                $yById = collect($hasil['normalisasiY'])->keyBy('id_produk');
            @endphp

            {{-- STEP 1: MATRIKS KEPUTUSAN (X) & PEMBAGI --}}
            <div class="spk-calc-panel active" id="calc-step1" style="overflow-x:auto;">
                <table class="table table-bordered table-sm" style="font-size:13px;background:#fff;margin:0;">
                    <thead style="background:#111;color:#fff;">
                        <tr>
                            <th>Kode</th>
                            <th>Motor</th>
                            @foreach ($hasil['kriteria'] as $k => $kr)
                                <th class="text-right">{{ $k }} ({{ $kr['nama'] }})</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($top10Ids as $pid)
                            @php $rowX = $xById[$pid] ?? null; @endphp
                            @if ($rowX)
                                <tr>
                                    <td style="font-weight:800;">{{ $rowX['kode_alternatif'] }}</td>
                                    <td style="font-weight:700;">{{ $rowX['nama_motor'] }}</td>
                                    @foreach ($hasil['kriteria'] as $k => $kr)
                                        <td class="text-right">{{ $rowX[$k] }}</td>
                                    @endforeach
                                </tr>
                            @endif
                        @endforeach
                        <tr style="background:#fef2f2;font-weight:800;">
                            <td colspan="2">Pembagi √Σ(x²)</td>
                            @foreach ($hasil['kriteria'] as $k => $kr)
                                <td class="text-right" style="color:#dc2626;">{{ number_format($hasil['pembagi'][$k] ?? 0, 4) }}</td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- STEP 2: NORMALISASI (R) --}}
            <div class="spk-calc-panel" id="calc-step2" style="overflow-x:auto;">
                <table class="table table-bordered table-sm" style="font-size:13px;background:#fff;margin:0;">
                    <thead style="background:#111;color:#fff;">
                        <tr>
                            <th>Kode</th>
                            <th>Motor</th>
                            @foreach ($hasil['kriteria'] as $k => $kr)
                                <th class="text-right">R {{ $k }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($top10Ids as $pid)
                            @php $rowR = $rById[$pid] ?? null; @endphp
                            @if ($rowR)
                                <tr>
                                    <td style="font-weight:800;">{{ $rowR['kode_alternatif'] }}</td>
                                    <td style="font-weight:700;">{{ $rowR['nama_motor'] }}</td>
                                    @foreach ($hasil['kriteria'] as $k => $kr)
                                        <td class="text-right">{{ number_format($rowR[$k] ?? 0, 4) }}</td>
                                    @endforeach
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- STEP 3: TERBOBOT (Y) & SOLUSI IDEAL (A+, A-) --}}
            <div class="spk-calc-panel" id="calc-step3" style="overflow-x:auto;">
                <table class="table table-bordered table-sm" style="font-size:13px;background:#fff;margin:0;">
                    <thead style="background:#111;color:#fff;">
                        <tr>
                            <th>Kode</th>
                            <th>Motor</th>
                            @foreach ($hasil['kriteria'] as $k => $kr)
                                <th class="text-right">Y {{ $k }} ({{ $kr['persentase'] }})</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($top10Ids as $pid)
                            @php $rowY = $yById[$pid] ?? null; @endphp
                            @if ($rowY)
                                <tr>
                                    <td style="font-weight:800;">{{ $rowY['kode_alternatif'] }}</td>
                                    <td style="font-weight:700;">{{ $rowY['nama_motor'] }}</td>
                                    @foreach ($hasil['kriteria'] as $k => $kr)
                                        <td class="text-right">{{ number_format($rowY[$k] ?? 0, 4) }}</td>
                                    @endforeach
                                </tr>
                            @endif
                        @endforeach
                        <tr style="background:#dcfce7;font-weight:800;">
                            <td colspan="2">Solusi Ideal Positif (A+)</td>
                            @foreach ($hasil['kriteria'] as $k => $kr)
                                <td class="text-right" style="color:#166534;">{{ number_format($hasil['idealPositif'][$k] ?? 0, 4) }}</td>
                            @endforeach
                        </tr>
                        <tr style="background:#fee2e2;font-weight:800;">
                            <td colspan="2">Solusi Ideal Negatif (A-)</td>
                            @foreach ($hasil['kriteria'] as $k => $kr)
                                <td class="text-right" style="color:#991b1b;">{{ number_format($hasil['idealNegatif'][$k] ?? 0, 4) }}</td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- STEP 4: JARAK D+, D-, & NILAI PREFERENSI V --}}
            <div class="spk-calc-panel" id="calc-step4" style="overflow-x:auto;">
                <table class="table table-bordered table-sm" style="font-size:13px;background:#fff;margin:0;">
                    <thead style="background:#111;color:#fff;">
                        <tr>
                            <th>Rank</th>
                            <th>Kode</th>
                            <th>Motor</th>
                            <th class="text-right">D+</th>
                            <th class="text-right">D-</th>
                            <th class="text-right">Nilai Preferensi V = D- / (D+ + D-)</th>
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
        </section>
    @else
        <div class="catalog-filter" style="text-align:center;padding:36px;">
            <strong>Tidak ada unit motor tayang yang cocok dengan filter Anda.</strong>
        </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.spk-calc-tab').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const target = this.getAttribute('data-calc-tab');
            document.querySelectorAll('.spk-calc-tab').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.spk-calc-panel').forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            const panel = document.getElementById('calc-' + target);
            if (panel) panel.classList.add('active');
        });
    });
});
</script>
@endsection
