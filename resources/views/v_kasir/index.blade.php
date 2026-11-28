@extends('v_layouts.app')

@section('content')
<style>
    .kasir-page { padding: 8px 0 32px; }
    .kasir-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; flex-wrap: wrap; margin-bottom: 18px; }
    .kasir-head h2 { margin: 0; font-size: 28px; font-weight: 900; color: #111; }
    .kasir-head h2 span { color: #dc2626; }
    .kasir-head p { margin: 6px 0 0; color: #374151; font-size: 15px; }
    .kasir-filter { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px; }
    .kasir-filter a { padding: 8px 14px; border-radius: 10px; border: 1.5px solid #d1d5db; background: #fff; color: #111 !important; font-weight: 700; font-size: 14px; text-decoration: none; }
    .kasir-filter a.active { background: #111; border-color: #111; color: #fff !important; }
    .kasir-table-wrap { background: #fff; border: 1.5px solid #e5e7eb; border-radius: 14px; overflow-x: auto; }
    .kasir-table { width: 100%; border-collapse: collapse; min-width: 820px; }
    .kasir-table th { background: #111; color: #fff; text-align: left; padding: 12px 14px; font-size: 13px; text-transform: uppercase; letter-spacing: .3px; }
    .kasir-table td { padding: 12px 14px; border-top: 1px solid #f1f5f9; color: #111; font-size: 14px; vertical-align: middle; }
    .kasir-status { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 800; background: #f3f4f6; color: #111; }
    .kasir-status.paid, .kasir-status.completed { background: #dcfce7; color: #166534; }
    .kasir-status.pending { background: #fef3c7; color: #92400e; }
    .kasir-status.canceled { background: #fee2e2; color: #991b1b; }
    .kasir-btn { padding: 6px 11px; border-radius: 8px; border: 1px solid #111; background: #fff; color: #111; font-size: 12px; font-weight: 800; cursor: pointer; }
    .kasir-btn.red { background: #dc2626; border-color: #dc2626; color: #fff; }
    .kasir-btn.green { background: #16a34a; border-color: #16a34a; color: #fff; }
    .kasir-empty { padding: 36px 16px; text-align: center; color: #374151; }
</style>

<div class="kasir-page">
    <div class="kasir-head">
        <div>
            <h2>Menu <span>Kasir</span> Showroom</h2>
            <p>Masuk sebagai <strong>{{ auth()->user()->nama }}</strong> ({{ auth()->user()->roleLabel() }}). Khusus transaksi unit <strong>Showroom</strong> &amp; <strong>Titip Jual</strong>.</p>
        </div>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('backend.beranda') }}" class="kasir-btn" style="text-decoration:none;padding:9px 14px;">
                <i class="fa fa-arrow-left"></i> Kembali ke Panel Admin
            </a>
        @endif
    </div>

    @if (session('success'))
        <div class="alert alert-success" style="border-radius:12px;">{{ session('success') }}</div>
    @endif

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
                        <th>Aksi Kasir</th>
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
                            <td>
                                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                    <a href="{{ route('kasir.invoice', $order->id_order) }}" target="_blank" class="kasir-btn" style="text-decoration:none;">
                                        <i class="fa fa-print"></i> Struk
                                    </a>
                                    @if ($order->status === 'pending')
                                        <form action="{{ route('kasir.proses', $order->id_order) }}" method="POST" style="margin:0;">
                                            @csrf
                                            <input type="hidden" name="status" value="paid">
                                            <input type="hidden" name="metode" value="tunai">
                                            <button type="submit" class="kasir-btn green">Tandai Lunas</button>
                                        </form>
                                    @endif
                                    @if (in_array($order->status, ['pending', 'paid', 'shipped'], true))
                                        <form action="{{ route('kasir.proses', $order->id_order) }}" method="POST" style="margin:0;">
                                            @csrf
                                            <input type="hidden" name="status" value="completed">
                                            <button type="submit" class="kasir-btn red">Selesaikan</button>
                                        </form>
                                        <form action="{{ route('kasir.proses', $order->id_order) }}" method="POST" style="margin:0;">
                                            @csrf
                                            <input type="hidden" name="status" value="canceled">
                                            <button type="submit" class="kasir-btn" onclick="return confirm('Batalkan pesanan {{ $order->id_order }}?')">Batal</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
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
