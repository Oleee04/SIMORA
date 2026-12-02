@extends('layouts.app')

@section('content')
<div class="produk-page" style="padding: 8px 0 36px;">
    <h2 style="font-size:28px;font-weight:900;color:#111;margin-bottom:12px;">Chat &amp; <span style="color:#dc2626;">Janji Cek Motor</span></h2>

    <div style="background:#fef2f2;border:2px solid #dc2626;border-radius:12px;padding:12px 16px;color:#991b1b;font-size:13.5px;font-weight:700;margin-bottom:18px;">
        <i class="fa fa-exclamation-triangle"></i>
        <strong>Peringatan Penipuan:</strong> Jangan pernah transfer uang muka (DP) sebelum melihat fisik motor dan memeriksa keaslian STNK &amp; BPKB secara langsung di tempat ramai/aman.
    </div>

    @if (session('success'))
        <div class="alert alert-success" style="border-radius:12px;">{{ session('success') }}</div>
    @endif

    <div style="display:grid;grid-template-columns:1.2fr 1fr;gap:20px;">
        <div>
            <h4 style="font-weight:900;color:#111;margin-bottom:12px;">Percakapan ({{ $percakapans->count() }})</h4>
            @forelse ($percakapans as $p)
                @php
                    $isPembeli = auth()->user()->id_user === $p->pembeli_id;
                    $lawan = $isPembeli ? optional($p->penjual)->nama : optional($p->pembeli)->nama;
                @endphp
                <a href="{{ route('chat.show', $p->id) }}" style="display:flex;justify-content:space-between;align-items:center;gap:12px;background:#fff;border:1.5px solid #e5e7eb;border-radius:14px;padding:14px 16px;margin-bottom:10px;text-decoration:none;color:#111;">
                    <div>
                        <strong style="display:block;font-size:16px;">{{ $lawan ?? 'Pengguna' }}</strong>
                        <span style="font-size:13.5px;color:#dc2626;font-weight:700;">{{ optional($p->produk)->nama_motor ?? '-' }}</span>
                        <div style="font-size:12px;color:#64748b;">{{ $isPembeli ? 'Anda sebagai Pembeli' : 'Anda sebagai Penjual' }}</div>
                    </div>
                    <span style="font-weight:800;font-size:13px;color:#111;">Buka <i class="fa fa-chevron-right"></i></span>
                </a>
            @empty
                <div class="empty-produk" style="padding:28px;">
                    <p style="margin:0;">Belum ada percakapan. Klik tombol "Chat Penjual" di halaman detail motor.</p>
                </div>
            @endforelse
        </div>

        <div>
            <h4 style="font-weight:900;color:#111;margin-bottom:12px;">Jadwal Janji Cek Motor ({{ $janjiCeks->count() }})</h4>
            @forelse ($janjiCeks as $j)
                @php $isPenjual = auth()->user()->id_user === $j->penjual_id; @endphp
                <div style="background:#fff;border:1.5px solid #e5e7eb;border-radius:14px;padding:14px 16px;margin-bottom:10px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                        <strong style="font-size:15px;">{{ optional($j->produk)->nama_motor ?? '-' }}</strong>
                        <span style="padding:3px 9px;border-radius:999px;font-size:11.5px;font-weight:800;background:#f3f4f6;color:#111;">{{ ucfirst($j->status) }}</span>
                    </div>
                    <div style="font-size:13px;color:#374151;">
                        <div><i class="fa fa-calendar"></i> {{ optional($j->tanggal_cek)->format('d/m/Y') }} pukul {{ $j->jam_cek }}</div>
                        <div><i class="fa fa-map-marker"></i> {{ $j->lokasi_cek }}</div>
                        <div><i class="fa fa-user"></i> {{ $isPenjual ? 'Pembeli: ' . optional($j->pembeli)->nama : 'Penjual: ' . optional($j->penjual)->nama }}</div>
                        @if ($j->harga_tawaran !== null)
                            <div style="margin-top:5px;color:#15803d;font-weight:800;">Harga disepakati saat janji: Rp {{ number_format((float) $j->harga_tawaran, 0, ',', '.') }}</div>
                        @else
                            <div style="margin-top:5px;color:#9a3412;font-weight:700;">Harga masih mengikuti iklan / belum disepakati.</div>
                        @endif
                    </div>
                    @if ($j->status === 'menunggu' || $j->status === 'disetujui')
                        <div style="display:flex;gap:6px;margin-top:10px;flex-wrap:wrap;">
                            @if ($isPenjual && $j->status === 'menunggu')
                                <form action="{{ route('janji.status', $j->id) }}" method="POST" style="margin:0;">
                                    @csrf
                                    <input type="hidden" name="status" value="disetujui">
                                    <button type="submit" class="btn-cari-katalog" style="min-height:34px;padding:4px 12px;font-size:12px;">Setujui</button>
                                </form>
                            @endif
                            @if ($isPenjual && $j->status === 'disetujui')
                                <form action="{{ route('janji.status', $j->id) }}" method="POST" style="margin:0;">
                                    @csrf
                                    <input type="hidden" name="status" value="selesai">
                                    <button type="submit" class="btn-cari-katalog" style="min-height:34px;padding:4px 12px;font-size:12px;background:#16a34a;">Tandai Selesai</button>
                                </form>
                            @endif
                            <form action="{{ route('janji.status', $j->id) }}" method="POST" style="margin:0;">
                                @csrf
                                <input type="hidden" name="status" value="dibatalkan">
                                <button type="submit" class="btn-reset-katalog" style="min-height:34px;padding:4px 12px;font-size:12px;">Batalkan</button>
                            </form>
                        </div>
                    @endif
                </div>
            @empty
                <div class="empty-produk" style="padding:28px;">
                    <p style="margin:0;">Belum ada jadwal janji cek motor.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
