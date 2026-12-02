@extends('penjual.layout')

@section('title', 'Chat Showroom')
@section('page_title', 'Chat Pembeli')

@section('content')
<div class="card-clean">
    @forelse ($percakapans as $chat)
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;padding:14px 0;border-bottom:1px solid #f1f5f9;flex-wrap:wrap;">
            <div>
                <div style="font-weight:800;font-size:15px;">
                    {{ optional($chat->pembeli)->nama ?? 'Pembeli' }}
                    <span style="font-size:12.5px;font-weight:600;color:var(--red);margin-left:6px;">
                        {{ optional($chat->produk)->nama_motor ?? '-' }}
                    </span>
                    @if ($chat->unread_count > 0)
                        <span class="badge-pill badge-red" aria-label="{{ $chat->unread_count }} pesan belum dibaca">
                            {{ $chat->unread_count }} baru
                        </span>
                    @endif
                </div>
                <div style="font-size:13px;color:var(--muted);margin-top:3px;">
                    {{ optional($chat->pesans->first())->isi ?? 'Belum ada pesan.' }}
                </div>
                @if ($chat->unread_count > 0)
                    <div style="font-size:12px;color:#dc2626;font-weight:800;margin-top:3px;">
                        {{ $chat->unread_count }} pesan belum dibaca
                    </div>
                @endif
            </div>
            <a href="{{ route('chat.show', $chat->id) }}" class="btn-dark" style="padding:8px 14px;font-size:13px;">
                <i class="fa-solid fa-comments"></i> Buka Chat
            </a>
        </div>
    @empty
        <p style="color:var(--muted);margin:0;">Belum ada percakapan dengan pembeli.</p>
    @endforelse
</div>
@endsection
