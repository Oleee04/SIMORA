@extends('backend.v_layouts.app')

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h3 class="fw-bold mb-1" style="color:#111827;">Statistik Marketplace SIMORA</h3>
            <p class="text-muted mb-0" style="font-size:13.5px;">Seluruh angka di bawah dihitung secara langsung dari data riil database platform.</p>
        </div>
        <a href="{{ route('backend.laporan.penjualan') }}" class="btn btn-dark btn-sm fw-bold" style="border-radius:10px;">
            <i class="fas fa-print me-1"></i> Laporan Penjualan Detail
        </a>
    </div>

    {{-- Ringkasan Utama --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100 p-3" style="border-radius:16px;border:1px solid #e5e7eb !important;">
                <div class="text-muted fw-bold" style="font-size:12px;text-transform:uppercase;">Showroom Terverifikasi</div>
                <div class="fs-2 fw-bold text-dark mt-1">{{ $showroomVerified }}</div>
                <div class="text-danger fw-semibold" style="font-size:12px;">{{ $showroomPending }} menunggu verifikasi</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100 p-3" style="border-radius:16px;border:1px solid #e5e7eb !important;">
                <div class="text-muted fw-bold" style="font-size:12px;text-transform:uppercase;">Customer Terdaftar</div>
                <div class="fs-2 fw-bold text-dark mt-1">{{ $totalCustomer }}</div>
                <div class="text-muted" style="font-size:12px;">Admin aktif: {{ $totalAdminAktif }}</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100 p-3" style="border-radius:16px;border:1px solid #e5e7eb !important;">
                <div class="text-muted fw-bold" style="font-size:12px;text-transform:uppercase;">Dana Escrow Ditahan</div>
                <div class="fs-4 fw-bold text-warning mt-2">Rp {{ number_format($totalSaldoDitahan, 0, ',', '.') }}</div>
                <div class="text-muted" style="font-size:12px;">Saldo siap cair: Rp {{ number_format($totalSaldoTersedia, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100 p-3" style="border-radius:16px;border:1px solid #e5e7eb !important;">
                <div class="text-muted fw-bold" style="font-size:12px;text-transform:uppercase;">Total Omzet Selesai</div>
                <div class="fs-4 fw-bold text-danger mt-2">Rp {{ number_format($totalOmzetSelesai, 0, ',', '.') }}</div>
                <div class="text-muted" style="font-size:12px;">Komisi aktif: {{ $komisiPersen }}% (Rp {{ number_format($totalKomisi, 0, ',', '.') }})</div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm p-3 h-100" style="border-radius:16px;border:1px solid #e5e7eb !important;">
                <h5 class="fw-bold mb-3">Status Iklan Unit Motor</h5>
                <table class="table table-sm mb-0">
                    <thead><tr><th>Status Iklan</th><th class="text-end">Jumlah Unit</th></tr></thead>
                    <tbody>
                        @foreach (\App\Models\Produk::STATUS_IKLAN_LIST as $st)
                            <tr>
                                <td>{{ $st }}</td>
                                <td class="text-end fw-bold">{{ $produkByStatus[$st] ?? 0 }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm p-3 h-100" style="border-radius:16px;border:1px solid #e5e7eb !important;">
                <h5 class="fw-bold mb-3">Status Transaksi Marketplace</h5>
                <table class="table table-sm mb-0">
                    <thead><tr><th>Status Transaksi</th><th class="text-end">Jumlah Order</th></tr></thead>
                    <tbody>
                        @foreach (\App\Models\Order::STATUS_TRANSAKSI_LIST as $stTrx)
                            <tr>
                                <td>{{ $stTrx }}</td>
                                <td class="text-end fw-bold">{{ $orderByStatus[$stTrx] ?? 0 }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-12">
            <div class="card border-0 shadow-sm p-3" style="border-radius:16px;border:1px solid #e5e7eb !important;">
                <h5 class="fw-bold mb-3">Performa Showroom (Data Riil)</h5>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead style="background:#f9fafb;font-size:12px;text-transform:uppercase;color:#6b7280;">
                            <tr>
                                <th>Showroom</th>
                                <th>Verifikasi</th>
                                <th class="text-end">Unit Tayang</th>
                                <th class="text-end">Unit Terjual</th>
                                <th class="text-end">Saldo Tersedia</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($showroomStats as $s)
                                <tr>
                                    <td class="fw-bold">{{ $s->nama }} <span class="text-muted fw-normal">({{ $s->id_user }})</span></td>
                                    <td>
                                        <span class="badge {{ $s->is_verified ? 'bg-success' : 'bg-warning text-dark' }}">
                                            {{ $s->is_verified ? 'Terverifikasi' : 'Menunggu' }}
                                        </span>
                                    </td>
                                    <td class="text-end fw-bold">{{ $s->unit_tayang }}</td>
                                    <td class="text-end fw-bold text-danger">{{ $s->unit_terjual }}</td>
                                    <td class="text-end fw-bold">Rp {{ number_format((float) $s->saldo_tersedia, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-3">Belum ada showroom terdaftar.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
