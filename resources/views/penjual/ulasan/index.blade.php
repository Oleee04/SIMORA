@extends('penjual.layout')

@section('title', 'Ulasan Showroom')
@section('page_title', 'Ulasan Pembeli')

@section('content')
<div class="card-clean" style="margin-bottom:18px;">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <div>
            <div style="font-size:12px;font-weight:700;color:var(--muted);text-transform:uppercase;">Rata-rata Rating Showroom</div>
            <div style="font-size:30px;font-weight:900;color:#ca8a04;margin-top:4px;">
                <i class="fa-solid fa-star"></i> {{ number_format($ratingAvg, 1) }} <span style="font-size:14px;color:var(--muted);">/ 5.0 ({{ $ulasanShowroom->count() }} ulasan)</span>
            </div>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;">
    <div class="card-clean">
        <h4 style="margin:0 0 12px;font-size:15px;font-weight:800;">Ulasan Showroom</h4>
        @forelse ($ulasanShowroom as $u)
            <div style="padding:10px 0;border-bottom:1px solid #f1f5f9;">
                <div style="display:flex;justify-content:space-between;font-size:13px;">
                    <strong>{{ optional($u->pembeli)->nama ?? 'Pembeli' }}</strong>
                    <span style="color:#ca8a04;font-weight:800;">★ {{ $u->rating }}/5</span>
                </div>
                <p style="margin:4px 0 0;font-size:13.5px;color:#334155;">{{ $u->komentar }}</p>
            </div>
        @empty
            <p style="color:var(--muted);font-size:13.5px;margin:0;">Belum ada ulasan showroom.</p>
        @endforelse
    </div>

    <div class="card-clean">
        <h4 style="margin:0 0 12px;font-size:15px;font-weight:800;">Ulasan Unit Motor</h4>
        @forelse ($ulasanProduk as $up)
            <div style="padding:10px 0;border-bottom:1px solid #f1f5f9;">
                <div style="display:flex;justify-content:space-between;font-size:13px;">
                    <strong>{{ optional($up->user)->nama ?? 'Pembeli' }} — {{ optional(optional($up->orderItem)->produk)->nama_motor ?? '-' }}</strong>
                    <span style="color:#ca8a04;font-weight:800;">★ {{ $up->rating }}/5</span>
                </div>
                <p style="margin:4px 0 0;font-size:13.5px;color:#334155;">{{ $up->komentar }}</p>
            </div>
        @empty
            <p style="color:var(--muted);font-size:13.5px;margin:0;">Belum ada ulasan unit motor.</p>
        @endforelse
    </div>
</div>
@endsection
