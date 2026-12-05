@extends('penjual.layout')

@section('title', 'Pesanan Showroom')
@section('page_title', 'Pesanan Masuk & Serah Terima Unit')

@section('content')
<div class="card-clean">
    <div style="overflow-x:auto;">
        <table class="clean-table">
            <thead>
                <tr>
                    <th>ID Pesanan</th>
                    <th>Pembeli</th>
                    <th>Unit Motor</th>
                    <th>Total / Dana Bersih</th>
                    <th>Status Transaksi</th>
                    <th>Aksi Pengiriman / Serah Terima</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $o)
                    @php
                        $st = $o->status_transaksi ?? ucfirst($o->status);
                        $isPickup = optional($o->shipping)->isPickup() ?? false;
                    @endphp
                    <tr>
                        <td style="font-weight:800;">
                            {{ $o->id_order }}
                            <div style="font-size:11.5px;color:var(--muted);font-weight:500;">{{ optional($o->created_at)->format('d M Y H:i') }}</div>
                        </td>
                        <td>{{ optional(optional($o->customer)->user)->nama ?? '-' }}</td>
                        <td>
                            @foreach ($o->orderItems as $item)
                                <div style="font-weight:700;">{{ optional($item->produk)->nama_motor ?? $item->id_produk }}</div>
                            @endforeach
                        </td>
                        <td>
                            <div style="font-weight:800;">Rp {{ number_format((float) $o->total, 0, ',', '.') }}</div>
                            @if ($o->dana_bersih_penjual > 0)
                                <div style="font-size:11.5px;color:#15803d;font-weight:700;">Bersih: Rp {{ number_format((float) $o->dana_bersih_penjual, 0, ',', '.') }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="badge-pill {{ $st === 'Selesai' ? 'badge-green' : (in_array($st, ['Sengketa', 'Refund', 'Dibatalkan', 'Kedaluwarsa']) ? 'badge-red' : 'badge-yellow') }}">
                                {{ $st }}
                            </span>
                            @if (optional($o->payment)->metode === 'tunai')
                                <div style="margin-top:5px;font-size:11.5px;color:{{ optional($o->payment)->status === 'paid' ? '#15803d' : '#b45309' }};font-weight:700;">
                                    {{ optional($o->payment)->status === 'paid' ? 'Dikonfirmasi showroom' : 'Menunggu konfirmasi showroom' }}
                                </div>
                            @endif
                            @if ($o->bukti_serah_terima)
                                <div style="margin-top:4px;">
                                    <a href="{{ asset('storage/bukti-transaksi/' . $o->bukti_serah_terima) }}" target="_blank" style="font-size:12px;color:var(--red);font-weight:700;">Lihat Bukti Serah Terima</a>
                                </div>
                            @endif
                        </td>
                        <td>
                            @if ($st === 'Menunggu Pembayaran' && optional($o->payment)->metode === 'tunai')
                                <form action="{{ route('penjual.pesanan.konfirmasi_pembayaran', $o->id_order) }}" method="POST" style="display:flex;flex-direction:column;gap:6px;min-width:210px;">
                                    @csrf
                                    <button type="submit" class="btn-red" style="padding:6px 10px;font-size:12px;justify-content:center;"
                                        onclick="return confirm('Pastikan pembayaran sudah benar-benar diterima showroom sebelum dikonfirmasi.')">
                                        <i class="fa-solid fa-money-bill"></i> Konfirmasi Pembayaran Diterima
                                    </button>
                                    <span style="font-size:11px;color:var(--muted);">Pastikan pembayaran sudah diterima langsung.</span>
                                </form>
                            @elseif ($st === 'Dibayar')
                                <form action="{{ route('penjual.pesanan.serah_terima', $o->id_order) }}" method="POST" enctype="multipart/form-data" style="display:flex;flex-direction:column;gap:6px;min-width:210px;">
                                    @csrf
                                    @unless ($isPickup)
                                        <input type="text" name="noresi" value="{{ optional($o->shipping)->noresi }}" maxlength="30" required
                                            class="form-control" style="padding:5px 8px;font-size:12px;" placeholder="Nomor resi pengiriman">
                                    @endunless
                                    <input type="file" name="bukti_serah_terima" accept=".jpg,.jpeg,.png,.webp" class="form-control" style="padding:5px;font-size:12px;" required>
                                    <input type="text" name="catatan_serah_terima" class="form-control" style="padding:5px 8px;font-size:12px;" placeholder="Catatan serah terima (opsional)">
                                    <button type="submit" class="btn-red" style="padding:6px 10px;font-size:12px;justify-content:center;">
                                        <i class="fa-solid {{ $isPickup ? 'fa-handshake' : 'fa-truck' }}"></i>
                                        {{ $isPickup ? 'Catat Serah Terima' : 'Simpan Resi & Tandai Dikirim' }}
                                    </button>
                                </form>
                            @elseif ($st === 'Serah Terima')
                                <span style="font-size:12px;color:#b45309;font-weight:700;">Menunggu konfirmasi pembeli</span>
                            @elseif ($st === 'Menunggu Pembayaran')
                                <span style="font-size:12px;color:var(--muted);">Menunggu pembayaran pelanggan. Aksi serah terima tersedia setelah pembayaran berhasil.</span>
                            @elseif ($st === 'Kedaluwarsa')
                                <span style="font-size:12px;color:#b91c1c;font-weight:700;">Pesanan kedaluwarsa dan tidak dapat diproses.</span>
                            @else
                                <span style="font-size:12px;color:var(--muted);">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:24px;">Belum ada pesanan masuk untuk showroom Anda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:16px;">{{ $orders->links() }}</div>
</div>
@endsection
