@extends('admin.layouts.app')

@section('content')
<div class="adm-header">
    <div>
        <h3 class="adm-title">Review Iklan Motor</h3>
        <p class="adm-subtitle">
            Admin hanya meninjau iklan berstatus Menunggu Review. Pesanan tidak memerlukan persetujuan Admin: Midtrans memverifikasi pembayaran digital secara otomatis, sedangkan pembayaran langsung dikonfirmasi showroom. Proses serah terima juga ditangani showroom. Status stok seperti Dipesan atau Terjual tidak masuk antrean review.
        </p>
    </div>
    <a href="{{ route('backend.produk.index') }}" class="btn btn-dark fw-bold">
        <i class="fas fa-motorcycle me-1"></i> Semua Data Motor
    </a>
</div>

{{-- Tab Filter Status Iklan --}}
<div class="adm-tabs">
    @foreach ($reviewStatuses as $st)
        @php $cnt = $counts[$st] ?? 0; @endphp
        <a href="{{ route('backend.review.index', ['status' => $st, 'q' => $q]) }}"
           class="adm-tab {{ $statusAktif === $st ? 'active' : '' }}">
            <span>{{ $st }}</span>
            <span class="adm-tab-count">{{ $cnt }}</span>
        </a>
    @endforeach
    <a href="{{ route('backend.review.index', ['status' => 'semua', 'q' => $q]) }}"
       class="adm-tab {{ $statusAktif === 'semua' ? 'active' : '' }}">
        <span>Semua</span>
        <span class="adm-tab-count">{{ $totalSemua }}</span>
    </a>
</div>

