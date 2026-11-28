@extends('backend.v_layouts.app')

@section('content')
@php
    $periodeAktif = request('periode', '6m');

    $labels = $grafikLabels ?? [];
    $values = $grafikPenjualan ?? [];

    if (empty($labels)) {
        if ($periodeAktif == '1m') {
            for ($i = 29; $i >= 0; $i--) {
                $labels[] = \Carbon\Carbon::now()->subDays($i)->translatedFormat('d M');
            }
        } elseif ($periodeAktif == '1y') {
            for ($i = 11; $i >= 0; $i--) {
                $labels[] = \Carbon\Carbon::now()->subMonths($i)->translatedFormat('M Y');
            }
        } else {
            for ($i = 5; $i >= 0; $i--) {
                $labels[] = \Carbon\Carbon::now()->subMonths($i)->translatedFormat('M Y');
            }
        }
    }

    while (count($values) < count($labels)) {
        $values[] = 0;
    }

    $labels = array_values($labels);
    $values = array_values(array_map('floatval', $values));

    if ($periodeAktif == '1m') {
        $labels = array_slice($labels, -30);
        $values = array_slice($values, -30);
    } elseif ($periodeAktif == '1y') {
        $labels = array_slice($labels, -12);
        $values = array_slice($values, -12);
    } else {
        $labels = array_slice($labels, -6);
        $values = array_slice($values, -6);
    }

    $chartWidth = 1000;
    $chartHeight = 320;
    $leftPadding = 70;
    $rightPadding = 35;
    $topPadding = 32;
    $bottomPadding = 38;

    $usableWidth = $chartWidth - $leftPadding - $rightPadding;
    $usableHeight = $chartHeight - $topPadding - $bottomPadding;
    $baselineY = $chartHeight - $bottomPadding;

    $maxValue = max($values);

    if ($maxValue <= 0) {
        $maxValue = 1;
    }

    $points = [];
    $totalData = count($labels);

    for ($i = 0; $i < $totalData; $i++) {
        if ($totalData > 1) {
            $x = $leftPadding + ($i * ($usableWidth / ($totalData - 1)));
        } else {
            $x = $leftPadding + ($usableWidth / 2);
        }

        $y = $baselineY - (($values[$i] / $maxValue) * $usableHeight);

        $points[] = [
            'x' => round($x, 2),
            'y' => round($y, 2),
            'value' => $values[$i],
            'label' => $labels[$i],
        ];
    }

    $linePoints = '';
    foreach ($points as $point) {
        $linePoints .= $point['x'] . ',' . $point['y'] . ' ';
    }
    $linePoints = trim($linePoints);

    $areaPoints = '';
    if (!empty($points)) {
        $areaPoints .= $points[0]['x'] . ',' . $baselineY . ' ';
        foreach ($points as $point) {
            $areaPoints .= $point['x'] . ',' . $point['y'] . ' ';
        }
        $areaPoints .= $points[count($points) - 1]['x'] . ',' . $baselineY;
    }

    $gridLines = '';
    for ($i = 0; $i <= 4; $i++) {
        $y = $topPadding + (($usableHeight / 4) * $i);
        $gridLines .= '<line x1="' . $leftPadding . '" y1="' . $y . '" x2="' . ($chartWidth - $rightPadding) . '" y2="' . $y . '" stroke="rgba(255,255,255,0.08)" stroke-width="1"/>';
    }

    $verticalLines = '';
    foreach ($points as $point) {
        $verticalLines .= '<line x1="' . $point['x'] . '" y1="' . $topPadding . '" x2="' . $point['x'] . '" y2="' . $baselineY . '" stroke="rgba(255,255,255,0.04)" stroke-width="1"/>';
    }

    $yAxisLabels = '';
    for ($i = 0; $i <= 4; $i++) {
        $valueLabel = round($maxValue - (($maxValue / 4) * $i));
        $y = $topPadding + (($usableHeight / 4) * $i) + 4;

        $yAxisLabels .= '<text x="' . ($leftPadding - 14) . '" y="' . $y . '" text-anchor="end" font-size="12" font-weight="700" fill="#9ca3af">' . $valueLabel . '</text>';
    }

    $latestPoint = end($points);
@endphp

