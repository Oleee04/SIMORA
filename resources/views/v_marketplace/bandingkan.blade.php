@extends('v_layouts.app')

@section('content')
<div class="produk-page" style="padding:8px 0 36px;">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:18px;">
        <h2 style="margin:0;font-size:28px;font-weight:900;color:#111;">Bandingkan <span style="color:#dc2626;">Motor</span> (Maks. 3)</h2>
        @if ($motors->count() > 0)
            <form action="{{ route('bandingkan.reset') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="btn-reset-katalog">Kosongkan Perbandingan</button>
            </form>
        @endif
    </div>

    @if ($motors->count() > 0)
        <div style="overflow-x:auto;background:#fff;border:1.5px solid #e5e7eb;border-radius:16px;">
            <table class="table" style="margin:0;min-width:640px;">
                <thead>
                    <tr>
                        <th style="width:180px;background:#111;color:#fff;">Spesifikasi</th>
                        @foreach ($motors as $m)
                            <th style="background:#f9fafb;color:#111;">
                                <strong>{{ $m->nama_motor }}</strong>
                                <div style="color:#dc2626;font-size:16px;font-weight:900;">Rp {{ number_format($m->harga, 0, ',', '.') }}</div>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr><th>Merk</th>@foreach($motors as $m)<td>{{ $m->merk }}</td>@endforeach</tr>
                    <tr><th>Tahun</th>@foreach($motors as $m)<td>{{ $m->tahun }}</td>@endforeach</tr>
                    <tr><th>Kilometer</th>@foreach($motors as $m)<td>{{ number_format($m->km ?? 0, 0, ',', '.') }} KM</td>@endforeach</tr>
                    <tr><th>Kapasitas Mesin</th>@foreach($motors as $m)<td>{{ $m->kapasitas_mesin }} CC</td>@endforeach</tr>
                    <tr><th>Transmisi</th>@foreach($motors as $m)<td>{{ $m->transmisi ?? $m->tipe ?? '-' }}</td>@endforeach</tr>
                    <tr><th>Kondisi</th>@foreach($motors as $m)<td>{{ ucfirst($m->kondisi ?? '-') }}</td>@endforeach</tr>
                    <tr><th>Status Pajak</th>@foreach($motors as $m)<td>{{ $m->status_pajak ?? '-' }}</td>@endforeach</tr>
                    <tr><th>Lokasi</th>@foreach($motors as $m)<td>{{ $m->kota_penjual ?: 'Lokasi belum diisi' }}</td>@endforeach</tr>
                    <tr>
                        <th>Aksi</th>
                        @foreach($motors as $m)
                            <td><a href="{{ route('produk.detail', $m->id_produk) }}" class="btn-cari-katalog" style="text-decoration:none;">Lihat Detail</a></td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    @else
        <div class="empty-produk">
            <i class="fa fa-balance-scale"></i>
            <h3>Belum Ada Motor untuk Dibandingkan</h3>
            <p>Pilih hingga 3 motor dari halaman detail untuk membandingkan spesifikasi secara berdampingan.</p>
            <a href="{{ route('produk.all') }}" class="btn-cari-katalog" style="margin-top:12px;text-decoration:none;">Cari Motor</a>
        </div>
    @endif
</div>
@endsection
