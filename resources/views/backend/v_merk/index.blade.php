@extends('backend.v_layouts.app')

@section('content')
<style>
    .merk-page { padding: 4px 0 28px; }
    .merk-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; flex-wrap: wrap; margin-bottom: 20px; }
    .merk-head h3 { margin: 0; font-size: 25px; font-weight: 900; color: #111827; }
    .merk-head p { margin: 6px 0 0; font-size: 14px; color: #6b7280; }
    .merk-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 18px; padding: 20px; margin-bottom: 20px; box-shadow: 0 10px 24px rgba(17,24,39,.04); }
    .merk-card h5 { margin: 0 0 14px; font-size: 17px; font-weight: 800; color: #111827; }
    .merk-form-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr auto; gap: 12px; align-items: end; }
    .merk-form-grid label { display: block; font-size: 12.5px; font-weight: 700; color: #374151; margin-bottom: 5px; }
    .merk-input { width: 100%; height: 42px; padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 10px; font-size: 14px; color: #111827; }
    .merk-check { display: flex; align-items: center; gap: 8px; height: 42px; font-size: 13.5px; font-weight: 700; color: #111827; }
    .merk-btn-red { height: 42px; padding: 0 18px; border-radius: 10px; border: none; background: #dc2626; color: #fff; font-weight: 800; font-size: 13.5px; cursor: pointer; white-space: nowrap; }
    .merk-btn-red:hover { background: #b91c1c; }
    .merk-btn-sm { padding: 6px 11px; border-radius: 8px; border: 1px solid #d1d5db; background: #fff; color: #111827; font-size: 12.5px; font-weight: 700; cursor: pointer; }
    .merk-btn-sm.save { background: #111827; border-color: #111827; color: #fff; }
    .merk-btn-sm.del { background: #fff1f2; border-color: #fecdd3; color: #dc2626; }
    .merk-table { width: 100%; border-collapse: collapse; }
    .merk-table th { text-align: left; padding: 11px 12px; font-size: 12px; text-transform: uppercase; color: #6b7280; border-bottom: 2px solid #f3f4f6; }
    .merk-table td { padding: 11px 12px; border-bottom: 1px solid #f3f4f6; vertical-align: middle; font-size: 14px; }
    .merk-pill { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 800; }
    .merk-pill.utama { background: #fee2e2; color: #b91c1c; }
    .merk-pill.lain { background: #f3f4f6; color: #374151; }
    .merk-pill.aktif { background: #dcfce7; color: #166534; }
    .merk-pill.nonaktif { background: #f3f4f6; color: #6b7280; }
    @media (max-width: 900px) { .merk-form-grid { grid-template-columns: 1fr; } }
</style>

<div class="merk-page">
    <div class="merk-head">
        <div>
            <h3>Kelola Merk Motor</h3>
            <p>Daftar merk dikelola langsung dari dashboard tanpa mengubah kode. Merk Utama tampil sebagai tirai utama di Showroom 3D.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success" style="border-radius: 12px;">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" style="border-radius: 12px;">
            <ul style="margin:0;padding-left:18px;">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="merk-card">
        <h5>Tambah Merk Baru</h5>
        <form action="{{ route('backend.merk.store') }}" method="POST" class="merk-form-grid">
            @csrf
            <div>
                <label for="merkNama">Nama Merk</label>
                <input id="merkNama" type="text" name="nama" class="merk-input" placeholder="Contoh: Aprilia, TVS, Alva" value="{{ old('nama') }}" required maxlength="60">
            </div>
            <div>
                <label for="merkUrutan">Urutan</label>
                <input id="merkUrutan" type="number" name="urutan" class="merk-input" value="{{ old('urutan', 50) }}" min="1" max="999">
            </div>
            <label class="merk-check">
                <input type="checkbox" name="is_utama" value="1" {{ old('is_utama') ? 'checked' : '' }}>
                Merk Utama (Tirai 3D)
            </label>
            <label class="merk-check">
                <input type="checkbox" name="aktif" value="1" checked>
                Aktif
            </label>
            <button type="submit" class="merk-btn-red"><i class="fas fa-plus"></i> Tambah Merk</button>
        </form>
    </div>

    <div class="merk-card">
        <h5>Daftar Merk ({{ $merks->count() }})</h5>
        <div class="table-responsive">
            <table class="merk-table">
                <thead>
                    <tr>
                        <th>Nama Merk</th>
                        <th>Urutan</th>
                        <th>Kelompok</th>
                        <th>Unit Tayang / Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($merks as $merk)
                        <tr>
                            <td>
                                <form action="{{ route('backend.merk.update', $merk->id) }}" method="POST" id="merk-edit-{{ $merk->id }}">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="nama" value="{{ $merk->nama }}" class="merk-input" style="max-width: 190px; height: 36px;" required>
                                </form>
                            </td>
                            <td>
                                <input form="merk-edit-{{ $merk->id }}" type="number" name="urutan" value="{{ $merk->urutan }}" class="merk-input" style="max-width: 80px; height: 36px;" min="1" max="999">
                            </td>
                            <td>
                                <label style="display:inline-flex;align-items:center;gap:6px;margin:0;font-weight:700;">
                                    <input form="merk-edit-{{ $merk->id }}" type="checkbox" name="is_utama" value="1" {{ $merk->is_utama ? 'checked' : '' }}>
                                    <span class="merk-pill {{ $merk->is_utama ? 'utama' : 'lain' }}">
                                        {{ $merk->is_utama ? 'Utama' : 'Merk Lainnya' }}
                                    </span>
                                </label>
                            </td>
                            <td><strong>{{ $merk->unit_tayang_count }}</strong> / {{ $merk->total_produk_count }}</td>
                            <td>
                                <label style="display:inline-flex;align-items:center;gap:6px;margin:0;font-weight:700;">
                                    <input form="merk-edit-{{ $merk->id }}" type="checkbox" name="aktif" value="1" {{ $merk->aktif ? 'checked' : '' }}>
                                    <span class="merk-pill {{ $merk->aktif ? 'aktif' : 'nonaktif' }}">
                                        {{ $merk->aktif ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </label>
                            </td>
                            <td>
                                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                    <button form="merk-edit-{{ $merk->id }}" type="submit" class="merk-btn-sm save">Simpan</button>
                                    <form action="{{ route('backend.merk.destroy', $merk->id) }}" method="POST" style="margin:0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="merk-btn-sm del" onclick="return confirm('Hapus / nonaktifkan merk {{ $merk->nama }}?')">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">Belum ada data merk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
