@extends('layouts.app')

@section('content')
<style>
    .bk-motor-title { font-size: 15px; font-weight: 700; color: #ffffff; }
    .bk-empty-title { margin: 0 0 8px; font-size: 20px; font-weight: 800; color: #ffffff; }
    .bk-empty-desc { margin: 0 auto 18px; max-width: 460px; color: #9ca3af; font-size: 14px; }
    html[data-theme="light"] .bk-motor-title,
    html[data-theme="light"] .bk-empty-title { color: #0f172a !important; }
    html[data-theme="light"] .bk-empty-desc { color: #475569 !important; }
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
