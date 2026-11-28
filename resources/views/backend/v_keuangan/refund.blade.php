@extends('backend.v_layouts.app')

@section('content')
<div class="container-fluid py-2">
    <div class="mb-3">
        <h3 class="fw-bold mb-1" style="color:#111827;">Refund &amp; Sengketa Transaksi</h3>
        <p class="text-muted mb-0" style="font-size:13.5px;">
            Admin dapat memproses Refund <strong>sebelum dana cair</strong> ke saldo showroom, atau memutuskan sengketa / transaksi tanpa konfirmasi berdasarkan bukti.
        </p>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius:16px;border:1px solid #e5e7eb !important;">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead style="background:#f9fafb;font-size:12px;text-transform:uppercase;color:#6b7280;">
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
                                <div class="fw-bold">{{ $o->id_order }}</div>
                                @foreach ($o->orderItems as $it)
                                    <div class="text-muted" style="font-size:12px;">{{ optional($it->produk)->nama_motor ?? $it->id_produk }}</div>
                                @endforeach
                            </td>
                            <td style="font-size:13px;">
                                <div>Pembeli: <strong>{{ optional(optional($o->customer)->user)->nama ?? '-' }}</strong></div>
                                <div>Showroom: <strong>{{ optional($o->penjual)->nama ?? '-' }}</strong></div>
                            </td>
                            <td style="font-size:12px;">
                                @if ($o->bukti_serah_terima)
                                    <div><a href="{{ asset('storage/bukti-transaksi/' . $o->bukti_serah_terima) }}" target="_blank" class="text-primary fw-bold">Bukti Serah Terima</a></div>
                                @endif
                                @if ($o->sengketa_alasan)
                                    <div class="text-danger fw-bold mt-1">Sengketa: {{ $o->sengketa_alasan }}</div>
                                @endif
                                @if ($o->sengketa_bukti)
                                    <div><a href="{{ asset('storage/bukti-transaksi/' . $o->sengketa_bukti) }}" target="_blank" class="text-danger fw-bold">Bukti Sengketa</a></div>
                                @endif
                                @if ($o->refund_alasan)
                                    <div class="text-muted mt-1">Refund: {{ $o->refund_alasan }}</div>
                                @endif
                            </td>
                            <td class="text-end fw-bold" style="white-space:nowrap;">Rp {{ number_format((float) $o->total, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <span class="badge {{ $o->status_transaksi === 'Refund' ? 'bg-secondary' : ($o->status_transaksi === 'Sengketa' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                    {{ $o->status_transaksi }}
                                </span>
                            </td>
                            <td class="pe-3" style="min-width:250px;">
                                @if ($o->escrow_released_at === null && $o->status_transaksi !== 'Refund')
                                    <form action="{{ route('backend.refund.proses', $o->id_order) }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column gap-1 mb-2">
                                        @csrf
                                        <input type="text" name="refund_alasan" class="form-control form-control-sm" placeholder="Alasan Refund ke pembeli..." required>
                                        <input type="file" name="refund_bukti" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm">
                                        <button type="submit" class="btn btn-danger btn-sm fw-bold">Proses Refund ke Pembeli</button>
                                    </form>
                                    <form action="{{ route('backend.sengketa.cairkan', $o->id_order) }}" method="POST" class="d-flex gap-1">
                                        @csrf
                                        <input type="text" name="keputusan_admin" class="form-control form-control-sm" placeholder="Dasar bukti cair ke showroom..." required>
                                        <button type="submit" class="btn btn-dark btn-sm fw-bold">Cairkan</button>
                                    </form>
                                @else
                                    <span class="text-muted" style="font-size:12px;">{{ $o->keputusan_admin ?: 'Selesai / Sudah Refund' }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada transaksi yang memerlukan tindakan refund atau sengketa.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $orders->links() }}</div>
    </div>
</div>
@endsection
