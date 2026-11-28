@extends('penjual.layout')

@section('title', 'Ringkasan Showroom')
@section('page_title', 'Ringkasan Showroom')

@section('content')
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin-bottom:22px;">
    <div class="card-clean">
        <div style="font-size:12px;font-weight:700;color:var(--muted);text-transform:uppercase;">Unit Tayang</div>
        <div style="font-size:28px;font-weight:900;margin-top:6px;">{{ $totalTayang }} <span style="font-size:13px;font-weight:600;color:var(--muted);">/ {{ $totalProduk }} total</span></div>
    </div>
    <div class="card-clean">
        <div style="font-size:12px;font-weight:700;color:var(--muted);text-transform:uppercase;">Menunggu Review</div>
        <div style="font-size:28px;font-weight:900;color:#b45309;margin-top:6px;">{{ $totalReview }}</div>
    </div>
    <div class="card-clean">
        <div style="font-size:12px;font-weight:700;color:var(--muted);text-transform:uppercase;">Pesanan Masuk</div>
        <div style="font-size:28px;font-weight:900;color:var(--red);margin-top:6px;">{{ $pesananMasuk }}</div>
    </div>
    <div class="card-clean">
        <div style="font-size:12px;font-weight:700;color:var(--muted);text-transform:uppercase;">Saldo Tersedia</div>
        <div style="font-size:22px;font-weight:900;color:#15803d;margin-top:8px;">Rp {{ number_format((float) $profile->saldo_tersedia, 0, ',', '.') }}</div>
        <div style="font-size:12px;color:var(--muted);margin-top:2px;">Ditahan: Rp {{ number_format((float) $profile->saldo_ditahan, 0, ',', '.') }}</div>
    </div>
    <div class="card-clean">
        <div style="font-size:12px;font-weight:700;color:var(--muted);text-transform:uppercase;">Janji Cek &amp; Chat</div>
        <div style="font-size:15px;font-weight:800;margin-top:8px;">
            {{ $janjiMenunggu }} Janji Menunggu • {{ $chatBelumDibaca }} Chat Baru
        </div>
        <div style="font-size:12px;color:var(--muted);margin-top:4px;">Rating: {{ number_format($ratingAvg, 1) }}/5 ({{ $ratingCount }} ulasan)</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1.35fr 1fr;gap:18px;">
    <div class="card-clean">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
            <h3 style="margin:0;font-size:16px;font-weight:800;">Unit Motor Terbaru</h3>
            @if (auth()->user()->is_verified)
                <a href="{{ route('penjual.produk.create') }}" class="btn-red" style="padding:7px 12px;font-size:13px;">
                    <i class="fa-solid fa-plus"></i> Tambah Unit
                </a>
            @endif
        </div>
        <div style="overflow-x:auto;">
            <table class="clean-table">
                <thead>
                    <tr>
                        <th>Motor</th>
                        <th>Warna</th>
                        <th>Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produkTerbaru as $p)
                        <tr>
                            <td>
                                <strong>{{ $p->nama_motor }}</strong>
                                <div style="font-size:12px;color:var(--muted);">{{ $p->merk }} • {{ $p->tahun }}</div>
                            </td>
                            <td>{{ $p->warna ?? '-' }}</td>
                            <td style="font-weight:700;">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge-pill {{ $p->status_iklan === 'Tayang' ? 'badge-green' : ($p->status_iklan === 'Ditolak' ? 'badge-red' : 'badge-yellow') }}">
                                    {{ $p->status_iklan }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="text-align:center;color:var(--muted);">Belum ada unit motor.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-clean">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
            <h3 style="margin:0;font-size:16px;font-weight:800;">Janji Cek Terbaru</h3>
            <a href="{{ route('penjual.janji.index') }}" class="btn-outline" style="padding:6px 10px;font-size:12px;">Lihat Semua</a>
        </div>
        @forelse ($janjiTerbaru as $j)
            <div style="padding:10px 0;border-bottom:1px solid #f1f5f9;">
                <div style="font-weight:700;font-size:14px;">{{ optional($j->produk)->nama_motor ?? '-' }}</div>
                <div style="font-size:12.5px;color:var(--muted);">
                    Pembeli: {{ optional($j->pembeli)->nama ?? '-' }} • {{ $j->tanggal_cek }} {{ $j->jam_cek }}
                </div>
                <span class="badge-pill badge-gray" style="margin-top:4px;">{{ ucfirst($j->status) }}</span>
            </div>
        @empty
            <p style="color:var(--muted);font-size:13.5px;margin:0;">Belum ada permintaan janji cek motor.</p>
        @endforelse
    </div>
</div>
@endsection
