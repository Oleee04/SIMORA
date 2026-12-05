@extends('layouts.app')

@section('content')
<style>
    .bk-motor-title { font-size: 15px; font-weight: 700; color: #ffffff; }
    .bk-empty-title { margin: 0 0 8px; font-size: 20px; font-weight: 800; color: #ffffff; }
    .bk-empty-desc { margin: 0 auto 18px; max-width: 460px; color: #9ca3af; font-size: 14px; }
    .bk-analysis { margin-bottom: 18px; padding: 22px; border: 1px solid rgba(148, 163, 184, .22); border-radius: 18px; background: linear-gradient(135deg, rgba(225, 29, 46, .14), rgba(17, 24, 39, .9)); color: #f8fafc; }
    .bk-analysis-head { display: flex; align-items: flex-start; gap: 14px; margin-bottom: 16px; }
    .bk-analysis-icon { width: 42px; height: 42px; flex: 0 0 42px; display: inline-flex; align-items: center; justify-content: center; border-radius: 13px; background: rgba(225, 29, 46, .18); color: #ff6b78; font-size: 18px; }
    .bk-analysis-kicker { margin: 0 0 4px; color: #fda4af; font-size: 11px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
    .bk-analysis-title { margin: 0; color: #fff; font-size: 18px; font-weight: 800; line-height: 1.4; }
    .bk-analysis-description { margin: 5px 0 0; color: #cbd5e1; font-size: 13px; line-height: 1.55; }
    .bk-ranking-list { display: grid; gap: 8px; }
    .bk-ranking-item { display: grid; grid-template-columns: 38px minmax(0, 1fr) auto; align-items: center; gap: 12px; padding: 12px 14px; border: 1px solid rgba(148, 163, 184, .18); border-radius: 13px; background: rgba(15, 23, 42, .65); }
    .bk-ranking-item.is-best { border-color: rgba(248, 113, 113, .55); background: rgba(225, 29, 46, .11); }
    .bk-rank-number { width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; border-radius: 10px; background: rgba(148, 163, 184, .14); color: #e2e8f0; font-size: 13px; font-weight: 800; }
    .bk-ranking-item.is-best .bk-rank-number { background: #e11d2e; color: #fff; }
    .bk-rank-name { display: block; color: #f8fafc; font-size: 14px; font-weight: 750; line-height: 1.4; }
    .bk-rank-caption { display: block; margin-top: 3px; color: #aab4c3; font-size: 11px; }
    .bk-rank-score { color: #f8fafc; font-size: 14px; font-weight: 800; text-align: right; white-space: nowrap; }
    .bk-rank-score small { display: block; margin-top: 2px; color: #aab4c3; font-size: 10px; font-weight: 600; }
    .bk-criteria-note { margin: 14px 0 0; color: #aab4c3; font-size: 11px; line-height: 1.6; }
    .bk-criteria-note strong { color: #e2e8f0; }
    .bk-analysis-hint { margin-bottom: 18px; padding: 13px 16px; border: 1px solid rgba(148, 163, 184, .22); border-radius: 13px; background: rgba(148, 163, 184, .08); color: #cbd5e1; font-size: 13px; }
    html[data-theme="light"] .bk-motor-title,
    html[data-theme="light"] .bk-empty-title { color: #0f172a !important; }
    html[data-theme="light"] .bk-empty-desc { color: #475569 !important; }
    html[data-theme="light"] .bk-analysis { border-color: #e2e8f0; background: linear-gradient(135deg, #fff1f2, #ffffff); color: #0f172a; }
    html[data-theme="light"] .bk-analysis-title,
    html[data-theme="light"] .bk-rank-name { color: #0f172a; }
    html[data-theme="light"] .bk-analysis-description,
    html[data-theme="light"] .bk-criteria-note,
    html[data-theme="light"] .bk-rank-caption { color: #64748b; }
    html[data-theme="light"] .bk-ranking-item { border-color: #e2e8f0; background: #fff; }
    html[data-theme="light"] .bk-ranking-item.is-best { border-color: #fda4af; background: #fff1f2; }
    html[data-theme="light"] .bk-rank-number { background: #f1f5f9; color: #334155; }
    html[data-theme="light"] .bk-ranking-item.is-best .bk-rank-number { background: #e11d2e; color: #fff; }
    html[data-theme="light"] .bk-rank-score { color: #0f172a; }
    html[data-theme="light"] .bk-rank-score small { color: #64748b; }
    html[data-theme="light"] .bk-criteria-note strong { color: #334155; }
    html[data-theme="light"] .bk-analysis-hint { border-color: #e2e8f0; background: #f8fafc; color: #475569; }
    @media (max-width: 600px) {
        .bk-analysis { padding: 16px; }
        .bk-ranking-item { grid-template-columns: 34px minmax(0, 1fr) auto; gap: 9px; padding: 10px; }
        .bk-rank-name { font-size: 12px; }
        .bk-rank-score { font-size: 12px; }
    }
</style>
<div class="produk-page" style="padding:8px 0 36px;">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:20px;">
        <h2 class="mp-section-title">Bandingkan <span style="color:#e11d2e;font-weight:800;">Motor</span> <span style="font-size:16px;color:#9ca3af;">(Maks. 3)</span></h2>
        @if ($motors->count() > 0)
            <form action="{{ route('bandingkan.reset') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="btn-reset-katalog">Kosongkan Perbandingan</button>
            </form>
        @endif
    </div>

    @if ($motors->count() >= 2 && !empty($comparison['ranking']))
        @php
            $bestMotor = $comparison['ranking'][0];
            $isTie = count($comparison['best_ids']) > 1;
            $bestNames = collect($comparison['ranking'])
                ->filter(fn (array $result) => in_array($result['id_produk'], $comparison['best_ids'], true))
                ->pluck('nama_motor')
                ->implode(', ');
        @endphp
        <section class="bk-analysis" aria-labelledby="bk-analysis-title">
            <div class="bk-analysis-head">
                <span class="bk-analysis-icon" aria-hidden="true"><i class="fa fa-trophy"></i></span>
                <div>
                    <p class="bk-analysis-kicker">Hasil Analisis TOPSIS</p>
                    <h3 class="bk-analysis-title" id="bk-analysis-title">
                        {{ $isTie ? 'Skor tertinggi seri: ' . $bestNames : 'Rekomendasi utama: ' . $bestMotor['nama_motor'] }}
                    </h3>
                    <p class="bk-analysis-description">
                        Peringkat dihitung dari motor yang sedang dibandingkan, menggunakan bobot kriteria SIMORA.
                    </p>
                </div>
            </div>

            <div class="bk-ranking-list">
                @foreach ($comparison['ranking'] as $result)
                    @php
                        $isBest = in_array($result['id_produk'], $comparison['best_ids'], true);
                    @endphp
                    <div class="bk-ranking-item {{ $isBest ? 'is-best' : '' }}">
                        <span class="bk-rank-number">{{ $result['ranking'] }}</span>
                        <div>
                            <span class="bk-rank-name">{{ $result['nama_motor'] }}</span>
                            <span class="bk-rank-caption">
                                {{ $isBest ? ($isTie ? 'Skor tertinggi bersama' : 'Paling sesuai dari pilihan ini') : 'Peringkat ' . $result['ranking'] }}
                            </span>
                        </div>
                        <span class="bk-rank-score">
                            {{ number_format($result['nilai_preferensi'] * 100, 1, ',', '.') }}%
                            <small>skor relatif</small>
                        </span>
                    </div>
                @endforeach
            </div>

            <p class="bk-criteria-note">
                <strong>Kriteria penilaian:</strong>
                @foreach ($comparison['kriteria'] as $criterion)
                    {{ $criterion['nama'] }} {{ number_format($criterion['bobot'] * 100, 0, ',', '.') }}%{{ !$loop->last ? ' · ' : '' }}
                @endforeach
                . Hasil bergantung pada data spesifikasi yang diisi penjual dan bukan pengganti pemeriksaan fisik.
            </p>
        </section>
    @elseif ($motors->count() === 1)
        <div class="bk-analysis-hint">
            Pilih setidaknya satu motor lagi agar SIMORA bisa menghitung peringkat rekomendasi.
        </div>
    @endif

    @if ($motors->count() > 0)
        <div class="catalog-filter" style="padding:0;overflow-x:auto;">
            <table class="table" style="margin:0;min-width:640px;">
                <thead>
                    <tr>
                        <th style="width:180px;">Spesifikasi</th>
                        @foreach ($motors as $m)
                            <th>
                                <div class="bk-motor-title">{{ $m->nama_motor }}</div>
                                <div style="color:#e11d2e;font-size:16px;font-weight:800;margin-top:3px;">Rp {{ number_format($m->harga, 0, ',', '.') }}</div>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr><th>Merk</th>@foreach($motors as $m)<td>{{ $m->merk }}</td>@endforeach</tr>
                    <tr><th>Warna</th>@foreach($motors as $m)<td>{{ $m->warna ?? 'Standar' }}</td>@endforeach</tr>
                    <tr><th>Tahun</th>@foreach($motors as $m)<td>{{ $m->tahun }}</td>@endforeach</tr>
                    <tr><th>Kilometer</th>@foreach($motors as $m)<td>{{ number_format($m->km ?? 0, 0, ',', '.') }} KM</td>@endforeach</tr>
                    <tr><th>Kapasitas Mesin</th>@foreach($motors as $m)<td>{{ $m->kapasitas_mesin }} CC</td>@endforeach</tr>
                    <tr><th>Transmisi</th>@foreach($motors as $m)<td>{{ $m->transmisi ?? $m->tipe ?? '-' }}</td>@endforeach</tr>
                    <tr><th>Kondisi</th>@foreach($motors as $m)<td>{{ ucfirst($m->kondisi ?? '-') }}</td>@endforeach</tr>
                    <tr><th>Status Pajak</th>@foreach($motors as $m)<td>{{ $m->status_pajak ?? '-' }}</td>@endforeach</tr>
                    <tr><th>Lokasi</th>@foreach($motors as $m)<td>{{ $m->kota_penjual ?: 'Indonesia' }}</td>@endforeach</tr>
                    <tr>
                        <th>Aksi</th>
                        @foreach($motors as $m)
                            <td><a href="{{ route('produk.detail', $m->id_produk) }}" class="btn-cari-katalog">Lihat Detail</a></td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    @else
        <div class="catalog-filter" style="text-align:center;padding:54px 24px;">
            <div style="width:58px;height:58px;border-radius:16px;background:rgba(225,29,46,0.14);border:1px solid rgba(225,29,46,0.35);color:#e11d2e;display:inline-flex;align-items:center;justify-content:center;font-size:24px;margin-bottom:14px;">
                <i class="fa fa-balance-scale"></i>
            </div>
            <h3 class="bk-empty-title">Belum Ada Motor untuk Dibandingkan</h3>
            <p class="bk-empty-desc">
                Pilih hingga 3 motor dari halaman detail untuk membandingkan spesifikasi secara berdampingan.
            </p>
            <a href="{{ route('produk.all') }}" class="auto-btn-red">Cari Motor</a>
        </div>
    @endif
</div>
@endsection
