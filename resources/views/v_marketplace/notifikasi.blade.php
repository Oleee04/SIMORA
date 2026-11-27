@extends('v_layouts.app')

@section('content')
<div class="produk-page" style="max-width:860px;margin:8px auto 36px;">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:18px;">
        <div>
            <h2 style="margin:0;font-size:28px;font-weight:900;color:#111;">Notifikasi <span style="color:#dc2626;">Saya</span></h2>
            <p style="margin:4px 0 0;color:#475569;">{{ $unreadCount }} notifikasi belum dibaca.</p>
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
        <div style="background:{{ $isUnread ? '#fef2f2' : '#ffffff' }};border:{{ $isUnread ? '2px solid #dc2626' : '1.5px solid #e5e7eb' }};border-radius:14px;padding:14px 16px;margin-bottom:10px;display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap;">
            <div style="flex:1;min-width:220px;">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;">
                    <span style="padding:2px 8px;border-radius:999px;background:#111;color:#fff;font-size:11px;font-weight:800;text-transform:uppercase;">{{ str_replace('_', ' ', $n->tipe) }}</span>
                    <small style="color:#64748b;">{{ optional($n->created_at)->format('d/m/Y H:i') }}</small>
                    @if ($isUnread)
                        <span style="font-size:11px;font-weight:800;color:#dc2626;">• Baru</span>
                    @endif
                </div>
                <strong style="display:block;font-size:15.5px;color:#111;">{{ $n->judul }}</strong>
                <p style="margin:4px 0 0;font-size:13.5px;color:#374151;">{{ $n->pesan }}</p>
            </div>
            <form action="{{ route('notifikasi.read', $n->id) }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="btn-cari-katalog" style="min-height:38px;padding:6px 14px;font-size:13px;">
                    {{ $n->tautan ? 'Buka' : 'Tandai Dibaca' }}
                </button>
            </form>
        </div>
    @empty
        <div class="empty-produk">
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
