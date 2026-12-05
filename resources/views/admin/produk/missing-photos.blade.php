@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card" style="border:1px solid #e5e7eb;border-radius:18px;box-shadow:0 12px 30px rgba(17,24,39,.06);">
        <div class="card-body" style="padding:24px;">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:14px;flex-wrap:wrap;margin-bottom:18px;">
                <div>
                    <h3 style="margin:0;color:#111827;font-size:22px;font-weight:900;">Pembersihan Produk Showroom Tanpa Foto</h3>
                    <p style="margin:7px 0 0;color:#6b7280;">
                        Foto utama kosong atau file foto utama tidak ditemukan. Produk yang memiliki riwayat pesanan atau berstatus Dipesan/Terjual akan dilindungi.
                    </p>
                </div>
                <a href="{{ route('backend.produk.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Produk
                </a>
            </div>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-bottom:20px;">
                <div style="padding:16px;border:1px solid #e5e7eb;border-radius:14px;background:#f9fafb;">
                    <div style="font-size:12px;color:#6b7280;font-weight:700;">Produk tanpa foto utama</div>
                    <strong style="display:block;margin-top:5px;font-size:26px;color:#111827;">{{ $missingCount }}</strong>
                </div>
                <div style="padding:16px;border:1px solid #fecaca;border-radius:14px;background:#fff1f2;">
                    <div style="font-size:12px;color:#b91c1c;font-weight:700;">Siap dihapus</div>
                    <strong style="display:block;margin-top:5px;font-size:26px;color:#b91c1c;">{{ $deletableProducts->count() }}</strong>
                </div>
                <div style="padding:16px;border:1px solid #fde68a;border-radius:14px;background:#fffbeb;">
                    <div style="font-size:12px;color:#92400e;font-weight:700;">Dilindungi: riwayat pesanan</div>
                    <strong style="display:block;margin-top:5px;font-size:26px;color:#92400e;">{{ $historyProtectedCount }}</strong>
                </div>
                <div style="padding:16px;border:1px solid #bfdbfe;border-radius:14px;background:#eff6ff;">
                    <div style="font-size:12px;color:#1d4ed8;font-weight:700;">Dilindungi: status Dipesan/Terjual</div>
                    <strong style="display:block;margin-top:5px;font-size:26px;color:#1d4ed8;">{{ $statusProtectedCount }}</strong>
                </div>
            </div>

            @if ($missingCount === 0)
                <div class="alert alert-success" style="margin:0;">
                    Tidak ada produk showroom yang kehilangan foto utama.
                </div>
            @elseif ($deletableProducts->isNotEmpty())
                <div style="max-height:420px;overflow:auto;border:1px solid #e5e7eb;border-radius:12px;margin-bottom:20px;">
                    <table class="table table-striped" style="margin:0;">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Showroom</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($deletableProducts as $product)
                                <tr>
                                    <td>
                                        <strong>{{ $product->nama_motor }}</strong>
                                        <div style="font-size:12px;color:#6b7280;">ID: {{ $product->id_produk }}</div>
                                    </td>
                                    <td>{{ $product->nama_penjual ?: $product->id_user }}</td>
                                    <td>{{ $product->status_iklan ?: $product->status ?: '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <form action="{{ route('backend.produk.delete_missing_photos') }}" method="POST"
                      onsubmit="return confirm('Hapus permanen {{ $deletableProducts->count() }} produk showroom tanpa foto yang tercantum? Produk dengan riwayat pesanan tetap dilindungi.');"
                      style="padding:18px;border:1px solid #fecaca;border-radius:14px;background:#fffafa;">
                    @csrf
                    <label for="cleanupConfirmation" style="display:block;font-weight:800;color:#111827;margin-bottom:7px;">
                        Untuk mengonfirmasi, ketik <span style="color:#b91c1c;">HAPUS</span>
                    </label>
                    <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
                        <input type="text" name="confirmation" id="cleanupConfirmation" class="form-control"
                               autocomplete="off" required placeholder="Ketik HAPUS" style="max-width:260px;">
                        <button type="submit" class="btn btn-danger" style="font-weight:800;">
                            <i class="fas fa-trash"></i> Hapus {{ $deletableProducts->count() }} Produk
                        </button>
                    </div>
                    @error('confirmation')
                        <div style="margin-top:8px;color:#b91c1c;font-size:13px;font-weight:700;">{{ $message }}</div>
                    @enderror
                    <p style="margin:10px 0 0;color:#6b7280;font-size:12px;">
                        Penghapusan permanen mencakup data produk, foto galeri, dan file terkait yang tersimpan.
                    </p>
                </form>
            @else
                <div class="alert alert-info" style="margin:0;">
                    Semua produk showroom tanpa foto yang ditemukan memiliki riwayat pesanan atau status Dipesan/Terjual, sehingga tetap dipertahankan.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
