@extends('backend.v_layouts.app')

@section('content')

<style>
    .detail-page {
        padding: 4px 0 28px;
        background: transparent;
    }

    .page-header {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 22px;
        padding-bottom: 18px;
        border-bottom: 1px solid #e5e7eb;
    }

    .page-title-wrap {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .page-icon {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        background: #fff1f1;
        color: #d71920;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .page-title h4 {
        margin: 0;
        color: #151515;
        font-size: 22px;
        font-weight: 700;
        letter-spacing: -0.2px;
    }

    .page-title p {
        margin: 5px 0 0;
        color: #8a8a8a;
        font-size: 14px;
        font-weight: 400;
    }

    .admin-panel {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 20px;
        box-shadow: none;
        overflow: hidden;
    }

    .order-summary {
        padding: 20px 22px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        flex-wrap: wrap;
    }

    .order-summary-left h5 {
        margin: 0;
        color: #151515;
        font-size: 19px;
        font-weight: 700;
        letter-spacing: -0.15px;
    }

    .order-summary-left p {
        margin: 6px 0 0;
        color: #858585;
        font-size: 13.5px;
        font-weight: 400;
    }

    .summary-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 600;
        border: 1px solid transparent;
        white-space: nowrap;
    }

    .status-badge i {
        font-size: 7px;
    }

    .status-paid {
        background: #ffffff;
        color: #333333;
        border-color: #e5e7eb;
    }

    .status-pending {
        background: #fff7e6;
        color: #b86b00;
        border-color: #ffe5ac;
    }

    .status-shipped {
        background: #eef6ff;
        color: #2563eb;
        border-color: #d7e7ff;
    }

    .status-completed {
        background: #fff1f1;
        color: #d71920;
        border-color: #ffd6d6;
    }

    .status-other {
        background: #f5f5f5;
        color: #555555;
        border-color: #e5e5e5;
    }

    .panel-body {
        padding: 22px;
    }

    .main-grid {
        display: grid;
        grid-template-columns: 0.9fr 1.1fr;
        gap: 20px;
        align-items: start;
    }

    .section-card {
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        background: #ffffff;
        overflow: hidden;
    }

    .section-card-header {
        padding: 17px 18px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        background: #ffffff;
    }

    .section-title {
        margin: 0;
        color: #151515;
        font-size: 15.5px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .section-title i {
        color: #d71920;
        font-size: 14px;
    }

    .section-card-body {
        padding: 18px;
    }

    .info-list {
        display: flex;
        flex-direction: column;
        gap: 0;
    }

    .info-line {
        display: grid;
        grid-template-columns: 120px 1fr;
        gap: 14px;
        padding: 13px 0;
        border-bottom: 1px solid #f3f3f3;
    }

    .info-line:first-child {
        padding-top: 0;
    }

    .info-line:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .info-label {
        color: #858585;
        font-size: 13px;
        font-weight: 500;
    }

    .info-value {
        color: #252525;
        font-size: 13.5px;
        font-weight: 600;
        text-align: right;
        word-break: break-word;
        line-height: 1.5;
    }

    .summary-list {
        display: flex;
        flex-direction: column;
        gap: 0;
    }

    .summary-item {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 14px;
        padding: 15px 0;
        border-bottom: 1px solid #f3f3f3;
    }

    .summary-item:first-child {
        padding-top: 0;
    }

    .summary-main {
        min-width: 0;
    }

    .summary-name {
        color: #151515;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .summary-meta {
        color: #858585;
        font-size: 12.5px;
        font-weight: 400;
        line-height: 1.5;
    }

    .summary-price {
        color: #151515;
        font-size: 14px;
        font-weight: 600;
        white-space: nowrap;
        text-align: right;
    }

    .payment-method {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 999px;
        background: #f5f5f5;
        border: 1px solid #e5e5e5;
        color: #151515;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        width: fit-content;
    }

    .total-summary {
        padding-top: 14px;
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 8px 0;
        color: #666666;
        font-size: 14px;
        font-weight: 400;
    }

    .total-row strong {
        color: #151515;
        font-weight: 600;
    }

    .total-row.grand {
        margin-top: 6px;
        padding-top: 13px;
        border-top: 1px solid #eeeeee;
        color: #151515;
        font-weight: 600;
    }

    .total-row.grand span {
        color: #151515;
        font-size: 15px;
        font-weight: 600;
    }

    .total-row.grand strong {
        color: #d71920;
        font-size: 18px;
        font-weight: 700;
    }

    .update-panel {
        margin-top: 20px;
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        overflow: hidden;
        background: #ffffff;
    }

    .update-header {
        padding: 17px 18px;
        border-bottom: 1px solid #e5e7eb;
        background: #ffffff;
    }

    .update-body {
        padding: 18px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        align-items: end;
    }

    .form-group {
        margin-bottom: 0;
    }

    .form-group label {
        color: #555555;
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 7px;
    }

    .form-control {
        border: 1px solid #dddddd;
        border-radius: 11px;
        padding: 9px 12px;
        font-size: 14px;
        color: #333333;
        box-shadow: none;
        min-height: 42px;
        font-weight: 400;
    }

    .form-control:focus {
        border-color: #d71920;
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.08);
    }

    .invalid-feedback {
        display: block;
        font-size: 12px;
        margin-top: 5px;
    }

    .action-footer {
        margin-top: 22px;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-action {
        border-radius: 11px;
        padding: 9px 15px;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: 0.2s ease;
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
    }

    .btn-save {
        background: #151515;
        color: #ffffff;
        border-color: #151515;
    }

    .btn-save:hover {
        background: #d71920;
        border-color: #d71920;
        color: #ffffff;
        text-decoration: none;
    }

    .btn-back {
        background: #ffffff;
        color: #333333;
        border-color: #dddddd;
    }

    .btn-back:hover {
        background: #f5f5f5;
        color: #111111;
        text-decoration: none;
    }

    @media (max-width: 992px) {
        .main-grid,
        .form-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .page-header,
        .order-summary {
            flex-direction: column;
            align-items: flex-start;
        }

        .panel-body {
            padding: 18px;
        }

        .info-line,
        .summary-item {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .info-value,
        .summary-price {
            text-align: left;
        }

        .action-footer {
            justify-content: flex-start;
        }

        .btn-action {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="detail-page">

    <div class="page-header">
        <div class="page-title-wrap">
            <div class="page-icon">
                <i class="fas fa-receipt"></i>
            </div>

            <div class="page-title">
                <h4>{{ $subJudul ?? 'Detail Pesanan' }}</h4>
                <p>Kelola data pelanggan, transaksi, dan status pesanan.</p>
            </div>
        </div>
    </div>

    <form action="{{ route('pesanan.update', $order->id_order) }}" method="post">
        @method('put')
        @csrf

        <div class="admin-panel">

            <div class="order-summary">
                <div class="order-summary-left">
                    <h5>Pesanan #{{ $order->id_order }}</h5>
                    <p>{{ $order->created_at->format('d M Y H:i') }} WIB</p>
                </div>

                <div class="summary-actions">
                    @if ($order->status == 'paid')
                        <span class="status-badge status-paid">
                            <i class="fas fa-circle"></i> Proses
                        </span>
                    @elseif ($order->status == 'pending')
                        <span class="status-badge status-pending">
                            <i class="fas fa-circle"></i> Menunggu
                        </span>
                    @elseif ($order->status == 'shipped')
                        <span class="status-badge status-shipped">
                            <i class="fas fa-circle"></i> Diproses
                        </span>
                    @elseif ($order->status == 'completed')
                        <span class="status-badge status-completed">
                            <i class="fas fa-circle"></i> Selesai
                        </span>
                    @else
                        <span class="status-badge status-other">
                            <i class="fas fa-circle"></i> {{ ucfirst($order->status) }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="panel-body">

                <div class="main-grid">

                    <div class="section-card">
                        <div class="section-card-header">
                            <h6 class="section-title">
                                <i class="far fa-user"></i>
                                Informasi Pelanggan
                            </h6>
                        </div>

                        <div class="section-card-body">
                            <div class="info-list">
                                <div class="info-line">
                                    <span class="info-label">Nama</span>
                                    <span class="info-value">{{ $order->user->nama ?? '-' }}</span>
                                </div>

                                <div class="info-line">
                                    <span class="info-label">Email</span>
                                    <span class="info-value">{{ $order->user->email ?? '-' }}</span>
                                </div>

                                <div class="info-line">
                                    <span class="info-label">No. HP</span>
                                    <span class="info-value">{{ optional($order->shipping)->no_hp ?? '-' }}</span>
                                </div>

                                <div class="info-line">
                                    <span class="info-label">Alamat</span>
                                    <span class="info-value">
                                        {{ strip_tags(optional($order->shipping)->alamat) ?: '-' }}

                                        @if(optional($order->shipping)->kota || optional($order->shipping)->provinsi)
                                            <br>
                                            {{ optional($order->shipping)->kota ?? '-' }},
                                            {{ optional($order->shipping)->provinsi ?? '-' }}
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="section-card">
                        <div class="section-card-header">
                            <h6 class="section-title">
                                <i class="fas fa-motorcycle"></i>
                                Ringkasan Transaksi
                            </h6>
                        </div>

                        <div class="section-card-body">
                            <div class="summary-list">

                                @php
                                    $totalHarga = 0;
                                @endphp

                                @foreach ($order->orderItems as $item)
                                    @php
                                        $total = $item->harga * $item->quantity;
                                        $totalHarga += $total;

                                        $namaUnit = optional($item->produk)->nama_motor
                                            ?? optional($item->produk)->nama
                                            ?? $item->nama_motor
                                            ?? $item->nama
                                            ?? 'Nama motor tidak tersedia';
                                    @endphp

                                    <div class="summary-item">
                                        <div class="summary-main">
                                            <div class="summary-name">
                                                {{ $namaUnit }}
                                            </div>

                                            <div class="summary-meta">
                                                Rp {{ number_format($item->harga, 0, ',', '.') }} × {{ $item->quantity }} unit
                                            </div>
                                        </div>

                                        <div class="summary-price">
                                            Rp {{ number_format($total, 0, ',', '.') }}
                                        </div>
                                    </div>
                                @endforeach

                                <div class="summary-item">
                                    <div class="summary-main">
                                        <div class="summary-name">
                                            Metode Pembayaran
                                        </div>

                                        <div class="summary-meta">
                                            Digunakan pada transaksi ini
                                        </div>
                                    </div>

                                    <div class="summary-price">
                                        <span class="payment-method">
                                            <i class="fas fa-wallet"></i>
                                            {{ strtoupper(optional($order->payment)->metode ?? '-') }}
                                        </span>
                                    </div>
                                </div>

                                <div class="summary-item">
                                    <div class="summary-main">
                                        <div class="summary-name">
                                            Pengiriman
                                        </div>

                                        <div class="summary-meta">
                                            {{ optional($order->shipping)->kurir ?? '-' }}

                                            @if(optional($order->shipping)->layanan)
                                                ({{ optional($order->shipping)->layanan }})
                                            @endif

                                            <br>
                                            No. Resi: {{ optional($order->shipping)->noresi ?? '-' }}
                                        </div>
                                    </div>

                                    <div class="summary-price">
                                        Rp {{ number_format(optional($order->shipping)->ongkir ?? 0, 0, ',', '.') }}
                                    </div>
                                </div>

                            </div>

                            <div class="total-summary">
                                <div class="total-row">
                                    <span>Subtotal Unit</span>
                                    <strong>Rp {{ number_format($totalHarga, 0, ',', '.') }}</strong>
                                </div>

                                <div class="total-row">
                                    <span>Ongkos Kirim</span>
                                    <strong>Rp {{ number_format(optional($order->shipping)->ongkir ?? 0, 0, ',', '.') }}</strong>
                                </div>

                                <div class="total-row grand">
                                    <span>Total Bayar</span>
                                    <strong>
                                        Rp {{ number_format($totalHarga + (optional($order->shipping)->ongkir ?? 0), 0, ',', '.') }}
                                    </strong>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="update-panel">
                    <div class="update-header">
                        <h6 class="section-title">
                            <i class="fas fa-pen-to-square"></i>
                            Update Pesanan
                        </h6>
                    </div>

                    <div class="update-body">
                        <div class="form-grid">
                            <div class="form-group">
                                <label>No. Resi</label>
                                <input type="text"
                                       name="noresi"
                                       value="{{ old('noresi', optional($order->shipping)->noresi) }}"
                                       class="form-control @error('noresi') is-invalid @enderror"
                                       placeholder="Masukkan nomor resi">

                                @error('noresi')
                                    <span class="invalid-feedback alert-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Status Pesanan</label>
                                <select name="status" class="form-control @error('status') is-invalid @enderror">
                                    <option value="">- Pilih Status Pesanan -</option>
                                    <option value="paid" {{ old('status', $order->status) == 'paid' ? 'selected' : '' }}>Proses</option>
                                    <option value="shipped" {{ old('status', $order->status) == 'shipped' ? 'selected' : '' }}>Diproses</option>
                                    <option value="completed" {{ old('status', $order->status) == 'completed' ? 'selected' : '' }}>Selesai</option>
                                    <option value="canceled" {{ old('status', $order->status) == 'canceled' ? 'selected' : '' }}>Batal</option>
                                </select>

                                @error('status')
                                    <span class="invalid-feedback alert-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="action-footer">
                            <a href="{{ route('backend.pesanan.index') }}" class="btn-action btn-back">
                                <i class="fas fa-arrow-left"></i>
                                Kembali
                            </a>

                            <button type="submit" class="btn-action btn-save">
                                <i class="fas fa-save"></i>
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </form>

</div>

@endsection