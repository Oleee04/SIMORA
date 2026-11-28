@extends('backend.v_layouts.app')

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
        <div>
            <h3 class="fw-bold mb-1" style="color:#111827;">Review Iklan Motor</h3>
            <p class="text-muted mb-0" style="font-size:13.5px;">
                Periksa kelayakan data motor, warna, foto asli, dan dokumen surat privat sebelum menayangkan iklan ke marketplace. Admin tidak mengubah harga atau isi iklan.
            </p>
        </div>
        <a href="{{ route('backend.produk.index') }}" class="btn btn-dark fw-bold" style="border-radius:12px;">
            <i class="fas fa-motorcycle me-1"></i> Semua Data Motor
        </a>
    </div>

    {{-- Tab Filter Status Iklan --}}
    <div class="d-flex flex-wrap gap-2 mb-3">
        @foreach (\App\Models\Produk::STATUS_IKLAN_LIST as $st)
            @php $cnt = $counts[$st] ?? 0; @endphp
            <a href="{{ route('backend.review.index', ['status' => $st, 'q' => $q]) }}"
               class="btn btn-sm fw-bold {{ $statusAktif === $st ? 'btn-danger text-white' : 'btn-light border text-dark' }}"
               style="border-radius:999px;padding:6px 14px;">
                {{ $st }}
                <span class="badge {{ $statusAktif === $st ? 'bg-white text-danger' : 'bg-dark text-white' }} ms-1">{{ $cnt }}</span>
            </a>
        @endforeach
        <a href="{{ route('backend.review.index', ['status' => 'semua', 'q' => $q]) }}"
           class="btn btn-sm fw-bold {{ $statusAktif === 'semua' ? 'btn-dark text-white' : 'btn-light border text-dark' }}"
           style="border-radius:999px;padding:6px 14px;">
            Semua <span class="badge bg-secondary ms-1">{{ $totalSemua }}</span>
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" style="border-radius:12px;">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm" style="border-radius:18px;border:1px solid #e5e7eb !important;">
        <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2 py-3" style="border-radius:18px 18px 0 0;">
            <strong style="color:#111827;font-size:15px;">Status: {{ $statusAktif === 'semua' ? 'Semua Status' : $statusAktif }} ({{ $items->total() }} unit)</strong>
            <form method="GET" action="{{ route('backend.review.index') }}" class="d-flex gap-2" style="margin:0;">
                <input type="hidden" name="status" value="{{ $statusAktif }}">
                <input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Cari motor / penjual..." style="width:220px;border-radius:10px;">
                <button type="submit" class="btn btn-sm btn-danger fw-bold" style="border-radius:10px;">Cari</button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead style="background:#f9fafb;font-size:12px;text-transform:uppercase;color:#6b7280;">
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
                                        style="width:54px;height:54px;object-fit:cover;border-radius:12px;border:1px solid #e5e7eb;"
                                    >
                                    <div>
                                        <div class="fw-bold" style="color:#111827;">{{ $row->nama_motor }}</div>
                                        <div class="text-muted" style="font-size:12px;">
                                            {{ $row->merk }} · {{ $row->model_motor ?? '-' }} · {{ $row->tahun }} · {{ $row->kapasitas_mesin }} cc · Warna: <strong>{{ $row->warna ?? 'Standar' }}</strong> · {{ ucfirst($row->kondisi) }}
                                            @if ($row->model_3d)
                                                · <span class="badge bg-info text-dark">3D</span>
                                            @endif
                                        </div>
                                        @if ($row->alasan_tolak)
                                            <div class="text-danger mt-1" style="font-size:12px;font-weight:600;">
                                                <i class="fas fa-circle-exclamation"></i> Alasan tolak: {{ $row->alasan_tolak }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td style="font-size:13px;">
                                <span class="badge bg-dark mb-1">{{ $row->jenis_iklan ?? 'Showroom' }}</span>
                                <div class="fw-semibold">{{ $row->nama_penjual ?? ($row->user->nama ?? 'Showroom SIMORA') }}</div>
                                @if ($row->kontak_penjual)
                                    <div class="text-muted" style="font-size:12px;">WA: {{ $row->kontak_penjual }}</div>
                                @endif
                            </td>
                            <td style="font-size:12px;">
                                @if ($row->nomor_rangka)
                                    <div class="fw-bold text-danger">No. Rangka: {{ $row->nomor_rangka }}</div>
                                @else
                                    <div class="text-muted">No. Rangka: -</div>
                                @endif
                                @if ($row->dokumen_surat)
                                    <a href="{{ route('backend.produk.dokumen', $row->id_produk) }}" target="_blank" class="text-danger fw-bold text-decoration-underline">
                                        <i class="fas fa-file-shield"></i> Buka Dokumen Surat
                                    </a>
                                @else
                                    <span class="text-muted">Tanpa lampiran surat</span>
                                @endif
                            </td>
                            <td class="text-end fw-bold" style="color:#111827;white-space:nowrap;">
                                Rp {{ number_format($row->harga, 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $row->status_iklan === 'Tayang' ? 'bg-success' : ($row->status_iklan === 'Ditolak' ? 'bg-danger' : ($row->status_iklan === 'Menunggu Review' ? 'bg-warning text-dark' : 'bg-secondary')) }}">
                                    {{ $row->status_iklan }}
                                </span>
                            </td>
                            <td class="text-center pe-3" style="white-space:nowrap;">
                                @if (in_array($row->status_iklan, ['Menunggu Review', 'Ditolak', 'Draft'], true))
                                    <form method="POST" action="{{ route('backend.produk.approve', $row->id_produk) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success fw-bold" style="border-radius:10px;">
                                            <i class="fas fa-check"></i> Setujui
                                        </button>
                                    </form>
                                @endif

                                @if (in_array($row->status_iklan, ['Menunggu Review', 'Tayang'], true))
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger fw-bold btn-review-reject"
                                            data-action="{{ route('backend.produk.reject', $row->id_produk) }}"
                                            data-nama="{{ $row->nama_motor }}"
                                            style="border-radius:10px;">
                                        <i class="fas fa-times"></i> Tolak
                                    </button>
                                @endif

                                <a href="{{ route('backend.produk.edit', $row->id_produk) }}" class="btn btn-sm btn-light border" style="border-radius:10px;" title="Edit">
                                    <i class="far fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-clipboard-check d-block mb-2" style="font-size:28px;color:#d1d5db;"></i>
                                Tidak ada iklan pada status <strong>{{ $statusAktif }}</strong>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($items->hasPages())
            <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                <small class="text-muted">Menampilkan {{ $items->firstItem() }}–{{ $items->lastItem() }} dari {{ $items->total() }} iklan</small>
                <div>{{ $items->links('pagination::bootstrap-4') }}</div>
            </div>
        @endif
    </div>
</div>

{{-- Modal Tolak Iklan --}}
<div id="reviewRejectModal" style="display:none;position:fixed;inset:0;background:rgba(17,24,39,0.55);z-index:10050;align-items:center;justify-content:center;padding:16px;">
    <div style="background:#ffffff;border-radius:18px;max-width:480px;width:100%;padding:22px;box-shadow:0 24px 60px rgba(0,0,0,0.28);">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="fw-bold mb-0" style="color:#111827;">Tolak Iklan Motor</h5>
            <button type="button" id="closeReviewReject" class="btn btn-sm btn-light"><i class="fas fa-times"></i></button>
        </div>
        <p id="reviewRejectTitle" class="text-muted mb-3" style="font-size:13px;"></p>
        <form method="POST" id="reviewRejectForm" action="">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-bold" style="font-size:13px;">Alasan Penolakan <span class="text-danger">*</span></label>
                <textarea name="alasan_tolak" id="reviewAlasanInput" rows="3" required minlength="5" maxlength="500" class="form-control" placeholder="Tuliskan alasan penolakan minimal 5 karakter..."></textarea>
            </div>
            <div class="d-flex justify-content-end gap-2">
                <button type="button" id="cancelReviewReject" class="btn btn-light border">Batal</button>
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
