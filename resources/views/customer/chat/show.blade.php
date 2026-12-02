@extends('layouts.app')

@section('content')
@php
    $uid = auth()->user()->id_user;
    $isPembeli = $uid === $percakapan->pembeli_id;
    $lawan = $isPembeli ? $percakapan->penjual : $percakapan->pembeli;
@endphp
<style>
    .chat-box-panel {
        background: #141418;
        border: 1.5px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        padding: 18px;
        margin-bottom: 16px;
        max-height: 420px;
        overflow-y: auto;
    }
    .chat-bubble {
        max-width: 78%;
        padding: 12px 15px;
        border-radius: 14px;
    }
    .chat-bubble--mine {
        background: #e11d2e !important;
        color: #ffffff !important;
    }
    .chat-bubble--mine * {
        color: #ffffff !important;
    }
    .chat-bubble--other {
        background: #23232c !important;
        color: #f3f4f6 !important;
        border: 1px solid rgba(255, 255, 255, 0.12);
    }
    .chat-bubble--other * {
        color: #f3f4f6 !important;
    }
    .chat-bubble-meta {
        font-size: 11.5px;
        opacity: 0.8;
        margin-bottom: 4px;
        font-weight: 700;
    }
    .chat-offer-card {
        margin-top: 8px;
        padding: 8px 10px;
        border-radius: 10px;
        background: rgba(0, 0, 0, 0.22) !important;
        border: 1px solid rgba(255, 255, 255, 0.2) !important;
    }
    html[data-theme="light"] .chat-box-panel {
        background: #ffffff !important;
        border-color: #e5e7eb !important;
    }
    html[data-theme="light"] .chat-bubble--mine {
        background: #111827 !important;
        color: #ffffff !important;
    }
    html[data-theme="light"] .chat-bubble--other {
        background: #f1f5f9 !important;
        color: #0f172a !important;
        border-color: #e2e8f0 !important;
    }
    html[data-theme="light"] .chat-bubble--other * {
        color: #0f172a !important;
    }
    html[data-theme="light"] .chat-bubble--other .chat-offer-card {
        background: #ffffff !important;
        border-color: #e2e8f0 !important;
    }
    .chat-send-grid {
        display: grid;
        gap: 10px;
        align-items: end;
    }
    .chat-send-grid--buyer { grid-template-columns: 2fr 1fr auto; }
    .chat-send-grid--seller { grid-template-columns: 1fr auto; }
    .chat-janji-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
    @media (max-width: 768px) {
        .chat-box-panel { padding: 12px; max-height: 360px; }
        .chat-bubble { max-width: 90%; padding: 10px 12px; }
        .chat-send-grid--buyer,
        .chat-send-grid--seller,
        .chat-janji-grid {
            grid-template-columns: 1fr !important;
        }
        .chat-send-grid button { width: 100%; justify-content: center; }
    }
