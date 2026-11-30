<!DOCTYPE html> 
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $subJudul }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 13px;
            color: #2d4a3e;
            background: linear-gradient(135deg, #f8fbf9 0%, #e8f5e8 100%);
            padding: 20px;
            line-height: 1.4;
        }

        .no-print {
            text-align: right;
            margin-bottom: 20px;
        }
        .no-print button {
            background-color: #4a7c59;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0,0,0,0.15);
        }
        @media print {
            .no-print {
                display: none !important;
            }
        }

        .report-container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-radius: 15px;
            overflow: hidden;
        }

        .header-section {
            background: linear-gradient(135deg, #4a7c59 0%, #6b9b7c 100%);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .header-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.1'%3E%3Cpath d='M30 30c0-11.046-8.954-20-20-20s-20 8.954-20 20 8.954 20 20 20 20-8.954 20-20zm0 0c0 11.046 8.954 20 20 20s20-8.954 20-20-8.954-20-20-20-20 8.954-20 20z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
            animation: float 20s linear infinite;
        }

        @keyframes float {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }

        .header-content {
            position: relative;
            z-index: 2;
        }

        .header-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .header-subtitle {
            font-size: 16px;
            opacity: 0.9;
            font-weight: 300;
        }

        .info-section {
            background: #f8fbf9;
            padding: 25px 30px;
            border: 2px solid #e1f2e1;
            margin: 0;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            align-items: center;
        }

        .info-item {
            display: flex;
            align-items: center;
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-left: 4px solid #6b9b7c;
        }

        .info-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #6b9b7c, #4a7c59);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: white;
            font-weight: bold;
            font-size: 18px;
        }

        .info-text {
            flex: 1;
        }

        .info-label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }

        .info-value {
            font-size: 16px;
            font-weight: 600;
            color: #2d4a3e;
        }

        .table-container {
            padding: 30px;
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            table-layout: fixed;
        }
        
        .data-table th:nth-child(1) { width: 4%; }   /* No */
        .data-table th:nth-child(2) { width: 8%; }   /* ID Order */
        .data-table th:nth-child(3) { width: 8%; }   /* Tanggal */
        .data-table th:nth-child(4) { width: 12%; }  /* Pelanggan */
        .data-table th:nth-child(5) { width: 10%; }  /* Kontak */
        .data-table th:nth-child(6) { width: 15%; }  /* Alamat */
        .data-table th:nth-child(7) { width: 15%; }  /* Produk */
        .data-table th:nth-child(8) { width: 10%; }  /* Pengiriman */
        .data-table th:nth-child(9) { width: 8%; }   /* Status */
        .data-table th:nth-child(10) { width: 8%; }  /* Pembayaran */
        .data-table th:nth-child(11) { width: 10%; } /* Total */

        .data-table thead {
            background: linear-gradient(135deg, #6b9b7c 0%, #5a8a6b 100%);
        }

        .data-table th {
            padding: 18px 12px;
            text-align: left;
            font-weight: 600;
            color: white;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
            position: relative;
        }

        .data-table th:not(:last-child)::after {
            content: '';
            position: absolute;
            right: 0;
            top: 20%;
            height: 60%;
            width: 1px;
            background: rgba(255,255,255,0.2);
        }

        .data-table tbody tr {
            transition: all 0.2s ease;
            border-bottom: 1px solid #f0f5f0;
        }

        .data-table tbody tr:hover {
            background: linear-gradient(90deg, #f8fbf9 0%, #ffffff 100%);
            transform: translateX(3px);
            box-shadow: 0 2px 8px rgba(107, 155, 124, 0.1);
        }

        .data-table tbody tr:nth-child(even) {
            background: #fafcfa;
        }

        .data-table tbody tr:nth-child(even):hover {
            background: linear-gradient(90deg, #f5f9f5 0%, #ffffff 100%);
        }

        .data-table td {
            padding: 15px 12px;
            border: none;
            font-size: 13px;
            vertical-align: top;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .data-table .row-number {
            background: linear-gradient(135deg, #6b9b7c, #5a8a6b);
            color: white;
            text-align: center;
            font-weight: 600;
            border-radius: 20px;
            padding: 5px 10px;
            display: inline-block;
            min-width: 30px;
        }

        .order-id {
            font-family: 'Courier New', monospace;
            background: #e8f5e8;
            padding: 4px 8px;
            border-radius: 6px;
            font-weight: 600;
            color: #4a7c59;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-block;
        }

        .status-selesai { background: #d4edda; color: #155724; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-proses { background: #cce7ff; color: #004085; }
        .status-batal { background: #f8d7da; color: #721c24; }

        .price {
            font-weight: 700;
            color: #4a7c59;
            font-size: 14px;
        }

        .products-list {
            max-width: 100%;
            font-size: 12px;
            line-height: 1.3;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .shipping-info {
            font-size: 12px;
            color: #666;
        }

        /* Payment Method Styling */
        .payment-method {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            text-align: center;
            min-width: 60px;
            white-space: nowrap;
        }

        .payment-cash { 
            background: #e8f4f8; 
            color: #0c4a6e; 
            border: 1px solid #b3e5fc;
        }
        
        .payment-transfer { 
            background: #f0f9f4; 
            color: #166534; 
            border: 1px solid #86efac;
        }
        
        .payment-qris { 
            background: #fef3c7; 
            color: #92400e; 
            border: 1px solid #fbbf24;
        }
        
        .payment-gopay { 
            background: #ecfdf5; 
            color: #065f46; 
            border: 1px solid #34d399;
        }
        
        .payment-ovo { 
            background: #ede9fe; 
            color: #6b21a8; 
            border: 1px solid #a78bfa;
        }
        
        .payment-dana { 
            background: #dbeafe; 
            color: #1e40af; 
            border: 1px solid #60a5fa;
        }
        
        .payment-default { 
            background: #f3f4f6; 
            color: #374151; 
            border: 1px solid #d1d5db;
        }

        .footer-section {
            background: linear-gradient(135deg, #f8fbf9 0%, #e8f5e8 100%);
            padding: 25px 30px;
            border-top: 2px solid #e1f2e1;
        }

        .total-summary {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 20px;
        }

        .total-card {
            background: white;
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border: 2px solid #6b9b7c;
            text-align: center;
            min-width: 250px;
        }

        .total-label {
            font-size: 14px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .total-amount {
            font-size: 24px;
            font-weight: 700;
            color: #4a7c59;
            text-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }

        .plant-decoration {
            position: absolute;
            top: 10px;
            right: 20px;
            font-size: 24px;
            opacity: 0.7;
        }

        @media print {
            @page {
                size: A4 landscape;
                margin: 0.5in;
            }
            
            body {
                background: white !important;
                padding: 0 !important;
                margin: 0 !important;
                font-size: 11px !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .report-container {
                box-shadow: none !important;
                border-radius: 0 !important;
                margin: 0 !important;
                max-width: none !important;
                width: 100% !important;
            }
            
            .header-section {
                padding: 15px !important;
                page-break-inside: avoid;
            }
            
            .header-title {
                font-size: 20px !important;
                margin-bottom: 5px !important;
            }
            
            .header-subtitle {
                font-size: 14px !important;
            }
            
            .info-section {
                padding: 15px !important;
                page-break-inside: avoid;
            }
            
            .info-item {
                padding: 8px !important;
            }
            
            .info-icon {
                width: 30px !important;
                height: 30px !important;
                font-size: 14px !important;
                margin-right: 10px !important;
            }
            
            .info-value {
                font-size: 12px !important;
            }
            
            .table-container {
                padding: 10px !important;
                overflow: visible !important;
            }
            
            .data-table {
                font-size: 10px !important;
                page-break-inside: auto;
            }
            
            .data-table th {
                padding: 8px 4px !important;
                font-size: 9px !important;
                background: #6b9b7c !important;
                color: white !important;
            }
            
            .data-table td {
                padding: 8px 4px !important;
                font-size: 9px !important;
                border: 1px solid #ddd !important;
                word-wrap: break-word;
                max-width: 100px;
            }
            
            .data-table tbody tr {
                page-break-inside: avoid;
                background: white !important;
            }
            
            .data-table tbody tr:hover {
                transform: none !important;
                box-shadow: none !important;
                background: white !important;
            }
            
            .data-table tbody tr:nth-child(even) {
                background: #f9f9f9 !important;
            }
            
            .row-number {
                padding: 2px 6px !important;
                font-size: 9px !important;
            }
            
            .order-id {
                padding: 2px 4px !important;
                font-size: 9px !important;
            }
            
            .status-badge {
                padding: 2px 6px !important;
                font-size: 8px !important;
            }
            
            .payment-method {
                padding: 2px 6px !important;
                font-size: 8px !important;
                min-width: 40px !important;
            }
            
            .price {
                font-size: 10px !important;
            }
            
            .products-list {
                max-width: 120px !important;
                font-size: 8px !important;
                line-height: 1.2 !important;
            }
            
            .shipping-info {
                font-size: 8px !important;
            }
            
            .footer-section {
                padding: 15px !important;
                page-break-inside: avoid;
            }
            
            .total-card {
                padding: 10px 15px !important;
                min-width: 180px !important;
            }
            
            .total-label {
                font-size: 11px !important;
                margin-bottom: 5px !important;
            }
            
            .total-amount {
                font-size: 18px !important;
            }
            
            .header-section::before {
                animation: none !important;
                display: none !important;
            }
            
            .plant-decoration {
                display: none !important;
            }
            
            /* Ensure table fits on page */
            .data-table th:nth-child(6),
            .data-table td:nth-child(6) {
                max-width: 80px !important;
                font-size: 8px !important;
            }
            
            .data-table th:nth-child(7),
            .data-table td:nth-child(7) {
                max-width: 90px !important;
                font-size: 8px !important;
            }
        }

        @media (max-width: 768px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .table-container {
                padding: 15px;
            }
            
            .data-table th,
            .data-table td {
                padding: 10px 8px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">🖨 Cetak Laporan</button>
    </div>
    <div class="report-container">
        <!-- Header Section -->
        <div class="header-section">
            <div class="header-content">
                <div class="plant-decoration">🌿</div>
                <h1 class="header-title">{{ $judul }} Penjualan</h1>
                <p class="header-subtitle">Merdeka Flower</p>
            </div>
        </div>

        <!-- Info Section -->
        <div class="info-section">
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-icon">📅</div>
                    <div class="info-text">
                        <div class="info-label">Periode Laporan</div>
                        <div class="info-value">{{ $tanggalAwal }} s/d {{ $tanggalAkhir }}</div>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">📊</div>
                    <div class="info-text">
                        <div class="info-label">Total Transaksi</div>
                        <div class="info-value">{{ count($order) }} Order</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table Section -->
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Order</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Kontak</th>
                        <th>Alamat</th>
                        <th>Produk</th>
                        <th>Pengiriman</th>
                        <th>Status</th>
                        <th>Pembayaran</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order as $row)
                        <tr>
                            <td>
                                <span class="row-number">{{ $loop->iteration }}</span>
                            </td>
                            <td>
                                <span class="order-id">{{ $row->id_order }}</span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($row->created_at)->format('d-m-Y') }}</td>
                            <td>{{ $row->shipping->nama_penerima ?? '-' }}</td>
                            <td>{{ $row->shipping->no_hp ?? '-' }}</td>
                            <td>{{ strip_tags($row->shipping->alamat ?? '-') }}</td>
                            <td>
                                <div class="products-list">
                                    @php
                                        $produkList = $row->orderItems->map(function ($item) {
                                            return $item->produk->nama_produk . ' (x' . $item->quantity . ')';
                                        })->implode(', ');
                                    @endphp
                                    {{ $produkList }}
                                </div>
                            </td>
                            <td>
                                <div class="shipping-info">
                                    {{ $row->shipping->kurir ?? '-' }}<br>
                                    <small>{{ $row->shipping->layanan ?? '-' }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="status-badge status-{{ strtolower($row->status) }}">
                                    {{ ucfirst($row->status) }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $paymentMethod = strtolower($row->payment->metode ?? 'default');
                                    $paymentClass = 'payment-' . str_replace(' ', '', $paymentMethod);
                                @endphp
                                <span class="payment-method {{ $paymentClass }}">
                                    {{ ucfirst($row->payment->metode ?? '-') }}
                                </span>
                            </td>
                            <td>
                                <span class="price">Rp {{ number_format($row->total, 0, ',', '.') }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Footer Section -->
        <div class="footer-section">
            <div class="total-summary">
                <div class="total-card">
                    <div class="total-label">Total Pendapatan</div>
                    <div class="total-amount">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.onload = function() {
            // Menunda print untuk memastikan CSS sudah dimuat
            setTimeout(function() {
                window.print();
            }, 500);
        }
    </script>

</body>
</html>