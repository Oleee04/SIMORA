@extends('v_layouts.app')

@section('content')
<style>
    .iklan-page { padding: 8px 0 36px; }
    .iklan-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; flex-wrap: wrap; margin-bottom: 18px; }
    .iklan-head h2 { margin: 0; font-size: 28px; font-weight: 900; color: #111; }
    .iklan-head h2 span { color: #dc2626; }
    .iklan-tabs { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 18px; }
    .iklan-tab { padding: 8px 13px; border-radius: 10px; border: 1.5px solid #d1d5db; background: #fff; color: #111 !important; font-size: 13.5px; font-weight: 800; text-decoration: none !important; }
    .iklan-tab.active { background: #111; border-color: #111; color: #fff !important; }
    .iklan-bulk-bar { background: #fef2f2; border: 2px solid #dc2626; border-radius: 12px; padding: 12px 16px; margin-bottom: 16px; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
    .iklan-list { display: grid; gap: 14px; }
    .iklan-card { background: #fff; border: 1.5px solid #e5e7eb; border-radius: 14px; padding: 16px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
    .iklan-card-left { display: flex; align-items: center; gap: 14px; flex: 1; min-width: 240px; }
    .iklan-card-left img { width: 88px; height: 68px; object-fit: cover; border-radius: 10px; background: #f3f4f6; }
    .iklan-status { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 800; }
    .iklan-status.Tayang { background: #dcfce7; color: #166534; }
    .iklan-status.Draft { background: #f3f4f6; color: #374151; }
    .iklan-status.Ditolak { background: #fee2e2; color: #991b1b; }
    .iklan-status.Dipesan { background: #dbeafe; color: #1e40af; }
    .iklan-status.Terjual { background: #111827; color: #ffffff; }
    .iklan-status.Menunggu { background: #fef3c7; color: #92400e; }
    .iklan-actions { display: flex; gap: 8px; flex-wrap: wrap; }
    .iklan-btn { padding: 8px 13px; border-radius: 9px; border: 1.5px solid #111; background: #fff; color: #111 !important; font-size: 13px; font-weight: 800; cursor: pointer; text-decoration: none !important; }
    .iklan-btn.red { background: #dc2626; border-color: #dc2626; color: #fff !important; }
    .iklan-btn.dark { background: #111; border-color: #111; color: #fff !important; }
</style>

<div class="iklan-page">
    <div class="iklan-head">
        <div>
            <h2>Iklan <span>Saya</span></h2>
            <p style="margin:6px 0 0;color:#475569;">
                Kelola draft, pantau hasil review admin, dan perbarui status unit motor Anda.
                @if ($isMitra)
                    <strong>(Mode Mitra Showroom: Kelola Banyak Unit Aktif)</strong>
                @endif
            </p>
        </div>
        <a href="{{ route('jual.motor') }}" class="iklan-btn red"><i class="fa fa-plus"></i> Pasang Iklan Baru</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success" style="border-radius: 12px;">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger" style="border-radius: 12px;">{{ session('error') }}</div>
    @endif

    <div class="iklan-tabs">
        <a href="{{ route('iklan.saya.index') }}" class="iklan-tab {{ $statusFilter === '' ? 'active' : '' }}">Semua</a>
        @foreach (\App\Models\Produk::STATUS_IKLAN_LIST as $st)
            <a href="{{ route('iklan.saya.index', ['status' => $st]) }}" class="iklan-tab {{ $statusFilter === $st ? 'active' : '' }}">
                {{ $st }} ({{ (int) ($counts[$st] ?? 0) }})
            </a>
        @endforeach
    </div>

    @if ($isMitra && $iklan->count() > 0)
        <form action="{{ route('iklan.saya.bulk') }}" method="POST" id="mitraBulkForm" class="iklan-bulk-bar">
            @csrf
            <div style="font-size:13.5px;font-weight:800;color:#991b1b;">
                <i class="fa fa-cubes"></i> Kelola Banyak Unit (Mitra Showroom): centang unit di bawah lalu pilih aksi
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <select name="action" class="cf-input" style="width:auto;height:38px;" required>
                    <option value="">-- Pilih Aksi Massal --</option>
                    <option value="submit_review">Kirim ke Review Admin</option>
                    <option value="mark_booked">Tandai Dipesan</option>
                    <option value="mark_sold">Tandai Terjual</option>
                </select>
                <button type="submit" class="iklan-btn red">Terapkan ke Unit Terpilih</button>
            </div>
        </form>
    @endif

    <div class="iklan-list">
        @forelse ($iklan as $row)
            @php
                $st = $row->status_iklan ?? 'Tayang';
                $stClass = str_starts_with($st, 'Menunggu') ? 'Menunggu' : $st;
                $fotoSrc = ($row->foto && file_exists(public_path('storage/img-produk/' . $row->foto)))
                    ? asset('storage/img-produk/' . $row->foto)
                    : asset('image/no-image.png');
            @endphp
            <div class="iklan-card">
                <div class="iklan-card-left">
                    @if ($isMitra)
                        <input type="checkbox" form="mitraBulkForm" name="ids[]" value="{{ $row->id_produk }}" style="width:18px;height:18px;">
                    @endif
                    <img src="{{ $fotoSrc }}" alt="{{ $row->nama_motor }}" loading="lazy">
                    <div>
                        <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin-bottom:4px;">
                            <span class="iklan-status {{ $stClass }}">{{ $st }}</span>
                            <span style="font-size:12px;font-weight:700;color:#475569;">{{ $row->jenis_iklan ?? 'Showroom' }}</span>
                        </div>
                        <h4 style="margin:0;font-size:17px;font-weight:900;color:#111;">{{ $row->nama_motor }} ({{ $row->tahun }})</h4>
                        <div style="font-size:15px;font-weight:800;color:#dc2626;">Rp {{ number_format($row->harga, 0, ',', '.') }}</div>
                        @if ($st === 'Ditolak' && $row->alasan_tolak)
                            <div style="font-size:12.5px;color:#991b1b;margin-top:4px;"><strong>Alasan ditolak:</strong> {{ $row->alasan_tolak }}</div>
                        @endif
                    </div>
                </div>

                <div class="iklan-actions">
                    @if (in_array($st, ['Draft', 'Ditolak'], true))
                        <a href="{{ route('iklan.saya.edit', $row->id_produk) }}" class="iklan-btn">Edit</a>
                        <form action="{{ route('iklan.saya.status', $row->id_produk) }}" method="POST" style="margin:0;">
                            @csrf
                            <input type="hidden" name="status_iklan" value="Menunggu Review">
                            <button type="submit" class="iklan-btn red">Kirim Review</button>
                        </form>
                    @endif

                    @if ($st === 'Tayang')
                        <a href="{{ route('produk.detail', $row->id_produk) }}" class="iklan-btn">Lihat</a>
                        <form action="{{ route('iklan.saya.sundul', $row->id_produk) }}" method="POST" style="margin:0;">
                            @csrf
                            <button type="submit" class="iklan-btn red" title="Naikkan iklan ke urutan atas (1x per 24 jam)">
                                <i class="fa fa-arrow-up"></i> Sundul
                            </button>
                        </form>
                        <form action="{{ route('iklan.saya.status', $row->id_produk) }}" method="POST" style="margin:0;">
                            @csrf
                            <input type="hidden" name="status_iklan" value="Dipesan">
                            <button type="submit" class="iklan-btn">Tandai Dipesan</button>
                        </form>
                        <form action="{{ route('iklan.saya.status', $row->id_produk) }}" method="POST" style="margin:0;">
                            @csrf
                            <input type="hidden" name="status_iklan" value="Terjual">
                            <button type="submit" class="iklan-btn dark">Tandai Terjual</button>
                        </form>
                    @elseif ($st === 'Dipesan')
                        <form action="{{ route('iklan.saya.status', $row->id_produk) }}" method="POST" style="margin:0;">
                            @csrf
                            <input type="hidden" name="status_iklan" value="Tayang">
                            <button type="submit" class="iklan-btn">Tayangkan Lagi</button>
                        </form>
                        <form action="{{ route('iklan.saya.status', $row->id_produk) }}" method="POST" style="margin:0;">
                            @csrf
                            <input type="hidden" name="status_iklan" value="Terjual">
                            <button type="submit" class="iklan-btn dark">Tandai Terjual</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="empty-produk">
                <i class="fa fa-motorcycle"></i>
                <h3>Belum Ada Iklan</h3>
                <p>Anda belum memiliki iklan motor pada status ini.</p>
                <a href="{{ route('jual.motor') }}" class="iklan-btn red" style="margin-top:10px;">Pasang Iklan Sekarang</a>
            </div>
        @endforelse
    </div>

    <div class="produk-pagination" style="margin-top: 16px;">
        {{ $iklan->links('vendor.pagination.custom') }}
    </div>
</div>
@endsection
