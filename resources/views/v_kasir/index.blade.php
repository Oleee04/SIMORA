@extends('v_layouts.app')

@section('content')
<style>
    .kasir-page { padding: 8px 0 32px; }
    .kasir-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; flex-wrap: wrap; margin-bottom: 18px; }
    .kasir-head h2 { margin: 0; font-size: 28px; font-weight: 900; color: #111; }
    .kasir-head h2 span { color: #dc2626; }
    .kasir-head p { margin: 6px 0 0; color: #374151; font-size: 15px; }
    .kasir-note { background: #fff7ed; border: 1px solid #fed7aa; color: #7c2d12; border-radius: 12px; padding: 12px 16px; font-size: 14px; margin-bottom: 16px; }
    .kasir-filter { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px; }
    .kasir-filter a { padding: 8px 14px; border-radius: 10px; border: 1px solid #d1d5db; background: #fff; color: #111 !important; font-weight: 700; font-size: 14px; text-decoration: none; }
    .kasir-filter a.active { background: #111; border-color: #111; color: #fff !important; }
    .kasir-table-wrap { background: #fff; border: 1px solid #e5e7eb; border-radius: 14px; overflow-x: auto; }
    .kasir-table { width: 100%; border-collapse: collapse; min-width: 720px; }
    .kasir-table th { background: #111; color: #fff; text-align: left; padding: 12px 14px; font-size: 13px; text-transform: uppercase; letter-spacing: .3px; }
    .kasir-table td { padding: 12px 14px; border-top: 1px solid #f1f5f9; color: #111; font-size: 14px; vertical-align: top; }
    .kasir-status { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 800; background: #f3f4f6; color: #111; }
    .kasir-status.paid, .kasir-status.completed { background: #dcfce7; color: #166534; }
    .kasir-status.pending { background: #fef3c7; color: #92400e; }
    .kasir-status.canceled { background: #fee2e2; color: #991b1b; }
    .kasir-empty { padding: 36px 16px; text-align: center; color: #374151; }
</style>

<div class="kasir-page">
    <div class="kasir-head">
        <div>
            <h2>Menu <span>Kasir</span></h2>
            <p>Masuk sebagai <strong>{{ auth()->user()->nama }}</strong> ({{ auth()->user()->roleLabel() }}).</p>
        </div>
    </div>

    <div class="kasir-note">
        <i class="fa fa-info-circle"></i>
        Halaman ini menampilkan daftar transaksi. Proses pembayaran di kasir untuk unit showroom &amp; titip jual akan ditambahkan pada tahap pengembangan berikutnya.
    </div>

    @php
        $filters = ['' => 'Semua', 'pending' => 'Menunggu', 'paid' => 'Dibayar', 'shipped' => 'Dikirim', 'completed' => 'Selesai', 'canceled' => 'Batal'];
    @endphp
    <div class="kasir-filter" aria-label="Filter status transaksi">
        @foreach ($filters as $key => $label)
            <a href="{{ route('kasir.index', $key ? ['status' => $key] : []) }}" class="{{ $statusAktif === $key ? 'active' : '' }}">{{ $label }}</a>
        @endforeach
    </div>

    <div class="kasir-table-wrap">
        @if ($orders->count() > 0)
            <table class="kasir-table">
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Tanggal</th>
                        <th>Pembeli</th>
                        <th>Motor</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td><strong>{{ $order->id_order }}</strong></td>
                            <td>{{ optional($order->created_at)->format('d/m/Y H:i') }}</td>
                            <td>{{ optional(optional($order->customer)->user)->nama ?? '-' }}</td>
                            <td>{{ $order->orderItems->map(fn ($i) => optional($i->produk)->nama_motor)->filter()->implode(', ') ?: '-' }}</td>
                            <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            <td><span class="kasir-status {{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="kasir-empty">
                <i class="fa fa-inbox" style="font-size: 28px;"></i>
                <p style="margin-top: 8px;">Belum ada transaksi untuk filter ini.</p>
            </div>
        @endif
    </div>

    <div class="produk-pagination" style="margin-top: 16px;">
        {{ $orders->links('vendor.pagination.custom') }}
    </div>
</div>
@endsection