<style>
    :root {
        --red-main: #e11d2e;
        --red-dark: #be123c;
        --red-soft: rgba(225, 29, 46, 0.16);
        --black-main: #ffffff;
        --black-soft: #e5e7eb;
        --white-main: #16161c;
        --gray-line: rgba(255, 255, 255, 0.08);
        --gray-muted: #9ca3af;
        --gray-soft: #101014;
    }

    .page-title {
        font-size: 28px;
        font-weight: 900;
        color: #ffffff;
        margin-bottom: 8px;
        letter-spacing: -0.5px;
        line-height: 1.2;
    }

    .page-subtitle {
        font-size: 14px;
        color: #9ca3af;
        margin-bottom: 24px;
    }

    .section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin: 4px 0 14px 0;
        gap: 14px;
    }

    .section-title {
        font-size: 17px;
        font-weight: 900;
        color: #ffffff;
        position: relative;
        padding-left: 13px;
    }

    .section-title::before {
        content: '';
        position: absolute;
        left: 0;
        top: 4px;
        width: 4px;
        height: 17px;
        border-radius: 999px;
        background: var(--red-main);
    }

    .card-ui {
        background: #16161c;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 22px;
        box-shadow: 0 14px 34px rgba(0, 0, 0, 0.35);
    }

    .stats-row-top {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin: 0 0 34px 0;
    }

    .stats-row-top .stat-card {
        position: relative;
        min-height: 112px;
        height: auto;
        padding: 18px 20px;
        border-radius: 20px;
        background: #16161c;
        border: 1px solid rgba(255, 255, 255, 0.08);
        overflow: hidden;
        transition: 0.25s ease;
    }

    .stats-row-top .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 18px 38px rgba(225, 29, 46, 0.18);
        border-color: rgba(225, 29, 46, 0.45);
    }

    .stats-row-top .stat-card::after {
        content: '';
        position: absolute;
        top: -34px;
        right: -34px;
        width: 115px;
        height: 115px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.03);
    }

    .stats-row-top .stat-card.red-card::after {
        background: rgba(225, 29, 46, 0.14);
    }

    .stat-card-content {
        position: relative;
        z-index: 2;
        max-width: calc(100% - 54px);
    }

    .icon-wrap {
        position: absolute;
        top: 16px;
        right: 16px;
        width: 42px;
        height: 42px;
        min-width: 42px;
        border-radius: 14px;
        font-size: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.08);
        color: #f3f4f6;
        z-index: 2;
    }

    .red-card .icon-wrap {
        background: rgba(225, 29, 46, 0.16);
        border-color: rgba(225, 29, 46, 0.35);
        color: #ff4d5e;
    }

    .stat-label {
        font-size: 12.5px;
        line-height: 1.3;
        margin-bottom: 8px;
        color: #9ca3af;
        font-weight: 700;
    }

    .stat-value {
        font-size: 24px;
        line-height: 1.1;
        font-weight: 900;
        color: #ffffff;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-bottom: 6px;
    }

    .stat-desc {
        font-size: 11.5px;
        line-height: 1.35;
        color: #71717a;
        margin-top: 0;
    }

    .revenue-card .stat-value {
        font-size: 21px;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.9fr) minmax(270px, 0.85fr);
        gap: 18px;
        align-items: start;
    }

    .left-column,
    .right-column {
        display: flex;
        flex-direction: column;
        gap: 18px;
        min-width: 0;
    }

    .sales-chart-card,
    .table-card,
    .info-card {
        padding: 22px;
        border-radius: 22px;
    }

    .sales-chart-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 16px;
    }

    .sales-chart-title-row {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
    }

    .sales-chart-icon {
        width: 30px;
        height: 30px;
        border-radius: 10px;
        background: var(--red-main);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
    }

    .sales-chart-title {
        font-size: 15px;
        font-weight: 900;
        color: #ffffff;
    }

    .sales-chart-value {
        font-size: 25px;
        font-weight: 900;
        color: #ffffff;
        line-height: 1.1;
    }

    .sales-chart-growth {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 10px;
        border-radius: 999px;
        background: rgba(225, 29, 46, 0.16);
        border: 1px solid rgba(225, 29, 46, 0.35);
        color: #ff5b6b;
        font-size: 11px;
        font-weight: 800;
        margin-left: 8px;
    }

    .sales-chart-date {
        margin-top: 8px;
        font-size: 11.5px;
        color: #9ca3af;
        line-height: 1.4;
    }

    .chart-filter {
        display: flex;
        align-items: center;
        gap: 6px;
        background: #101014;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 14px;
        padding: 5px;
        max-width: 100%;
    }

    .chart-filter a {
        font-size: 11.5px;
        font-weight: 800;
        color: #9ca3af;
        padding: 7px 11px;
        border-radius: 10px;
        white-space: nowrap;
        text-decoration: none;
        transition: 0.2s ease;
    }

    .chart-filter a:hover {
        background: rgba(255, 255, 255, 0.06);
        color: #ffffff;
    }

    .chart-filter a.active {
        background: var(--red-main);
        color: #ffffff;
    }

    .chart-box {
        width: 100%;
        height: 260px;
        border-radius: 18px;
        background: linear-gradient(180deg, rgba(225, 29, 46, 0.10) 0%, #101014 100%);
        border: 1px solid rgba(255, 255, 255, 0.08);
        overflow: hidden;
    }

    .chart-svg {
        width: 100%;
        height: 100%;
        display: block;
    }

    .chart-months {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(45px, 1fr));
        gap: 8px;
        margin-top: 12px;
        padding: 0 10px;
    }

    .chart-months span {
        font-size: 11px;
        font-weight: 700;
        color: #9ca3af;
        text-align: center;
        white-space: nowrap;
    }

    .panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
    }

    .panel-title {
        font-size: 19px;
        font-weight: 900;
        color: #ffffff;
        margin-bottom: 6px;
        line-height: 1.25;
    }

    .panel-subtitle {
        font-size: 12.5px;
        color: #9ca3af;
        line-height: 1.5;
    }

    .btn-soft,
    .btn-soft-outline {
        border-radius: 13px;
        padding: 10px 14px;
        font-size: 12.5px;
        font-weight: 800;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: 0.2s ease;
        white-space: nowrap;
    }

    .btn-soft {
        background: var(--red-main);
        color: #ffffff;
        border: 1px solid var(--red-main);
    }

    .btn-soft:hover {
        background: var(--red-dark);
        border-color: var(--red-dark);
        color: #ffffff;
    }

    .btn-soft-outline {
        background: rgba(255, 255, 255, 0.05);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.14);
    }

    .btn-soft-outline:hover {
        background: var(--red-main);
        color: #ffffff;
        border-color: var(--red-main);
    }

    .table-wrap {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }

    .table-wrap::-webkit-scrollbar {
        display: none;
    }

    .table-modern {
        width: 100%;
        border-collapse: collapse;
        min-width: 720px;
    }

    .table-modern thead th {
        text-align: left;
        font-size: 12px;
        font-weight: 900;
        color: #9ca3af;
        background: #101014;
        padding: 14px 13px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        white-space: nowrap;
    }

    .table-modern thead th:first-child {
        border-top-left-radius: 14px;
        border-bottom-left-radius: 14px;
    }

    .table-modern thead th:last-child {
        border-top-right-radius: 14px;
        border-bottom-right-radius: 14px;
    }

    .table-modern tbody td {
        font-size: 13px;
        color: #e5e7eb;
        padding: 15px 13px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        vertical-align: middle;
    }

    .table-modern tbody tr:hover {
        background: rgba(255, 255, 255, 0.03);
    }

    .table-modern tbody tr:last-child td {
        border-bottom: none;
    }

    .trx-code {
        font-weight: 900;
        color: #ffffff;
    }

    .trx-customer {
        font-weight: 800;
        color: #ffffff;
    }

    .trx-motor {
        color: #9ca3af;
        font-weight: 600;
    }

    .trx-nominal {
        font-weight: 900;
        color: #ffffff;
        white-space: nowrap;
    }

    .badge-soft {
        padding: 7px 11px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
        display: inline-block;
        white-space: nowrap;
    }

    .badge-success {
        background: rgba(16, 185, 129, 0.16);
        color: #34d399;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }

    .badge-warning {
        background: rgba(245, 158, 11, 0.16);
        color: #fbbf24;
        border: 1px solid rgba(245, 158, 11, 0.3);
    }

    .badge-danger {
        background: rgba(225, 29, 46, 0.18);
        color: #ff5b6b;
        border: 1px solid rgba(225, 29, 46, 0.35);
    }

    .topsis-list {
        margin-top: 16px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .topsis-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px;
        border-radius: 15px;
        background: #101014;
        border: 1px solid rgba(255, 255, 255, 0.08);
    }

    .topsis-item:first-child {
        border-color: rgba(225, 29, 46, 0.42);
        background: linear-gradient(135deg, #16161c 0%, rgba(225, 29, 46, 0.14) 100%);
    }

    .topsis-left {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .rank-badge {
        width: 30px;
        height: 30px;
        min-width: 30px;
        border-radius: 10px;
        background: var(--red-main);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 900;
    }

    .topsis-name {
        font-size: 13px;
        font-weight: 900;
        color: #ffffff;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 160px;
    }

    .topsis-desc {
        font-size: 11px;
        color: #9ca3af;
        margin-top: 3px;
    }

    .topsis-score {
        font-size: 13px;
        font-weight: 900;
        color: #ff4d5e;
        white-space: nowrap;
    }

    .empty-topsis {
        margin-top: 16px;
        padding: 14px;
        border-radius: 16px;
        background: #101014;
        color: #9ca3af;
        font-size: 12.5px;
        line-height: 1.5;
        border: 1px solid rgba(255, 255, 255, 0.08);
    }

    .quick-actions {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-top: 16px;
    }

    @media (max-width: 1280px) {
        .stats-row-top {
            gap: 12px;
        }

        .stats-row-top .stat-card {
            padding: 14px 16px;
        }

        .stat-value {
            font-size: 21px;
        }

        .revenue-card .stat-value {
            font-size: 19px;
        }

        .dashboard-grid {
            grid-template-columns: minmax(0, 1.7fr) minmax(250px, 0.8fr);
            gap: 16px;
        }
    }

    @media (max-width: 1100px) {
        .stats-row-top {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .dashboard-grid {
            grid-template-columns: 1fr;
        }

        .right-column {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 768px) {
        .page-title {
            font-size: 24px;
        }

        .stats-row-top {
            grid-template-columns: 1fr;
            margin-bottom: 28px;
        }

        .stats-row-top .stat-card {
            min-height: 100px;
            padding: 16px 18px;
        }

        .sales-chart-top {
            flex-direction: column;
            align-items: flex-start;
        }

        .sales-chart-card,
        .table-card,
        .info-card {
            padding: 18px;
        }

        .chart-filter {
            width: 100%;
            overflow-x: auto;
        }

        .chart-filter a {
            flex: 0 0 auto;
        }

        .chart-box {
            height: 230px;
        }

        .right-column {
            display: flex;
        }

        .panel-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .panel-header .btn-soft-outline {
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .chart-box {
            height: 215px;
        }

        .topsis-item {
            align-items: flex-start;
            flex-direction: column;
        }

        .topsis-name {
            max-width: 100%;
        }
    }
</style>

<div class="page-title">Dashboard SIMORA</div>
<div class="page-subtitle">Pantau antrean review iklan, laporan pengguna, pesanan, unit tersedia, dan kinerja showroom secara langsung.</div>

<div class="section-header">
    <div class="section-title">Ringkasan Operasional</div>
</div>

<div class="stats-row-top">
    <a href="{{ route('backend.review.index') }}" class="card-ui stat-card {{ ($iklanMenungguReview ?? 0) > 0 ? 'red-card' : '' }}" style="text-decoration:none;color:inherit;display:block;">
        <div class="stat-card-content">
            <div class="stat-label">Iklan Menunggu Review</div>
            <div class="stat-value">{{ $iklanMenungguReview ?? 0 }} Unit</div>
            <div class="stat-desc">Perlu persetujuan atau penolakan admin</div>
        </div>
        <div class="icon-wrap">
            <i class="fas fa-clipboard-check"></i>
        </div>
    </a>

    <a href="{{ route('backend.laporan_pengguna.index') }}" class="card-ui stat-card {{ ($laporanMasuk ?? 0) > 0 ? 'red-card' : '' }}" style="text-decoration:none;color:inherit;display:block;">
        <div class="stat-card-content">
            <div class="stat-label">Laporan Pengguna Masuk</div>
            <div class="stat-value">{{ $laporanMasuk ?? 0 }} Laporan</div>
            <div class="stat-desc">Status baru &amp; sedang diproses</div>
        </div>
        <div class="icon-wrap">
            <i class="fas fa-flag"></i>
        </div>
    </a>

    <a href="{{ route('backend.pesanan.index') }}" class="card-ui stat-card" style="text-decoration:none;color:inherit;display:block;">
        <div class="stat-card-content">
            <div class="stat-label">Pesanan Bulan Ini</div>
            <div class="stat-value">{{ $totalTransaksiBulanIni ?? 0 }}</div>
            <div class="stat-desc">Omzet: Rp {{ number_format($pendapatanBulanIni ?? 0, 0, ',', '.') }}</div>
        </div>
        <div class="icon-wrap">
            <i class="fas fa-receipt"></i>
        </div>
    </a>

    <a href="{{ route('backend.produk.index') }}" class="card-ui stat-card" style="text-decoration:none;color:inherit;display:block;">
        <div class="stat-card-content">
            <div class="stat-label">Unit Tersedia (Tayang)</div>
            <div class="stat-value">{{ $totalMotorTersedia ?? 0 }} Unit</div>
            <div class="stat-desc">Terjual bulan ini: {{ $motorTerjualBulanIni ?? 0 }} unit</div>
        </div>
        <div class="icon-wrap">
            <i class="fas fa-motorcycle"></i>
        </div>
    </a>
</div>

<div class="section-header">
    <div class="section-title">Tren Penjualan</div>
</div>

<div class="dashboard-grid">
    <div class="left-column">

        <div class="card-ui sales-chart-card">
            <div class="sales-chart-top">
                <div>
                    <div class="sales-chart-title-row">
                        <div class="sales-chart-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="sales-chart-title">Penjualan Motor</div>
                    </div>

                    <div>
                        <span class="sales-chart-value">{{ $motorTerjualBulanIni ?? 0 }} Unit</span>
                        <span class="sales-chart-growth">
                            <i class="fas fa-arrow-up"></i> Bulan ini
                        </span>
                    </div>

                    <div class="sales-chart-date">
                        {{ \Carbon\Carbon::now()->translatedFormat('d M Y') }} · Data transaksi berhasil
                    </div>
                </div>

                <div class="chart-filter">
                    <a href="{{ request()->fullUrlWithQuery(['periode' => '1m']) }}" class="{{ $periodeAktif == '1m' ? 'active' : '' }}">
                        1 Bulan
                    </a>

                    <a href="{{ request()->fullUrlWithQuery(['periode' => '6m']) }}" class="{{ $periodeAktif == '6m' ? 'active' : '' }}">
                        6 Bulan
                    </a>

                    <a href="{{ request()->fullUrlWithQuery(['periode' => '1y']) }}" class="{{ $periodeAktif == '1y' ? 'active' : '' }}">
                        1 Tahun
                    </a>
                </div>
            </div>

            <div class="chart-box">
                <svg class="chart-svg" viewBox="0 0 1000 320" preserveAspectRatio="none">
                    <defs>
                        <linearGradient id="chartArea" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#dc2626" stop-opacity="0.28"/>
                            <stop offset="100%" stop-color="#dc2626" stop-opacity="0"/>
                        </linearGradient>
                    </defs>

                    {!! $yAxisLabels !!}
                    {!! $gridLines !!}
                    {!! $verticalLines !!}

                    @if (!empty($areaPoints))
                        <polygon points="{{ $areaPoints }}" fill="url(#chartArea)"></polygon>
                    @endif

                    @if (!empty($linePoints))
                        <polyline
                            points="{{ $linePoints }}"
                            fill="none"
                            stroke="#dc2626"
                            stroke-width="5"
                            stroke-linecap="round"
                            stroke-linejoin="round">
                        </polyline>
                    @endif

                    @foreach ($points as $point)
                        @if ($point['value'] > 0)
                            <circle
                                cx="{{ $point['x'] }}"
                                cy="{{ $point['y'] }}"
                                r="5"
                                fill="#dc2626"
                                stroke="#ffffff"
                                stroke-width="3">
                            </circle>
                        @endif
                    @endforeach

                    @if (!empty($latestPoint))
                        <circle
                            cx="{{ $latestPoint['x'] }}"
                            cy="{{ $latestPoint['y'] }}"
                            r="7"
                            fill="#ffffff"
                            stroke="#e11d2e"
                            stroke-width="4">
                        </circle>
                    @endif
                </svg>
            </div>

            <div class="chart-months">
                @foreach ($labels as $index => $label)
                    @if ($periodeAktif == '1m')
                        @if ($index % 5 == 0 || $index == count($labels) - 1)
                            <span>{{ $label }}</span>
                        @else
                            <span></span>
                        @endif
                    @else
                        <span>{{ $label }}</span>
                    @endif
                @endforeach
            </div>
        </div>

        <div class="card-ui table-card">
            <div class="panel-header">
                <div>
                    <div class="panel-title">Transaksi Terbaru</div>
                    <div class="panel-subtitle">Daftar transaksi terbaru pada showroom</div>
                </div>

                <a href="{{ route('backend.pesanan.index') }}" class="btn-soft-outline">
                    <i class="fas fa-eye"></i> Lihat Seluruh Transaksi
                </a>
            </div>

            <div class="table-wrap">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>No. Transaksi</th>
                            <th>Customer</th>
                            <th>Motor</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Nominal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse (($transaksiTerbaru ?? []) as $order)
                            <tr>
                                <td>
                                    <span class="trx-code">
                                        #{{ $order->id_order ?? $order->id ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="trx-customer">
                                        {{ $order->customer->user->nama ?? $order->customer->nama ?? $order->id_customer ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="trx-motor">
                                        {{ $order->nama_motor ?? $order->produk->nama_produk ?? $order->produk->nama_motor ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    {{ $order->created_at ? \Carbon\Carbon::parse($order->created_at)->translatedFormat('d M Y') : '-' }}
                                </td>

                                <td>
                                    @if (in_array($order->status, ['paid', 'completed', 'selesai']))
                                        <span class="badge-soft badge-success">Selesai</span>
                                    @elseif ($order->status == 'pending')
                                        <span class="badge-soft badge-warning">Diproses</span>
                                    @elseif ($order->status == 'shipped')
                                        <span class="badge-soft badge-warning">Dikirim</span>
                                    @elseif (in_array($order->status, ['canceled', 'cancelled', 'batal']))
                                        <span class="badge-soft badge-danger">Batal</span>
                                    @else
                                        <span class="badge-soft badge-warning">{{ ucfirst($order->status ?? '-') }}</span>
                                    @endif
                                </td>

                                <td>
                                    <span class="trx-nominal">
                                        Rp {{ number_format($order->total ?? $order->total_harga ?? 0, 0, ',', '.') }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align:center; color:#8b96ad; padding:22px;">
                                    Belum ada transaksi terbaru
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <div class="right-column">

        <div class="card-ui info-card">
            <div class="panel-title">Hasil Analisis TOPSIS</div>
            <div class="panel-subtitle">Top 5 motor terbaik berdasarkan nilai preferensi</div>

            <div class="topsis-list">
                @forelse (collect($hasilTopsis ?? [])->take(5) as $index => $item)
                    <div class="topsis-item">
                        <div class="topsis-left">
                            <div class="rank-badge">#{{ $index + 1 }}</div>

                            <div>
                                <div class="topsis-name">
                                    {{ data_get($item, 'nama_motor', data_get($item, 'nama_produk', '-')) }}
                                </div>

                                <div class="topsis-desc">
                                    {{ data_get($item, 'merk', '-') }} · {{ data_get($item, 'tahun', '-') }}
                                </div>
                            </div>
                        </div>

                        <div class="topsis-score">
                            {{ number_format(data_get($item, 'nilai_preferensi', data_get($item, 'nilai', 0)), 3) }}
                        </div>
                    </div>
                @empty
                    <div class="empty-topsis">
                        Belum ada hasil analisis TOPSIS yang dapat ditampilkan.
                    </div>
                @endforelse
            </div>

            <div style="margin-top:16px;">
                <a href="{{ route('backend.topsis.index') }}" class="btn-soft">
                    <i class="fas fa-chart-line"></i> Lihat Detail TOPSIS
                </a>
            </div>
        </div>

        <div class="card-ui info-card">
            <div class="panel-title">Aksi Cepat</div>
            <div class="panel-subtitle">Shortcut pengelolaan data showroom</div>

            <div class="quick-actions">
                <a href="{{ route('backend.produk.index') }}" class="btn-soft">
                    <i class="fas fa-plus"></i> Kelola Data Motor
                </a>

                <a href="{{ route('backend.pesanan.index') }}" class="btn-soft-outline">
                    <i class="fas fa-cart-shopping"></i> Lihat Transaksi
                </a>

                <a href="{{ route('backend.topsis.index') }}" class="btn-soft-outline">
                    <i class="fas fa-chart-line"></i> Analisis TOPSIS
                </a>
            </div>
        </div>

    </div>
</div>
@endsection