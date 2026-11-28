@extends('backend.v_layouts.app')

@section('content')
<style>
    .merk-page { padding: 4px 0 28px; }
    .merk-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; flex-wrap: wrap; margin-bottom: 22px; }
    .merk-head h3 { margin: 0; font-size: 26px; font-weight: 900; color: #ffffff; letter-spacing: -0.4px; }
    .merk-head p { margin: 6px 0 0; font-size: 14px; color: #9ca3af; }
    .merk-card {
        background: #16161c;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 20px;
        padding: 22px;
        margin-bottom: 20px;
        box-shadow: 0 14px 34px rgba(0, 0, 0, 0.35);
    }
    .merk-card h5 { margin: 0 0 16px; font-size: 17px; font-weight: 800; color: #ffffff; }
    .merk-form-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr auto; gap: 14px; align-items: end; }
    .merk-form-grid label { display: block; font-size: 12.5px; font-weight: 700; color: #cbd5e1; margin-bottom: 6px; }
    .merk-input {
        width: 100%;
        height: 42px;
        padding: 8px 14px;
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 12px;
        font-size: 14px;
        background: #101014;
        color: #ffffff;
    }
    .merk-input:focus { outline: none; border-color: #e11d2e; box-shadow: 0 0 0 3px rgba(225, 29, 46, 0.2); }
    .merk-check {
        display: inline-flex !important;
        align-items: center;
        gap: 8px;
        height: 42px;
        margin-bottom: 0 !important;
        font-size: 13.5px;
        font-weight: 700;
        color: #e5e7eb;
        cursor: pointer;
    }
    .merk-check input[type="checkbox"],
    .merk-table input[type="checkbox"] {
        width: 16px;
        height: 16px;
        accent-color: #e11d2e;
        cursor: pointer;
    }
    .merk-btn-red {
        height: 42px;
        padding: 0 20px;
        border-radius: 12px;
        border: none;
        background: #e11d2e;
        color: #ffffff;
        font-weight: 800;
        font-size: 13.5px;
        cursor: pointer;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: background .18s ease;
    }
    .merk-btn-red:hover { background: #be123c; }
    .merk-btn-sm {
        padding: 7px 13px;
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.14);
        background: rgba(255, 255, 255, 0.06);
        color: #ffffff;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        transition: all .18s ease;
    }
    .merk-btn-sm.save {
        background: rgba(255, 255, 255, 0.10);
        border-color: rgba(255, 255, 255, 0.18);
        color: #ffffff;
    }
    .merk-btn-sm.save:hover {
        background: #e11d2e;
        border-color: #e11d2e;
    }
    .merk-btn-sm.del {
        background: rgba(225, 29, 46, 0.14);
        border-color: rgba(225, 29, 46, 0.35);
        color: #ff6b78;
    }
    .merk-btn-sm.del:hover {
        background: #e11d2e;
        border-color: #e11d2e;
        color: #ffffff;
    }
    .merk-table { width: 100%; border-collapse: collapse; }
    .merk-table th {
        text-align: left;
        padding: 13px 14px;
        font-size: 11.5px;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #9ca3af;
        background: #101014;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    .merk-table th:first-child { border-radius: 12px 0 0 12px; }
    .merk-table th:last-child { border-radius: 0 12px 12px 0; }
    .merk-table td {
        padding: 13px 14px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        vertical-align: middle;
        font-size: 14px;
        color: #e5e7eb;
    }
    .merk-table tbody tr:hover { background: rgba(255, 255, 255, 0.025); }
    .merk-table tbody tr:last-child td { border-bottom: none; }
    .merk-pill {
        display: inline-block;
        padding: 4px 11px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
    }
    .merk-pill.utama { background: rgba(225, 29, 46, 0.18); color: #ff6b78; border: 1px solid rgba(225, 29, 46, 0.35); }
    .merk-pill.lain { background: rgba(255, 255, 255, 0.07); color: #cbd5e1; border: 1px solid rgba(255, 255, 255, 0.12); }
    .merk-pill.aktif { background: rgba(16, 185, 129, 0.16); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.32); }
    .merk-pill.nonaktif { background: rgba(255, 255, 255, 0.06); color: #9ca3af; border: 1px solid rgba(255, 255, 255, 0.10); }
    @media (max-width: 900px) { .merk-form-grid { grid-template-columns: 1fr; } }
</style>

<div class="merk-page">
    <div class="merk-head">
        <div>
            <h3>Kelola Merk Motor</h3>
            <p>Kelola daftar merk motor untuk katalog marketplace dan filter pencarian pelanggan.</p>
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
                Merk Utama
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
