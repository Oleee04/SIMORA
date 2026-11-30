@extends('admin.layouts.app')

@section('content')
<div class="adm-header">
    <div>
        <h3 class="adm-title">Audit Percakapan â€” Laporan #{{ $laporan->id }}</h3>
        <p class="adm-subtitle">
            Motor: <strong>{{ optional($percakapan->produk)->nama_motor ?? '-' }}</strong> Â·
            Pembeli: <strong>{{ optional($percakapan->pembeli)->nama ?? '-' }}</strong> Â·
            Showroom: <strong>{{ optional($percakapan->penjual)->nama ?? '-' }}</strong>
        </p>
    </div>
    <a href="{{ route('backend.laporan_pengguna.index') }}" class="btn btn-dark fw-bold">
        <i class="fas fa-arrow-left me-1"></i> Kembali ke Laporan
    </a>
</div>

<div class="alert alert-warning mb-4" style="border-radius:14px;font-size:13px;">
    <i class="fas fa-shield-halved me-1"></i>
    <strong>Tercatat di Audit Log:</strong> Akses Anda ke percakapan ini telah dicatat permanen oleh sistem (<code>chat_access_logs</code>) atas dasar Laporan #{{ $laporan->id }} ({{ $laporan->alasan }}). Tampilan ini bersifat <em>read-only</em>.
</div>

<div class="adm-card">
    <div class="adm-card-head">
        <h5 class="adm-card-title">Riwayat Pesan (Read-Only)</h5>
        <span class="adm-pill neutral">{{ $percakapan->pesans->count() }} pesan</span>
    </div>
    <div class="adm-card-body" style="max-height:540px;overflow-y:auto;background:#0e0e12;">
        @forelse ($percakapan->pesans as $msg)
            @php $isPembeli = $msg->pengirim_id === $percakapan->pembeli_id; @endphp
            <div style="display:flex;justify-content:{{ $isPembeli ? 'flex-start' : 'flex-end' }};margin-bottom:14px;">
                <div style="max-width:75%;padding:13px 16px;border-radius:14px;background:{{ $isPembeli ? '#1a1a22' : 'rgba(225,29,46,0.16)' }};color:#f4f4f5;border:1px solid {{ $isPembeli ? 'rgba(255,255,255,0.09)' : 'rgba(225,29,46,0.34)' }};">
                    <div style="font-size:11px;color:#9ca3af;margin-bottom:5px;font-weight:700;">
                        {{ optional($msg->pengirim)->nama ?? $msg->pengirim_id }}
                        ({{ $isPembeli ? 'Pembeli' : 'Showroom' }}) Â·
                        {{ optional($msg->created_at)->format('d M Y H:i') }}
                    </div>
                    <div style="font-size:14px;line-height:1.55;">{{ $msg->isi }}</div>
                    @if ($msg->harga_tawaran)
                        <div style="margin-top:8px;font-size:12px;font-weight:700;color:#ff6b78;">
                            Tawaran Harga: Rp {{ number_format($msg->harga_tawaran, 0, ',', '.') }} ({{ ucfirst($msg->status_tawaran ?? 'menunggu') }})
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-center text-muted my-5">Belum ada pesan dalam percakapan ini.</p>
        @endforelse
    </div>
</div>
@endsection
