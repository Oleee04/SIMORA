@extends('penjual.layout')

@section('title', 'Produk Saya')
@section('page_title', 'Produk Saya (Unit Motor Showroom)')

@section('content')
<style>
    .aksi-wrap {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }
    .btn-hapus {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        font-size: 12px;
        font-weight: 700;
        border-radius: 9px;
        border: 1px solid rgba(225, 29, 46, .45);
        background: rgba(225, 29, 46, .12);
        color: #ff5b69;
        cursor: pointer;
        transition: .18s ease;
    }
    html[data-theme="light"] .btn-hapus {
        color: #dc2626;
        background: #fef2f2;
        border-color: #fca5a5;
    }
    .btn-hapus:hover {
        background: #dc2626;
        border-color: #dc2626;
        color: #fff;
    }
</style>

<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:16px;">
    <div style="display:flex;gap:6px;flex-wrap:wrap;">
        <a href="{{ route('penjual.produk.index') }}" class="{{ $statusFilter === '' ? 'btn-dark' : 'btn-outline' }}" style="padding:7px 12px;font-size:12.5px;">
            Semua ({{ $counts->sum() }})
        </a>
        @foreach (\App\Models\Produk::STATUS_IKLAN_LIST as $st)
            <a href="{{ route('penjual.produk.index', ['status' => $st]) }}" class="{{ $statusFilter === $st ? 'btn-red' : 'btn-outline' }}" style="padding:7px 12px;font-size:12.5px;">
                {{ $st }} ({{ $counts[$st] ?? 0 }})
            </a>
        @endforeach
    </div>

    @if (auth()->user()->is_verified)
        <a href="{{ route('penjual.produk.create') }}" class="btn-red">
            <i class="fa-solid fa-plus"></i> Tambah Unit Motor
        </a>
    @endif
</div>

<div class="card-clean">
    <form method="GET" action="{{ route('penjual.produk.index') }}" style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;">
        <input type="hidden" name="status" value="{{ $statusFilter }}">
        <input type="text" name="q" value="{{ $q }}" class="form-control" style="max-width:300px;" placeholder="Cari nama, merk, model, warna...">
        <button type="submit" class="btn-dark">Cari</button>
    </form>

    <div style="overflow-x:auto;">
        <table class="clean-table">
            <thead>
                <tr>
                    <th>Unit Motor</th>
                    <th>Model &amp; Warna</th>
                    <th>3D &amp; Surat</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produks as $p)
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <img src="{{ $p->foto ? asset('storage/img-produk/' . $p->foto) : asset('image/no-image.png') }}"
                                     onerror="this.onerror=null;this.src='{{ asset('image/no-image.png') }}';"
                                     style="width:56px;height:46px;object-fit:cover;border-radius:8px;border:1px solid var(--border);">
                                <div>
                                    <strong>{{ $p->nama_motor }}</strong>
                                    <div style="font-size:12px;color:var(--muted);">
                                        {{ $p->merk }} • {{ $p->tahun }} • {{ number_format($p->km, 0, ',', '.') }} km • {{ $p->kapasitas_mesin }} cc
                                    </div>
                                    @if ($p->alasan_tolak)
                                        <div style="font-size:12px;color:var(--red);font-weight:700;margin-top:2px;">
                                            Ditolak: {{ $p->alasan_tolak }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="font-weight:700;">{{ $p->model_motor ?? '-' }}</div>
                            <div style="display:inline-flex;align-items:center;gap:6px;font-size:12.5px;margin-top:2px;">
                                <span style="width:12px;height:12px;border-radius:50%;border:1px solid #cbd5e1;background:{{ $p->warna_hex ?? '#111827' }};display:inline-block;"></span>
                                {{ $p->warna ?? 'Standar' }}
                            </div>
                        </td>
                        <td style="font-size:12px;">
                            <div>
                                @if ($p->model_3d)
                                    <span class="badge-pill badge-blue">3D Aktif</span>
                                @else
                                    <span class="badge-pill badge-gray">Tanpa 3D</span>
                                @endif
                            </div>
                            @if ($p->dokumen_surat)
                                <a href="{{ route('produk.dokumen', $p->id_produk) }}" target="_blank" style="color:var(--red);font-weight:700;display:inline-block;margin-top:4px;">
                                    Lihat Dokumen
                                </a>
                            @endif
                        </td>
                        <td style="font-weight:800;white-space:nowrap;">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge-pill {{ $p->status_iklan === 'Tayang' ? 'badge-green' : ($p->status_iklan === 'Ditolak' ? 'badge-red' : ($p->status_iklan === 'Menunggu Review' ? 'badge-yellow' : 'badge-gray')) }}">
                                {{ $p->status_iklan }}
                            </span>
                        </td>
                        <td style="white-space:nowrap;">
                            @if (auth()->user()->is_verified && !in_array($p->status_iklan, ['Dipesan', 'Terjual'], true))
                                <div class="aksi-wrap">
                                    <a href="{{ route('penjual.produk.edit', $p->id_produk) }}" class="btn-outline" style="padding:6px 10px;font-size:12px;">
                                        <i class="fa-solid fa-pen"></i> Edit
                                    </a>

                                    @if (in_array($p->status_iklan, ['Draft', 'Ditolak', 'Kedaluwarsa'], true))
                                        <form action="{{ route('penjual.produk.submit_review', $p->id_produk) }}" method="POST" style="display:inline;margin:0;">
                                            @csrf
                                            <button type="submit" class="btn-red" style="padding:6px 10px;font-size:12px;">Ajukan Review</button>
                                        </form>
                                    @endif

                                    <form action="{{ route('penjual.produk.destroy', $p->id_produk) }}" method="POST" style="display:inline;margin:0;"
                                          onsubmit="return confirm('Yakin ingin menghapus unit motor {{ addslashes($p->nama_motor) }}? Data dan foto akan dihapus permanen.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-hapus" title="Hapus Unit Motor">
                                            <i class="fa-solid fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span style="font-size:12px;color:var(--muted);">Terkunci</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:24px;">Belum ada unit motor pada kategori ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:16px;">{{ $produks->links() }}</div>
</div>
@endsection