@if ($errors->any())
    <div class="alert alert-danger" style="border-radius:14px;">
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="adm-card">
    <div class="adm-card-head">
        <h5 class="adm-card-title">Status: {{ $statusAktif === 'semua' ? 'Semua Status' : $statusAktif }} ({{ $items->total() }} unit)</h5>
        <form method="GET" action="{{ route('backend.review.index') }}" class="d-flex gap-2 m-0">
            <input type="hidden" name="status" value="{{ $statusAktif }}">
            <input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Cari motor / penjual..." style="width:230px;">
            <button type="submit" class="btn btn-sm btn-danger fw-bold px-3">Cari</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-3">Unit Motor</th>
                    <th>Penjual &amp; Jenis</th>
                    <th>Dokumen Privat</th>
                    <th class="text-end">Harga</th>
                    <th class="text-center">Status</th>
                    <th class="text-center pe-3">Aksi Review</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $row)
                    <tr>
                        <td class="ps-3">
                            <div class="d-flex align-items-center gap-3">
                                <img
                                    src="{{ $row->foto ? asset('storage/img-produk/' . $row->foto) : asset('image/no-image.png') }}"
                                    onerror="this.onerror=null;this.src='{{ asset('image/no-image.png') }}';"
                                    alt="{{ $row->nama_motor }}"
                                    style="width:54px;height:54px;object-fit:cover;border-radius:12px;border:1px solid rgba(255,255,255,0.10);"
                                >
                                <div>
                                    <div class="fw-bold text-white">{{ $row->nama_motor }}</div>
                                    <div class="text-muted" style="font-size:12px;">
                                        {{ $row->merk }} · {{ $row->model_motor ?? '-' }} · {{ $row->tahun }} · {{ $row->kapasitas_mesin }} cc · Warna: <strong>{{ $row->warna ?? 'Standar' }}</strong> · {{ ucfirst($row->kondisi) }}
                                        @if ($row->model_3d)
                                            · <span class="adm-pill info" style="padding:2px 7px;font-size:10.5px;">3D</span>
                                        @endif
                                    </div>
                                    @if ($row->alasan_tolak)
                                        <div style="font-size:12px;font-weight:600;color:#ff6b78;margin-top:4px;">
                                            <i class="fas fa-circle-exclamation"></i> Alasan tolak: {{ $row->alasan_tolak }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td style="font-size:13px;">
                            <span class="adm-pill neutral mb-1">{{ $row->jenis_iklan ?? 'Showroom' }}</span>
                            <div class="fw-semibold text-white">{{ $row->nama_penjual ?? ($row->user->nama ?? 'Showroom SIMORA') }}</div>
                            @if ($row->kontak_penjual)
                                <div class="text-muted" style="font-size:12px;">WA: {{ $row->kontak_penjual }}</div>
                            @endif
                        </td>
                        <td style="font-size:12px;">
                            @if ($row->nomor_rangka)
                                <div class="fw-bold" style="color:#ff6b78;">No. Rangka: {{ $row->nomor_rangka }}</div>
                            @else
                                <div class="text-muted">No. Rangka: -</div>
                            @endif
                            @if ($row->dokumen_surat)
                                <a href="{{ route('backend.produk.dokumen', $row->id_produk) }}" target="_blank" style="color:#38bdf8;font-weight:700;">
                                    <i class="fas fa-file-shield"></i> Buka Dokumen Surat
                                </a>
                            @else
                                <span class="text-muted">Tanpa lampiran surat</span>
                            @endif
                        </td>
                        <td class="text-end fw-bold text-white" style="white-space:nowrap;">
                            Rp {{ number_format($row->harga, 0, ',', '.') }}
                        </td>
                        <td class="text-center">
                            @php
                                $pillClass = $row->status_iklan === 'Tayang' ? 'success' : ($row->status_iklan === 'Ditolak' ? 'danger' : ($row->status_iklan === 'Menunggu Review' ? 'warning' : 'neutral'));
                            @endphp
                            <span class="adm-pill {{ $pillClass }}">{{ $row->status_iklan }}</span>
                        </td>
                        <td class="text-center pe-3" style="white-space:nowrap;">
                            @if ($row->status_iklan === 'Menunggu Review')
                                <form method="POST" action="{{ route('backend.produk.approve', $row->id_produk) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success fw-bold">
                                        <i class="fas fa-check"></i> Setujui
                                    </button>
                                </form>
                            @endif

                            @if ($row->status_iklan === 'Menunggu Review')
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger fw-bold btn-review-reject"
                                        data-action="{{ route('backend.produk.reject', $row->id_produk) }}"
                                        data-nama="{{ $row->nama_motor }}">
                                    <i class="fas fa-times"></i> Tolak
                                </button>
                            @endif

                            <a href="{{ route('backend.produk.show', $row->id_produk) }}" class="btn btn-sm btn-dark" title="Detail Unit">
                                <i class="far fa-eye"></i>
                            </a>

                            <form method="POST" action="{{ route('backend.produk.destroy', $row->id_produk) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="btn btn-sm btn-danger show_confirm"
                                    data-konf-delete="{{ $row->nama_motor }}"
                                    title="Hapus Iklan / Unit Motor"
                                >
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fas fa-clipboard-check d-block mb-2" style="font-size:28px;color:#52525b;"></i>
                            Tidak ada iklan pada status <strong>{{ $statusAktif }}</strong>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($items->hasPages())
        <div class="adm-card-head" style="border-top:1px solid rgba(255,255,255,0.08);border-bottom:none;">
            <small class="text-muted">Menampilkan {{ $items->firstItem() }}–{{ $items->lastItem() }} dari {{ $items->total() }} iklan</small>
            <div>{{ $items->links('pagination::bootstrap-4') }}</div>
        </div>
    @endif
</div>

{{-- Modal Tolak Iklan --}}
<div id="reviewRejectModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.72);backdrop-filter:blur(4px);z-index:10050;align-items:center;justify-content:center;padding:16px;">
    <div style="background:#16161c;border:1px solid rgba(255,255,255,0.12);border-radius:20px;max-width:480px;width:100%;padding:24px;box-shadow:0 28px 64px rgba(0,0,0,0.7);">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="fw-bold mb-0 text-white">Tolak Iklan Motor</h5>
            <button type="button" id="closeReviewReject" class="btn btn-sm btn-dark"><i class="fas fa-times"></i></button>
        </div>
        <p id="reviewRejectTitle" class="text-muted mb-3" style="font-size:13px;"></p>
        <form method="POST" id="reviewRejectForm" action="">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-bold" style="font-size:13px;">Alasan Penolakan <span style="color:#ff5b6b;">*</span></label>
                <textarea name="alasan_tolak" id="reviewAlasanInput" rows="3" required minlength="5" maxlength="500" class="form-control" placeholder="Tuliskan alasan penolakan minimal 5 karakter..."></textarea>
            </div>
            <div class="d-flex justify-content-end gap-2">
                <button type="button" id="cancelReviewReject" class="btn btn-dark">Batal</button>
                <button type="submit" class="btn btn-danger fw-bold"><i class="fas fa-ban me-1"></i> Tolak Iklan</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('reviewRejectModal');
    const form = document.getElementById('reviewRejectForm');
    const title = document.getElementById('reviewRejectTitle');
    const input = document.getElementById('reviewAlasanInput');

    function closeM() { if (modal) modal.style.display = 'none'; }

    document.querySelectorAll('.btn-review-reject').forEach(function (btn) {
        btn.addEventListener('click', function () {
            form.action = this.getAttribute('data-action');
            title.textContent = 'Unit: ' + (this.getAttribute('data-nama') || '');
            input.value = '';
            modal.style.display = 'flex';
        });
    });

    document.getElementById('closeReviewReject')?.addEventListener('click', closeM);
    document.getElementById('cancelReviewReject')?.addEventListener('click', closeM);
    modal?.addEventListener('click', function (e) { if (e.target === modal) closeM(); });
});
</script>
@endsection
