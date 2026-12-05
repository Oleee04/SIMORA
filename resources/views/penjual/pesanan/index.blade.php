@extends('penjual.layout')

@section('title', 'Pesanan Showroom')
@section('page_title', 'Pesanan Masuk & Serah Terima Unit')

@section('content')
<style>
    .shipping-form {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        min-width: 340px;
        max-width: 390px;
        padding: 12px;
        border: 1px solid var(--border);
        border-radius: 12px;
        background: rgba(255, 255, 255, .025);
    }

    .shipping-form-heading {
        grid-column: 1 / -1;
        display: flex;
        align-items: center;
        gap: 9px;
        padding-bottom: 9px;
        border-bottom: 1px solid var(--border);
    }

    .shipping-dispatch-form .shipping-field {
        grid-column: 1 / -1;
    }

    .shipping-form-icon {
        display: grid;
        place-items: center;
        width: 32px;
        height: 32px;
        flex: 0 0 32px;
        border-radius: 9px;
        color: #fca5a5;
        background: rgba(225, 29, 46, .14);
    }

    .shipping-form-heading strong,
    .shipping-form-heading span,
    .shipping-upload-copy strong,
    .shipping-upload-copy small {
        display: block;
    }

    .shipping-form-heading strong {
        color: var(--white);
        font-size: 12.5px;
    }

    .shipping-form-heading span,
    .shipping-upload-copy small {
        margin-top: 2px;
        color: var(--muted);
        font-size: 10.5px;
        line-height: 1.4;
    }

    .shipping-field {
        display: grid;
        gap: 5px;
    }

    .shipping-proof-field,
    .shipping-tracking-info {
        grid-column: 1 / -1;
    }

    .shipping-tracking-info {
        display: flex;
        align-items: center;
        gap: 7px;
        padding: 8px 10px;
        border: 1px solid var(--border);
        border-radius: 8px;
        color: var(--muted);
        background: var(--input);
        font-size: 10.5px;
    }

    .shipping-tracking-info i {
        color: var(--red);
    }

    .shipping-tracking-info strong {
        overflow: hidden;
        color: var(--white);
        text-overflow: ellipsis;
    }

    html[data-theme="light"] .shipping-tracking-info {
        background: #f8fafc;
        border-color: rgba(15, 23, 42, .14);
    }

    html[data-theme="light"] .shipping-tracking-info strong {
        color: #0f172a;
    }
    .shipping-field-label {
        display: flex;
        justify-content: space-between;
        gap: 8px;
        color: #cbd5e1;
        font-size: 11px;
        font-weight: 700;
    }

    .shipping-field-label span {
        color: var(--muted);
        font-size: 10px;
        font-weight: 500;
    }

    .shipping-control {
        width: 100%;
        min-height: 38px;
        padding: 8px 10px;
        border: 1px solid var(--border);
        border-radius: 8px;
        outline: none;
        color: var(--white);
        background: var(--input);
        font: inherit;
        font-size: 11.5px;
        transition: border-color .16s ease, box-shadow .16s ease;
    }

    .shipping-control:focus,
    .shipping-upload-input:focus + .shipping-upload-label {
        border-color: var(--red);
        box-shadow: 0 0 0 3px rgba(225, 29, 46, .12);
    }

    .shipping-upload {
        position: relative;
    }

    .shipping-upload-input {
        position: absolute;
        z-index: 1;
        inset: 0;
        width: 100%;
        height: 100%;
        margin: 0;
        opacity: 0;
        cursor: pointer;
    }

    .shipping-upload-label {
        display: flex;
        align-items: center;
        gap: 10px;
        min-height: 48px;
        padding: 7px 10px;
        border: 1px dashed rgba(156, 163, 175, .38);
        border-radius: 8px;
        background: var(--input);
        cursor: pointer;
        transition: border-color .16s ease, background .16s ease;
    }

    .shipping-upload-label > i:first-child {
        color: var(--red);
        font-size: 16px;
    }

    .shipping-upload-copy {
        min-width: 0;
        flex: 1;
    }

    .shipping-upload-copy strong {
        overflow: hidden;
        color: var(--white);
        font-size: 11px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .shipping-form .btn-red {
        grid-column: 1 / -1;
        width: 100%;
        min-height: 38px;
        justify-content: center;
        border-radius: 8px;
        font-size: 11.5px;
    }

    html[data-theme="light"] .shipping-form {
        background: #fff;
        box-shadow: 0 8px 22px rgba(15, 23, 42, .05);
    }

    html[data-theme="light"] .shipping-form-heading strong,
    html[data-theme="light"] .shipping-upload-copy strong {
        color: #0f172a;
    }

    html[data-theme="light"] .shipping-field-label {
        color: #334155;
    }

    html[data-theme="light"] .shipping-control,
    html[data-theme="light"] .shipping-upload-label {
        color: #0f172a;
        background: #f8fafc;
        border-color: rgba(15, 23, 42, .14);
    }

    @media (max-width: 760px) {
        .shipping-form {
            min-width: 320px;
        }
    }
</style>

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
                            @elseif ($st === 'Dibayar' && !$isPickup)
                                <form action="{{ route('penjual.pesanan.kirim', $o->id_order) }}" method="POST" class="shipping-form shipping-dispatch-form">
                                    @csrf
                                    <div class="shipping-form-heading">
                                        <span class="shipping-form-icon">
                                            <i class="fa-solid fa-truck-fast"></i>
                                        </span>
                                        <div>
                                            <strong>Siap dikirim</strong>
                                            <span>Masukkan nomor resi untuk memulai pengiriman</span>
                                        </div>
                                    </div>
                                    <div class="shipping-field">
                                        <label class="shipping-field-label" for="shipping-resi-{{ $o->id_order }}">
                                            Nomor resi <span>Wajib</span>
                                        </label>
                                        <input id="shipping-resi-{{ $o->id_order }}" type="text" name="noresi"
                                            value="{{ optional($o->shipping)->noresi }}" maxlength="30" required
                                            class="shipping-control" placeholder="Contoh: JNE123456789">
                                    </div>
                                    <button type="submit" class="btn-red">
                                        <i class="fa-solid fa-truck"></i>
                                        Simpan Resi & Tandai Dikirim
                                    </button>
                                </form>
                            @elseif ($st === 'Dikirim' || ($st === 'Dibayar' && $isPickup))
                                <form action="{{ route('penjual.pesanan.serah_terima', $o->id_order) }}" method="POST" enctype="multipart/form-data" class="shipping-form">
                                    @csrf
                                    <div class="shipping-form-heading">
                                        <span class="shipping-form-icon">
                                            <i class="fa-solid fa-handshake"></i>
                                        </span>
                                        <div>
                                            <strong>Konfirmasi serah terima</strong>
                                            <span>{{ $isPickup ? 'Unggah bukti setelah unit diambil customer' : 'Unggah bukti setelah unit diterima customer' }}</span>
                                        </div>
                                    </div>
                                    <div class="shipping-field shipping-proof-field">
                                        <label class="shipping-field-label" for="shipping-proof-{{ $o->id_order }}">
                                            Bukti serah terima <span>Wajib</span>
                                        </label>
                                        <div class="shipping-upload">
                                            <input id="shipping-proof-{{ $o->id_order }}" type="file" name="bukti_serah_terima"
                                                accept=".jpg,.jpeg,.png,.webp" class="shipping-upload-input" required>
                                            <label for="shipping-proof-{{ $o->id_order }}" class="shipping-upload-label">
                                                <i class="fa-solid fa-cloud-arrow-up"></i>
                                                <span class="shipping-upload-copy">
                                                    <strong class="shipping-upload-name">Pilih foto bukti</strong>
                                                    <small>JPG, PNG, atau WEBP</small>
                                                </span>
                                                <i class="fa-solid fa-chevron-right" style="color:var(--muted);font-size:10px;"></i>
                                            </label>
                                        </div>
                                    </div>
                                    @unless ($isPickup)
                                        <div class="shipping-tracking-info">
                                            <i class="fa-solid fa-barcode"></i>
                                            Resi tersimpan: <strong>{{ optional($o->shipping)->noresi }}</strong>
                                        </div>
                                    @endunless
                                    <div class="shipping-field">
                                        <label class="shipping-field-label" for="shipping-note-{{ $o->id_order }}">
                                            Catatan <span>Opsional</span>
                                        </label>
                                        <input id="shipping-note-{{ $o->id_order }}" type="text" name="catatan_serah_terima"
                                            class="shipping-control" placeholder="Tambahkan catatan bila perlu">
                                    </div>
                                    <button type="submit" class="btn-red">
                                        <i class="fa-solid fa-handshake"></i>
                                        Catat Serah Terima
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
<script>
    document.querySelectorAll('.shipping-upload-input').forEach(function (input) {
        input.addEventListener('change', function () {
            var fileName = this.files && this.files.length ? this.files[0].name : 'Pilih foto bukti';
            var nameTarget = this.parentElement.querySelector('.shipping-upload-name');

            if (nameTarget) {
                nameTarget.textContent = fileName;
            }
        });
    });
</script>
@endsection