</style>
<div class="produk-page" style="max-width: 960px; margin: 8px auto 36px;">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:14px;">
        <div>
            <h2 style="margin:0;font-size:24px;font-weight:900;color:#111;">Chat dengan {{ optional($lawan)->nama ?? 'Pengguna' }}</h2>
            <div style="font-size:14px;color:#dc2626;font-weight:800;">
                {{ optional($percakapan->produk)->nama_motor }} — Harga iklan Rp {{ number_format((float) optional($percakapan->produk)->harga, 0, ',', '.') }}
            </div>
        </div>
        <a href="{{ route('chat.index') }}" class="btn-reset-katalog">Kembali ke Daftar Chat</a>
    </div>

    {{-- Peringatan Penipuan Wajib di Halaman Chat --}}
    <div role="alert" style="background:#fef2f2;border:2px solid #dc2626;border-radius:12px;padding:12px 16px;color:#991b1b;font-size:13.5px;font-weight:700;margin-bottom:16px;">
        <i class="fa fa-shield" style="color:#dc2626;"></i>
        <strong style="color:#7f1d1d !important;">Waspada Penipuan:</strong> Selalu lakukan Janji Cek fisik motor, nomor rangka/mesin, STNK, dan BPKB secara langsung. <strong style="color:#7f1d1d !important;">Jangan pernah transfer uang atau DP langsung ke rekening pribadi!</strong> Semua pembayaran aman hanya melalui sistem checkout resmi SIMORA (dana ditahan sampai Anda konfirmasi serah terima).
    </div>

    @if (session('success'))
        <div class="alert alert-success" style="border-radius:12px;">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger" style="border-radius:12px;">{{ session('error') }}</div>
    @endif

    @if ($percakapan->harga_kesepakatan !== null)
        <div role="status" style="background:#ecfdf5;border:2px solid #16a34a;border-radius:12px;padding:12px 16px;color:#14532d;font-size:14px;font-weight:800;margin-bottom:16px;">
            <i class="fa fa-check-circle"></i>
            Harga disepakati: Rp {{ number_format((float) $percakapan->harga_kesepakatan, 0, ',', '.') }}.
            @if ($percakapan->produk && $percakapan->produk->usesCart())
                Harga ini berlaku untuk checkout akun pembeli ini.
            @else
                Simpan kesepakatan ini dan konfirmasikan kembali kepada penjual sebelum transaksi langsung.
            @endif
            Jika mengajukan tawaran baru, kesepakatan ini akan diganti.
        </div>
    @else
        <div role="status" style="background:#fff7ed;border:1px solid #fdba74;border-radius:12px;padding:10px 14px;color:#9a3412;font-size:13px;font-weight:700;margin-bottom:16px;">
            Tawaran belum menjadi harga final sampai penjual menekan <strong>Terima Tawaran</strong>.
        </div>
    @endif

    <div class="chat-box-panel">
        @forelse ($percakapan->pesans as $msg)
            @php $mine = $msg->pengirim_id === $uid; @endphp
            <div style="display:flex;justify-content:{{ $mine ? 'flex-end' : 'flex-start' }};margin-bottom:12px;">
                <div class="chat-bubble {{ $mine ? 'chat-bubble--mine' : 'chat-bubble--other' }}">
                    <div class="chat-bubble-meta">
                        {{ optional($msg->pengirim)->nama ?? 'Pengguna' }} • {{ optional($msg->created_at)->format('d/m H:i') }}
                    </div>
                    <div style="font-size:14.5px;line-height:1.5;">{{ $msg->isi }}</div>

                    @if ($msg->harga_tawaran)
                        <div class="chat-offer-card">
                            <div style="font-size:12px;font-weight:800;">Tawaran Harga: Rp {{ number_format($msg->harga_tawaran, 0, ',', '.') }}</div>
                            <div style="font-size:12px;margin-top:2px;">Status: <strong>
                                {{ ($msg->status_tawaran ?? 'menunggu') === 'diterima'
                                    ? ((float) $percakapan->harga_kesepakatan === (float) $msg->harga_tawaran ? 'Disepakati' : 'Pernah diterima, kesepakatan sudah berubah')
                                    : (($msg->status_tawaran ?? 'menunggu') === 'digantikan' ? 'Digantikan tawaran baru' : ucfirst($msg->status_tawaran ?? 'menunggu')) }}
                            </strong></div>

                            @if (!$isPembeli && ($msg->status_tawaran ?? 'menunggu') === 'menunggu')
                                <div style="display:flex;gap:8px;margin-top:8px;">
                                    <form action="{{ route('chat.offer.respond', $msg->id) }}" method="POST" style="margin:0;">
                                        @csrf
                                        <input type="hidden" name="keputusan" value="diterima">
                                        <button type="submit" style="padding:5px 12px;border:none;border-radius:8px;background:#16a34a;color:#fff !important;font-size:12px;font-weight:800;cursor:pointer;">Terima Tawaran</button>
                                    </form>
                                    <form action="{{ route('chat.offer.respond', $msg->id) }}" method="POST" style="margin:0;">
                                        @csrf
                                        <input type="hidden" name="keputusan" value="ditolak">
                                        <button type="submit" style="padding:5px 12px;border:none;border-radius:8px;background:#dc2626;color:#fff !important;font-size:12px;font-weight:800;cursor:pointer;">Tolak</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <p style="text-align:center;color:#94a3b8;margin:20px 0;">Mulai percakapan dengan mengirim pesan atau tawaran harga di bawah ini.</p>
        @endforelse
    </div>

    {{-- Form Kirim Pesan & Tawar Harga --}}
    <form action="{{ route('chat.send', $percakapan->id) }}" method="POST" style="background:#fff;border:1.5px solid #e5e7eb;border-radius:16px;padding:16px;margin-bottom:18px;">
        @csrf
        <div class="chat-send-grid {{ $isPembeli ? 'chat-send-grid--buyer' : 'chat-send-grid--seller' }}">
            <div class="cf-field">
                <label for="chatIsi">Pesan</label>
                <input id="chatIsi" type="text" name="isi" class="cf-input" placeholder="Tulis pesan untuk {{ optional($lawan)->nama }}...">
            </div>
            @if ($isPembeli)
                <div class="cf-field">
                    <label for="chatTawaran">Tawar Harga (Rp, opsional)</label>
                    <input id="chatTawaran" type="number" name="harga_tawaran" class="cf-input" min="500000" step="100000" placeholder="Contoh: 17500000">
                </div>
            @endif
            <button type="submit" class="btn-cari-katalog"><i class="fa fa-paper-plane"></i> Kirim</button>
        </div>
    </form>

    {{-- Form Jadwalkan Janji Cek Motor (untuk Pembeli) --}}
    @if ($isPembeli && $percakapan->produk)
        <form action="{{ route('janji.store', $percakapan->produk->id_produk) }}" method="POST" style="background:#fff;border:1.5px solid #111;border-radius:16px;padding:18px;">
            @csrf
            <h4 style="margin:0 0 12px;font-weight:900;color:#111;"><i class="fa fa-calendar-check-o" style="color:#dc2626;"></i> Buat Janji Cek Motor</h4>
            <div class="catalog-filter-grid chat-janji-grid">
                <div class="cf-field">
                    <label>Tanggal Cek</label>
                    <input type="date" name="tanggal_cek" class="cf-input" min="{{ date('Y-m-d') }}" required>
                </div>
                <div class="cf-field">
                    <label>Jam</label>
                    <input type="time" name="jam_cek" class="cf-input" value="10:00" required>
                </div>
                <div class="cf-field">
                    <label>Lokasi Pertemuan</label>
                    <input type="text" name="lokasi_cek" class="cf-input" placeholder="Contoh: Showroom / Mall / Area publik" required>
                </div>
            </div>
            <div style="margin-top:10px;display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                <input type="text" name="catatan" class="cf-input" style="flex:1;" placeholder="Catatan tambahan (opsional)">
                <button type="submit" class="btn-cari-katalog">Ajukan Janji Cek</button>
            </div>
        </form>
    @endif
</div>
@endsection
