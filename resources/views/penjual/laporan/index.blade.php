@extends('penjual.layout')

@section('title', 'Laporan Penjualan')
@section('page_title', 'Laporan Penjualan Showroom')

@section('content')
<div class="card-clean" style="margin-bottom:18px;">
    <form method="GET" action="{{ route('penjual.laporan.index') }}" style="display:flex;gap:12px;align-items:end;flex-wrap:wrap;">
        <div class="form-group" style="margin:0;">
            <label>Dari Tanggal</label>
            <input type="date" name="tanggal_awal" value="{{ $mulai }}" class="form-control">
        </div>
        <div class="form-group" style="margin:0;">
            <label>Sampai Tanggal</label>
            <input type="date" name="tanggal_akhir" value="{{ $akhir }}" class="form-control">
        </div>
        <button type="submit" class="btn-red">Filter</button>
        <a href="{{ route('penjual.laporan.index') }}" class="btn-outline">Reset</a>
    </form>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px;margin-bottom:18px;">
    <div class="card-clean">
        <div style="font-size:12px;font-weight:700;color:var(--muted);text-transform:uppercase;">Total Transaksi Lunas/Selesai</div>
        <div style="font-size:26px;font-weight:900;margin-top:6px;">{{ $totalTransaksi }}</div>
    </div>
    <div class="card-clean">
        <div style="font-size:12px;font-weight:700;color:var(--muted);text-transform:uppercase;">Total Nilai Penjualan</div>
        <div style="font-size:26px;font-weight:900;color:var(--red);margin-top:6px;">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
    </div>
</div>

<div class="card-clean">
    <div style="overflow-x:auto;">
        <table class="clean-table">
            <thead>
                <tr>
                    <th>ID Order</th>
                    <th>Pembeli</th>
                    <th>Unit Motor</th>
                    <th>Status</th>
                    <th>Total</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $o)
                    <tr>
                        <td style="font-weight:800;">{{ $o->id_order }}</td>
                        <td>{{ optional(optional($o->customer)->user)->nama ?? '-' }}</td>
                        <td>
                            @foreach ($o->orderItems as $it)
                                <div>{{ optional($it->produk)->nama_motor ?? $it->id_produk }}</div>
                            @endforeach
                        </td>
                        <td><span class="badge-pill badge-green">{{ ucfirst($o->status) }}</span></td>
                        <td style="font-weight:800;">Rp {{ number_format((float) $o->total, 0, ',', '.') }}</td>
                        <td style="font-size:12.5px;color:var(--muted);">{{ optional($o->created_at)->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:24px;">Belum ada data penjualan pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
