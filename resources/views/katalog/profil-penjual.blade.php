@extends('layouts.app')

@section('content')
<div class="produk-page" style="padding:8px 0 36px;">
    @if (session('success'))
        <div class="alert alert-success" style="border-radius:12px;">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger" style="border-radius:12px;">{{ session('error') }}</div>
    @endif

    <div style="background:#fff;border:2px solid #111;border-radius:18px;padding:22px;margin-bottom:24px;display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;">
        <div>
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                <h2 style="margin:0;font-size:26px;font-weight:900;color:#111;">{{ $penjual->nama }}</h2>
                @if ($penjual->is_verified)
                    <span style="padding:4px 12px;border-radius:999px;background:#dcfce7;color:#166534;font-size:12px;font-weight:800;">
                        <i class="fa fa-check-circle"></i> Penjual Terverifikasi
                    </span>
                @endif
            </div>
            <div style="margin-top:6px;color:#475569;font-size:14px;">
                {{ $penjual->roleLabel() }} â€¢ {{ $iklanAktif->count() }} Iklan Aktif
                @if ($rataRating !== null)
                    â€¢ Rating: <strong>{{ $rataRating }}/5</strong> ({{ $ulasan->count() }} ulasan)
                @else
                    â€¢ Belum ada ulasan
                @endif
            </div>
        </div>

        @auth
            @if (auth()->user()->id_user !== $penjual->id_user)
                <form action="{{ route('laporan.store') }}" method="POST" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin:0;">
                    @csrf
                    <input type="hidden" name="target_tipe" value="penjual">
                    <input type="hidden" name="target_id" value="{{ $penjual->id_user }}">
                    <select name="alasan" class="cf-input" style="height:38px;width:auto;" required>
                        <option value="">Laporkan Penjual...</option>
                        <option value="Indikasi penipuan">Indikasi penipuan</option>
                        <option value="Informasi tidak sesuai">Informasi tidak sesuai</option>
                        <option value="Perilaku tidak pantas">Perilaku tidak pantas</option>
                    </select>
                    <button type="submit" class="btn-reset-katalog" style="min-height:38px;padding:6px 12px;font-size:13px;">Laporkan</button>
                </form>
            @endif
        @endauth
    </div>

    <h3 style="font-weight:900;color:#111;margin-bottom:14px;">Daftar Iklan Penjual ({{ $iklanAktif->count() }})</h3>
    @if ($iklanAktif->count() > 0)
        <div class="produk-grid" style="margin-bottom:28px;">
            @foreach ($iklanAktif as $row)
                <article class="motor-card">
                    <div class="motor-body">
                        <h3 class="motor-price">Rp {{ number_format($row->harga, 0, ',', '.') }}</h3>
                        <h2 class="motor-name"><a href="{{ route('produk.detail', $row->id_produk) }}">{{ $row->nama_motor }}</a></h2>
                        <div class="motor-spec-line">
                            <span>{{ $row->tahun }}</span>
                            <span>{{ number_format($row->km ?? 0, 0, ',', '.') }} KM</span>
                            <span>{{ $row->kota_penjual ?: 'Lokasi belum diisi' }}</span>
                        </div>
                        <div class="motor-actions" style="margin-top:12px;">
                            <a href="{{ route('produk.detail', $row->id_produk) }}" class="btn-detail-motor">Lihat Detail</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <p style="color:#64748b;margin-bottom:28px;">Penjual belum memiliki iklan aktif saat ini.</p>
    @endif

    <h3 style="font-weight:900;color:#111;margin-bottom:14px;">Ulasan Pembeli ({{ $ulasan->count() }})</h3>
    @auth
        @if (auth()->user()->id_user !== $penjual->id_user)
            <form action="{{ route('penjual.ulasan.store', $penjual->id_user) }}" method="POST" style="background:#fff;border:1.5px solid #e5e7eb;border-radius:14px;padding:16px;margin-bottom:18px;">
                @csrf
                <div style="display:grid;grid-template-columns:160px 1fr auto;gap:10px;align-items:end;">
                    <div class="cf-field">
                        <label>Rating</label>
                        <select name="rating" class="cf-input" required>
                            <option value="5">5 Bintang</option>
                            <option value="4">4 Bintang</option>
                            <option value="3">3 Bintang</option>
                            <option value="2">2 Bintang</option>
                            <option value="1">1 Bintang</option>
                        </select>
                    </div>
                    <div class="cf-field">
                        <label>Komentar Ulasan</label>
                        <input type="text" name="komentar" class="cf-input" placeholder="Ceritakan pengalaman transaksi Anda dengan penjual ini..." required>
                    </div>
                    <button type="submit" class="btn-cari-katalog">Kirim Ulasan</button>
                </div>
            </form>
        @endif
    @endauth

    @forelse ($ulasan as $u)
        <div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:14px 16px;margin-bottom:10px;">
            <div style="display:flex;justify-content:space-between;">
                <strong>{{ optional($u->pembeli)->nama ?? 'Pembeli' }}</strong>
                <span style="color:#d97706;font-weight:800;">{{ $u->rating }} / 5 â˜…</span>
            </div>
            <p style="margin:6px 0 0;color:#374151;">{{ $u->komentar }}</p>
        </div>
    @empty
        <p style="color:#64748b;">Belum ada ulasan untuk penjual ini.</p>
    @endforelse
</div>
@endsection
