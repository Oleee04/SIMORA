@extends('backend.v_layouts.app')

@section('content')
<div class="adm-header">
    <div>
        <h3 class="adm-title">Statistik Marketplace SIMORA</h3>
        <p class="adm-subtitle">Seluruh metrik dihitung secara real-time dari data transaksi, unit motor, dan saldo showroom di database.</p>
    </div>
    <a href="{{ route('backend.laporan.penjualan') }}" class="btn btn-danger fw-bold">
        <i class="fas fa-print me-1"></i> Laporan Penjualan Detail
    </a>
</div>

{{-- Ringkasan Utama --}}
<div class="adm-kpi-grid">
    <div class="adm-kpi">
        <div class="adm-kpi-top">
            <span class="adm-kpi-label">Showroom Terverifikasi</span>
            <div class="adm-kpi-icon crimson"><i class="fas fa-store"></i></div>
        </div>
        <div class="adm-kpi-value">{{ $showroomVerified }}</div>
        <div class="adm-kpi-meta" style="color:#ff6b78;">{{ $showroomPending }} menunggu verifikasi</div>
    </div>

    <div class="adm-kpi">
        <div class="adm-kpi-top">
            <span class="adm-kpi-label">Customer Terdaftar</span>
            <div class="adm-kpi-icon"><i class="fas fa-users"></i></div>
        </div>
        <div class="adm-kpi-value">{{ $totalCustomer }}</div>
        <div class="adm-kpi-meta">Admin aktif: {{ $totalAdminAktif }}</div>
    </div>

    <div class="adm-kpi">
        <div class="adm-kpi-top">
            <span class="adm-kpi-label">Dana Escrow Ditahan</span>
            <div class="adm-kpi-icon"><i class="fas fa-shield-halved"></i></div>
        </div>
        <div class="adm-kpi-value" style="font-size:20px;color:#fbbf24;">Rp {{ number_format($totalSaldoDitahan, 0, ',', '.') }}</div>
        <div class="adm-kpi-meta">Siap cair: Rp {{ number_format($totalSaldoTersedia, 0, ',', '.') }}</div>
    </div>

    <div class="adm-kpi">
        <div class="adm-kpi-top">
            <span class="adm-kpi-label">Total Omzet Selesai</span>
            <div class="adm-kpi-icon crimson"><i class="fas fa-chart-line"></i></div>
        </div>
        <div class="adm-kpi-value" style="font-size:20px;color:#34d399;">Rp {{ number_format($totalOmzetSelesai, 0, ',', '.') }}</div>
        <div class="adm-kpi-meta">Komisi aktif: {{ $komisiPersen }}% (Rp {{ number_format($totalKomisi, 0, ',', '.') }})</div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="adm-card h-100">
            <div class="adm-card-head">
                <h5 class="adm-card-title">Status Iklan Unit Motor</h5>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th class="ps-3">Status Iklan</th><th class="text-end pe-3">Jumlah Unit</th></tr></thead>
                    <tbody>
                        @foreach (\App\Models\Produk::STATUS_IKLAN_LIST as $st)
                            <tr>
                                <td class="ps-3">{{ $st }}</td>
                                <td class="text-end pe-3 fw-bold text-white">{{ $produkByStatus[$st] ?? 0 }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="adm-card h-100">
            <div class="adm-card-head">
                <h5 class="adm-card-title">Status Transaksi Marketplace</h5>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th class="ps-3">Status Transaksi</th><th class="text-end pe-3">Jumlah Order</th></tr></thead>
                    <tbody>
                        @foreach (\App\Models\Order::STATUS_TRANSAKSI_LIST as $stTrx)
                            <tr>
                                <td class="ps-3">{{ $stTrx }}</td>
                                <td class="text-end pe-3 fw-bold text-white">{{ $orderByStatus[$stTrx] ?? 0 }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 mt-3">
        <div class="adm-card">
            <div class="adm-card-head">
                <h5 class="adm-card-title">Performa Showroom (Data Riil)</h5>
                <span class="adm-pill neutral">{{ $showroomStats->count() }} showroom</span>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">Showroom</th>
                            <th>Verifikasi</th>
                            <th class="text-end">Unit Tayang</th>
                            <th class="text-end">Unit Terjual</th>
                            <th class="text-end pe-3">Saldo Tersedia</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($showroomStats as $s)
                            <tr>
                                <td class="ps-3 fw-bold text-white">{{ $s->nama }} <span class="text-muted fw-normal">({{ $s->id_user }})</span></td>
                                <td>
                                    <span class="adm-pill {{ $s->is_verified ? 'success' : 'warning' }}">
                                        {{ $s->is_verified ? 'Terverifikasi' : 'Menunggu' }}
                                    </span>
                                </td>
                                <td class="text-end fw-bold text-white">{{ $s->unit_tayang }}</td>
                                <td class="text-end fw-bold" style="color:#ff6b78;">{{ $s->unit_terjual }}</td>
                                <td class="text-end pe-3 fw-bold text-white">Rp {{ number_format((float) $s->saldo_tersedia, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada showroom terdaftar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
