@extends('admin.layouts.app')

@section('content')
<div class="adm-header">
    <div>
        <h3 class="adm-title">Refund &amp; Sengketa Transaksi</h3>
        <p class="adm-subtitle">
            Proses Refund sebelum dana cair ke saldo showroom, atau putuskan sengketa transaksi berdasarkan bukti serah terima.
        </p>
    </div>
    <a href="{{ route('backend.pesanan.index') }}" class="btn btn-dark fw-bold">
        <i class="fas fa-cart-shopping me-1"></i> Semua Transaksi
    </a>
</div>

<div class="adm-card">
    <div class="adm-card-head">
        <h5 class="adm-card-title">Antrean Refund &amp; Sengketa</h5>
        <span class="adm-pill neutral">{{ $orders->total() }} transaksi</span>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-3">Order &amp; Unit</th>
                    <th>Pembeli &amp; Showroom</th>
                    <th>Bukti &amp; Sengketa</th>
                    <th class="text-end">Total</th>
                    <th class="text-center">Status</th>
                    <th class="pe-3">Keputusan Admin</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $o)
                    <tr>
                        <td class="ps-3">
                            <div class="fw-bold text-white">{{ $o->id_order }}</div>
                            @foreach ($o->orderItems as $it)
                                <div class="text-muted" style="font-size:12px;">{{ optional($it->produk)->nama_motor ?? $it->id_produk }}</div>
                            @endforeach
                        </td>
                        <td style="font-size:13px;">
                            <div>Pembeli: <strong class="text-white">{{ optional(optional($o->customer)->user)->nama ?? '-' }}</strong></div>
                            <div>Showroom: <strong class="text-white">{{ optional($o->penjual)->nama ?? '-' }}</strong></div>
                        </td>
                        <td style="font-size:12px;">
                            @if ($o->bukti_serah_terima)
                                <div><a href="{{ asset('storage/bukti-transaksi/' . $o->bukti_serah_terima) }}" target="_blank" style="color:#38bdf8;font-weight:700;">Bukti Serah Terima</a></div>
                            @endif
                            @if ($o->sengketa_alasan)
                                <div style="color:#ff6b78;font-weight:700;margin-top:4px;">Sengketa: {{ $o->sengketa_alasan }}</div>
                            @endif
                            @if ($o->sengketa_bukti)
                                <div><a href="{{ asset('storage/bukti-transaksi/' . $o->sengketa_bukti) }}" target="_blank" style="color:#ff6b78;font-weight:700;">Bukti Sengketa</a></div>
                            @endif
                            @if ($o->refund_alasan)
                                <div class="text-muted mt-1">Refund: {{ $o->refund_alasan }}</div>
                            @endif
                        </td>
                        <td class="text-end fw-bold text-white" style="white-space:nowrap;">Rp {{ number_format((float) $o->total, 0, ',', '.') }}</td>
                        <td class="text-center">
                            @php
                                $stClass = $o->status_transaksi === 'Refund' ? 'neutral' : ($o->status_transaksi === 'Sengketa' ? 'danger' : 'warning');
                            @endphp
                            <span class="adm-pill {{ $stClass }}">{{ $o->status_transaksi }}</span>
                        </td>
                        <td class="pe-3" style="min-width:255px;">
                            @if ($o->escrow_released_at === null && $o->status_transaksi !== 'Refund')
                                <form action="{{ route('backend.refund.proses', $o->id_order) }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column gap-1 mb-2">
                                    @csrf
                                    <input type="text" name="refund_alasan" class="form-control form-control-sm" placeholder="Alasan Refund ke pembeli..." required>
                                    <input type="file" name="refund_bukti" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm">
                                    <button type="submit" class="btn btn-danger btn-sm fw-bold">Proses Refund ke Pembeli</button>
                                </form>
                                @if ($o->escrow_held_at !== null)
                                    <form action="{{ route('backend.sengketa.cairkan', $o->id_order) }}" method="POST" class="d-flex gap-1">
                                        @csrf
                                        <input type="text" name="keputusan_admin" class="form-control form-control-sm" placeholder="Dasar bukti cair ke showroom..." required>
                                        <button type="submit" class="btn btn-dark btn-sm fw-bold">Cairkan</button>
                                    </form>
                                @endif
                            @else
                                <span class="text-muted" style="font-size:12px;">{{ $o->keputusan_admin ?: 'Selesai / Sudah Refund' }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="fas fa-scale-balanced d-block mb-2" style="font-size:28px;color:#52525b;"></i>
                            Tidak ada transaksi yang memerlukan tindakan refund atau sengketa.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($orders->hasPages())
        <div class="adm-card-head" style="border-top:1px solid rgba(255,255,255,0.08);border-bottom:none;">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
