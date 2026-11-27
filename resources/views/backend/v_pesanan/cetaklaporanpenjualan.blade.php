<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Penjualan</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #222;
            margin: 0;
            padding: 24px;
            background: #ffffff;
            font-size: 12px;
        }

        .print-wrapper {
            width: 100%;
        }

        .kop {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 3px solid #d71920;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 54px;
            height: 54px;
            border-radius: 14px;
            background: #d71920;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: bold;
        }

        .brand-text h2 {
            margin: 0;
            font-size: 22px;
            letter-spacing: 0.5px;
            color: #111;
        }

        .brand-text p {
            margin: 4px 0 0;
            color: #777;
            font-size: 12px;
        }

        .doc-info {
            text-align: right;
            color: #555;
            font-size: 11px;
            line-height: 1.6;
        }

        .title-box {
            text-align: center;
            margin: 20px 0 18px;
        }

        .title-box h3 {
            margin: 0;
            font-size: 20px;
            text-transform: uppercase;
            color: #111;
            letter-spacing: 0.6px;
        }

        .title-box p {
            margin: 7px 0 0;
            font-size: 12px;
            color: #666;
        }

        .periode-box {
            border: 1px solid #eeeeee;
            background: #fafafa;
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 16px;
            display: flex;
            justify-content: space-between;
            gap: 16px;
        }

        .periode-item {
            font-size: 12px;
            color: #555;
        }

        .periode-item strong {
            display: block;
            color: #111;
            font-size: 13px;
            margin-top: 3px;
        }

        .summary-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 18px;
        }

        .summary-card {
            border: 1px solid #eeeeee;
            border-radius: 10px;
            padding: 12px 14px;
            background: #ffffff;
        }

        .summary-card span {
            display: block;
            color: #777;
            font-size: 11px;
            margin-bottom: 6px;
        }

        .summary-card strong {
            display: block;
            color: #111;
            font-size: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        table thead th {
            background: #d71920;
            color: #ffffff;
            border: 1px solid #d71920;
            padding: 9px 8px;
            font-size: 11px;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        table tbody td {
            border: 1px solid #dddddd;
            padding: 8px;
            font-size: 11.5px;
            vertical-align: top;
        }

        table tbody tr:nth-child(even) {
            background: #fafafa;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .nowrap {
            white-space: nowrap;
        }

        .order-code {
            font-weight: bold;
            color: #111;
        }

        .customer {
            color: #444;
            word-break: break-word;
        }

        .motor {
            color: #222;
            line-height: 1.4;
        }

        .qty {
            font-weight: bold;
            color: #d71920;
        }

        .price {
            font-weight: bold;
            color: #111;
            white-space: nowrap;
        }

        .empty-row td {
            padding: 18px;
            text-align: center;
            color: #777;
            background: #ffffff;
        }

        .total-box {
            margin-top: 18px;
            display: flex;
            justify-content: flex-end;
        }

        .total-table {
            width: 330px;
            border-collapse: collapse;
        }

        .total-table td {
            border: 1px solid #dddddd;
            padding: 10px 12px;
            font-size: 13px;
        }

        .total-table .label {
            background: #fafafa;
            font-weight: bold;
            color: #333;
        }

        .total-table .value {
            background: #d71920;
            color: #ffffff;
            font-weight: bold;
            text-align: right;
            font-size: 14px;
        }

        .signature-row {
            margin-top: 38px;
            display: flex;
            justify-content: flex-end;
        }

        .signature-box {
            width: 230px;
            text-align: center;
            font-size: 12px;
            color: #333;
        }

        .signature-space {
            height: 58px;
        }

        .signature-name {
            border-top: 1px solid #222;
            padding-top: 6px;
            font-weight: bold;
        }

        .print-note {
            margin-top: 18px;
            color: #888;
            font-size: 10.5px;
            text-align: center;
        }

        @media print {
            @page {
                size: A4 landscape;
                margin: 12mm;
            }

            body {
                padding: 0;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .print-wrapper {
                width: 100%;
            }

            table thead th {
                background: #d71920 !important;
                color: #ffffff !important;
            }

            .total-table .value {
                background: #d71920 !important;
                color: #ffffff !important;
            }
        }
    </style>
</head>

<body onload="window.print()">

    @php
        $totalTransaksi = $orders->count();

        $jumlahMotorTerjual = $orders->sum(function ($order) {
            return $order->orderItems->sum('quantity');
        });
    @endphp

    <div class="print-wrapper">

        <div class="kop">
            <div class="brand">
                <div class="brand-logo">
                    MM
                </div>

                <div class="brand-text">
                    <h2>SIMORA</h2>
                    <p>Laporan resmi transaksi penjualan motor</p>
                </div>
            </div>

            <div class="doc-info">
                <div><strong>Dokumen:</strong> Laporan Penjualan</div>
                <div><strong>Dicetak:</strong> {{ now()->format('d M Y H:i') }} WIB</div>
            </div>
        </div>

        <div class="title-box">
            <h3>Laporan Penjualan</h3>

            <p>
                Rekap transaksi penjualan motor yang telah selesai
            </p>
        </div>

        <div class="periode-box">
            <div class="periode-item">
                Periode Laporan
                <strong>
                    @if($tanggalAwal && $tanggalAkhir)
                        {{ \Carbon\Carbon::parse($tanggalAwal)->format('d M Y') }}
                        -
                        {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d M Y') }}
                    @else
                        Semua Periode
                    @endif
                </strong>
            </div>

            <div class="periode-item">
                Status Transaksi
                <strong>Selesai</strong>
            </div>
        </div>

        <div class="summary-row">
            <div class="summary-card">
                <span>Total Transaksi</span>
                <strong>{{ $totalTransaksi }}</strong>
            </div>

            <div class="summary-card">
                <span>Jumlah Motor Terjual</span>
                <strong>{{ $jumlahMotorTerjual }}</strong>
            </div>

            <div class="summary-card">
                <span>Total Pendapatan</span>
                <strong>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</strong>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 45px;">No</th>
                    <th style="width: 90px;">Tanggal</th>
                    <th style="width: 110px;">ID Order</th>
                    <th>Pelanggan</th>
                    <th>Motor</th>
                    <th style="width: 70px;">Qty</th>
                    <th style="width: 140px;">Total</th>
                </tr>
            </thead>

            <tbody>
                @forelse($orders as $row)

                    @php
                        $namaMotor = $row->orderItems
                            ->pluck('produk.nama_motor')
                            ->filter()
                            ->implode(', ');

                        $jumlahMotor = $row->orderItems->sum('quantity');
                    @endphp

                    <tr>
                        <td class="text-center">
                            {{ $loop->iteration }}
                        </td>

                        <td class="text-center nowrap">
                            {{ $row->created_at->format('d/m/Y') }}
                        </td>

                        <td class="text-center">
                            <span class="order-code">
                                #{{ $row->id_order }}
                            </span>
                        </td>

                        <td class="customer">
                            {{ $row->user->email ?? '-' }}
                        </td>

                        <td class="motor">
                            {{ $namaMotor ?: '-' }}
                        </td>

                        <td class="text-center">
                            <span class="qty">
                                {{ $jumlahMotor }}
                            </span>
                        </td>

                        <td class="text-right">
                            <span class="price">
                                Rp {{ number_format($row->total, 0, ',', '.') }}
                            </span>
                        </td>
                    </tr>

                @empty

                    <tr class="empty-row">
                        <td colspan="7">
                            Belum ada data penjualan selesai untuk ditampilkan.
                        </td>
                    </tr>

                @endforelse
            </tbody>
        </table>

        <div class="total-box">
            <table class="total-table">
                <tr>
                    <td class="label">Total Pendapatan</td>
                    <td class="value">
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </td>
                </tr>
            </table>
        </div>

        <div class="signature-row">
            <div class="signature-box">
                <div>Mengetahui,</div>
                <div class="signature-space"></div>
                <div class="signature-name">Admin SIMORA</div>
            </div>
        </div>

        <div class="print-note">
            Laporan ini dicetak otomatis dari sistem SIMORA.
        </div>

    </div>

</body>
</html>