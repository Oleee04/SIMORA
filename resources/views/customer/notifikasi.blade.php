@extends('layouts.app')

@section('content')
<style>
    .notifikasi-page {
        --np-surface: #141418;
        --np-surface-unread: linear-gradient(135deg, rgba(225, 29, 46, .13), #141418 58%);
        --np-border: rgba(255, 255, 255, .09);
        --np-border-unread: rgba(225, 29, 46, .52);
        --np-text: #f8fafc;
        --np-text-sub: #cbd5e1;
        --np-text-muted: #94a3b8;
        --np-badge-bg: #27272f;
        --np-badge-text: #f8fafc;
        --np-badge-border: rgba(255, 255, 255, .12);
        --np-shadow: 0 12px 28px rgba(0, 0, 0, .32);
        --np-red-soft: rgba(225, 29, 46, .14);
        max-width: 860px;
        margin: 8px auto 36px;
    }

    html[data-theme="light"] .notifikasi-page {
        --np-surface: #ffffff;
        --np-surface-unread: #fff5f6;
        --np-border: #e5e7eb;
        --np-border-unread: #dc2626;
        --np-text: #0f172a;
        --np-text-sub: #334155;
        --np-text-muted: #64748b;
        --np-badge-bg: #0f172a;
        --np-badge-text: #ffffff;
        --np-badge-border: #0f172a;
        --np-shadow: 0 8px 22px rgba(15, 23, 42, .05);
        --np-red-soft: #fff1f2;
    }

    .notifikasi-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .notifikasi-title {
        margin: 0;
        font-size: 28px;
        font-weight: 900;
        color: var(--np-text) !important;
        letter-spacing: -.5px;
    }

    .notifikasi-title span {
        color: #e11d2e;
    }

    .notifikasi-sub {
        margin: 5px 0 0;
        color: var(--np-text-muted);
        font-size: 13.5px;
        font-weight: 500;
    }

    .notif-card {
        background: var(--np-surface);
        border: 1px solid var(--np-border);
        border-radius: 16px;
        padding: 16px 18px;
        margin-bottom: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        box-shadow: var(--np-shadow);
        transition: .2s ease;
    }

    .notif-card.is-unread {
        background: var(--np-surface-unread);
        border: 1.5px solid var(--np-border-unread);
    }

    .notif-card:hover {
        transform: translateY(-1px);
        border-color: var(--np-border-unread);
    }

    .notif-body {
        flex: 1;
        min-width: 220px;
    }

    .notif-meta {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 6px;
    }

    .notif-badge {
        padding: 3px 9px;
        border-radius: 999px;
        background: var(--np-badge-bg);
        border: 1px solid var(--np-badge-border);
        color: var(--np-badge-text);
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    .notif-time {
        color: var(--np-text-muted);
        font-size: 12px;
        font-weight: 600;
    }

    .notif-new-tag {
        font-size: 11.5px;
        font-weight: 800;
        color: #ff4757;
    }

    html[data-theme="light"] .notif-new-tag {
        color: #dc2626;
    }

    .notif-judul {
        display: block;
        font-size: 15.5px;
        font-weight: 800;
        color: var(--np-text) !important;
        line-height: 1.35;
    }

    .notif-pesan {
        margin: 4px 0 0;
        font-size: 13.5px;
        color: var(--np-text-sub);
        line-height: 1.55;
    }

    .notif-empty {
        text-align: center;
        padding: 54px 24px;
        background: var(--np-surface);
        border: 1px dashed var(--np-border);
        border-radius: 18px;
        box-shadow: var(--np-shadow);
    }

    .notif-empty i {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: var(--np-red-soft);
        border: 1px solid var(--np-border-unread);
        color: #e11d2e;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        margin-bottom: 14px;
    }

    .notif-empty h3 {
        margin: 0 0 8px;
        color: var(--np-text) !important;
        font-size: 19px;
        font-weight: 900;
    }

    .notif-empty p {
        margin: 0;
        color: var(--np-text-muted);
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="produk-page notifikasi-page">
    <div class="notifikasi-head">
        <div>
            <h2 class="notifikasi-title">Notifikasi <span>Saya</span></h2>
            <p class="notifikasi-sub">{{ $unreadCount }} notifikasi belum dibaca.</p>
        </div>
        @if ($unreadCount > 0)
            <form action="{{ route('notifikasi.readAll') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="btn-reset-katalog">Tandai Semua Dibaca</button>
            </form>
        @endif
    </div>

    @if (session('success'))
        <div class="alert alert-success" style="border-radius:12px;">{{ session('success') }}</div>
    @endif

    @forelse ($notifikasis as $n)
        @php $isUnread = $n->dibaca_at === null; @endphp
        <div class="notif-card {{ $isUnread ? 'is-unread' : '' }}">
            <div class="notif-body">
                <div class="notif-meta">
                    <span class="notif-badge">{{ str_replace('_', ' ', $n->tipe) }}</span>
                    <small class="notif-time">{{ optional($n->created_at)->format('d/m/Y H:i') }}</small>
                    @if ($isUnread)
                        <span class="notif-new-tag">â€¢ Baru</span>
                    @endif
                </div>
                <strong class="notif-judul">{{ $n->judul }}</strong>
                <p class="notif-pesan">{{ $n->pesan }}</p>
            </div>
            <form action="{{ route('notifikasi.read', $n->id) }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="btn-cari-katalog" style="min-height:38px;padding:6px 16px;font-size:13px;">
                    {{ $n->tautan ? 'Buka' : 'Tandai Dibaca' }}
                </button>
            </form>
        </div>
    @empty
        <div class="notif-empty">
            <i class="fa fa-bell-o"></i>
            <h3>Belum Ada Notifikasi</h3>
            <p>Notifikasi chat, tawaran harga, janji cek motor, dan status review iklan akan muncul di sini.</p>
        </div>
    @endforelse

    <div class="produk-pagination" style="margin-top:16px;">
        {{ $notifikasis->links('vendor.pagination.custom') }}
    </div>
</div>
@endsection
