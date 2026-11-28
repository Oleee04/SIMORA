@extends('backend.v_layouts.app')

@section('content')
<div class="container-fluid" style="padding: 16px 0;">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:16px;">
        <div>
            <h4 style="margin:0;font-weight:800;color:#111;">Audit Percakapan — Laporan #{{ $laporan->id }}</h4>
            <p style="margin:4px 0 0;color:#64748b;font-size:13px;">
                Motor: <strong>{{ optional($percakapan->produk)->nama_motor ?? '-' }}</strong> •
                Pembeli: <strong>{{ optional($percakapan->pembeli)->nama ?? '-' }}</strong> •
                Showroom: <strong>{{ optional($percakapan->penjual)->nama ?? '-' }}</strong>
            </p>
        </div>
        <a href="{{ route('backend.laporan_pengguna.index') }}" class="btn btn-secondary btn-sm">
            <i class="fa fa-arrow-left"></i> Kembali ke Laporan
        </a>
    </div>

    <div class="alert alert-warning" style="border-radius:12px;font-size:13px;">
        <i class="fa fa-shield"></i>
        <strong>Tercatat di Audit Log:</strong> Akses Anda ke percakapan ini telah dicatat secara permanen oleh sistem (<code>chat_access_logs</code>) atas dasar Laporan #{{ $laporan->id }} ({{ $laporan->alasan }}). Tampilan ini bersifat <em>read-only</em>.
    </div>

    <div class="card" style="border-radius:16px;border:1px solid #e5e7eb;">
        <div class="card-body" style="max-height:520px;overflow-y:auto;background:#f8fafc;">
            @forelse ($percakapan->pesans as $msg)
                @php $isPembeli = $msg->pengirim_id === $percakapan->pembeli_id; @endphp
                <div style="display:flex;justify-content:{{ $isPembeli ? 'flex-start' : 'flex-end' }};margin-bottom:12px;">
                    <div style="max-width:75%;padding:12px 14px;border-radius:12px;background:{{ $isPembeli ? '#ffffff' : '#111827' }};color:{{ $isPembeli ? '#111827' : '#ffffff' }};border:1px solid #e2e8f0;">
                        <div style="font-size:11px;opacity:.75;margin-bottom:4px;font-weight:700;">
                            {{ optional($msg->pengirim)->nama ?? $msg->pengirim_id }}
                            ({{ $isPembeli ? 'Pembeli' : 'Showroom' }}) •
                            {{ optional($msg->created_at)->format('d M Y H:i') }}
                        </div>
                        <div style="font-size:14px;line-height:1.5;">{{ $msg->isi }}</div>
                        @if ($msg->harga_tawaran)
                            <div style="margin-top:6px;font-size:12px;font-weight:700;color:{{ $isPembeli ? '#dc2626' : '#fca5a5' }};">
                                Tawaran Harga: Rp {{ number_format($msg->harga_tawaran, 0, ',', '.') }} ({{ ucfirst($msg->status_tawaran ?? 'menunggu') }})
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-center text-muted my-4">Belum ada pesan dalam percakapan ini.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
