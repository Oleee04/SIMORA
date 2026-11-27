@extends('v_layouts.app')

@section('content')
<div class="produk-page" style="max-width:860px;margin:8px auto 36px;">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:18px;">
        <h2 style="margin:0;font-size:28px;font-weight:900;color:#111;">Pencarian <span style="color:#dc2626;">Tersimpan</span></h2>
        <a href="{{ route('produk.all') }}" class="btn-cari-katalog" style="text-decoration:none;">Cari Motor Lagi</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success" style="border-radius:12px;">{{ session('success') }}</div>
    @endif

    @forelse ($items as $item)
        <div style="background:#fff;border:1.5px solid #e5e7eb;border-radius:14px;padding:15px 18px;margin-bottom:10px;display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap;">
            <div>
                <strong style="display:block;font-size:16px;color:#111;">{{ $item->nama }}</strong>
                <div style="font-size:13px;color:#475569;margin-top:4px;">
                    @foreach ((array) $item->query_params as $k => $v)
                        <span style="display:inline-block;background:#f3f4f6;padding:2px 8px;border-radius:6px;margin-right:6px;font-weight:700;">{{ $k }}: {{ $v }}</span>
                    @endforeach
                </div>
            </div>
            <div style="display:flex;gap:8px;">
                <a href="{{ $item->buildUrl() }}" class="btn-cari-katalog" style="min-height:38px;padding:6px 14px;font-size:13px;text-decoration:none;">Lihat Hasil</a>
                <form action="{{ route('pencarian.simpan.destroy', $item->id) }}" method="POST" style="margin:0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-reset-katalog" style="min-height:38px;padding:6px 12px;font-size:13px;">Hapus</button>
                </form>
            </div>
        </div>
    @empty
        <div class="empty-produk">
            <i class="fa fa-bookmark-o"></i>
            <h3>Belum Ada Pencarian Tersimpan</h3>
            <p>Gunakan tombol "Simpan Pencarian Ini" di halaman daftar motor agar Anda bisa membuka kembali filter favorit dengan satu klik.</p>
        </div>
    @endforelse
</div>
@endsection
