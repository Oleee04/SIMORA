@extends('backend.v_layouts.app')

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
        <div>
            <h3 class="fw-bold mb-1" style="color:#111827;">Pencairan Dana Showroom &amp; Komisi Platform</h3>
            <p class="text-muted mb-0" style="font-size:13.5px;">
                Verifikasi pengajuan pencairan saldo showroom, transfer ke rekening tujuan, dan unggah bukti transfer.
            </p>
        </div>

        <form action="{{ route('backend.komisi.update') }}" method="POST" class="d-flex align-items-center gap-2 bg-white border rounded-3 px-3 py-2">
            @csrf
            <label class="fw-bold mb-0" style="font-size:13px;white-space:nowrap;">Komisi Platform (%):</label>
            <input type="number" name="komisi_persen" step="0.1" min="0" max="25" value="{{ $komisiPersen }}" class="form-control form-control-sm" style="width:80px;">
            <button type="submit" class="btn btn-dark btn-sm fw-bold">Simpan</button>
        </form>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius:16px;border:1px solid #e5e7eb !important;">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead style="background:#f9fafb;font-size:12px;text-transform:uppercase;color:#6b7280;">
                    <tr>
                        <th class="ps-3">Kode &amp; Tanggal</th>
                        <th>Showroom</th>
                        <th>Rekening Tujuan</th>
                        <th class="text-end">Nominal</th>
                        <th class="text-center">Status</th>
                        <th class="pe-3">Proses Admin</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pencairans as $wd)
                        <tr>
                            <td class="ps-3">
                                <div class="fw-bold">{{ $wd->kode_pencairan }}</div>
                                <div class="text-muted" style="font-size:12px;">{{ optional($wd->created_at)->format('d M Y H:i') }}</div>
                            </td>
                            <td class="fw-semibold">{{ optional($wd->penjual)->nama ?? $wd->id_user }}</td>
                            <td style="font-size:13px;">
                                <strong>{{ $wd->nama_bank }}</strong> — {{ $wd->nomor_rekening }}<br>
                                <span class="text-muted">a.n. {{ $wd->atas_nama_rekening }}</span>
                            </td>
                            <td class="text-end fw-bold" style="white-space:nowrap;">Rp {{ number_format((float) $wd->nominal, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <span class="badge {{ $wd->status === 'selesai' ? 'bg-success' : ($wd->status === 'ditolak' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                    {{ ucfirst($wd->status) }}
                                </span>
                                @if ($wd->bukti_transfer)
                                    <div class="mt-1">
                                        <a href="{{ asset('storage/bukti-transaksi/' . $wd->bukti_transfer) }}" target="_blank" class="text-danger fw-bold" style="font-size:12px;">Bukti Transfer</a>
                                    </div>
                                @endif
                            </td>
                            <td class="pe-3">
                                @if ($wd->status === 'menunggu')
                                    <form action="{{ route('backend.pencairan.approve', $wd->id) }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column gap-1 mb-2">
                                        @csrf
                                        <input type="file" name="bukti_transfer" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm" required>
                                        <input type="text" name="catatan_admin" class="form-control form-control-sm" placeholder="Catatan transfer (opsional)">
                                        <button type="submit" class="btn btn-success btn-sm fw-bold">Konfirmasi Transfer &amp; Selesai</button>
                                    </form>
                                    <form action="{{ route('backend.pencairan.reject', $wd->id) }}" method="POST" class="d-flex gap-1">
                                        @csrf
                                        <input type="text" name="catatan_admin" class="form-control form-control-sm" placeholder="Alasan tolak..." required>
                                        <button type="submit" class="btn btn-outline-danger btn-sm fw-bold">Tolak</button>
                                    </form>
                                @else
                                    <span class="text-muted" style="font-size:12px;">Diproses oleh {{ optional($wd->admin)->nama ?? $wd->diproses_oleh }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pengajuan pencairan dana.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $pencairans->links() }}</div>
    </div>
</div>
@endsection
