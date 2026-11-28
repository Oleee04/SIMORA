@extends('backend.v_layouts.app')

@section('content')
<div class="adm-header">
    <div>
        <h3 class="adm-title">Pencairan Dana Showroom &amp; Komisi</h3>
        <p class="adm-subtitle">
            Verifikasi pengajuan pencairan saldo showroom, transfer ke rekening tujuan, dan unggah bukti transfer.
        </p>
    </div>

    <form action="{{ route('backend.komisi.update') }}" method="POST" class="d-flex align-items-center gap-2 px-3 py-2" style="background:#15151b;border:1px solid rgba(255,255,255,0.10);border-radius:14px;">
        @csrf
        <label class="fw-bold mb-0" style="font-size:12.5px;white-space:nowrap;color:#cbd5e1;">Komisi Platform (%):</label>
        <input type="number" name="komisi_persen" step="0.1" min="0" max="25" value="{{ $komisiPersen }}" class="form-control form-control-sm" style="width:82px;">
        <button type="submit" class="btn btn-danger btn-sm fw-bold">Simpan</button>
    </form>
</div>

<div class="adm-card">
    <div class="adm-card-head">
        <h5 class="adm-card-title">Daftar Pengajuan Pencairan</h5>
        <span class="adm-pill neutral">{{ $pencairans->total() }} pengajuan</span>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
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
                            <div class="fw-bold text-white">{{ $wd->kode_pencairan }}</div>
                            <div class="text-muted" style="font-size:12px;">{{ optional($wd->created_at)->format('d M Y H:i') }}</div>
                        </td>
                        <td class="fw-semibold text-white">{{ optional($wd->penjual)->nama ?? $wd->id_user }}</td>
                        <td style="font-size:13px;">
                            <strong class="text-white">{{ $wd->nama_bank }}</strong> — {{ $wd->nomor_rekening }}<br>
                            <span class="text-muted">a.n. {{ $wd->atas_nama_rekening }}</span>
                        </td>
                        <td class="text-end fw-bold text-white" style="white-space:nowrap;">Rp {{ number_format((float) $wd->nominal, 0, ',', '.') }}</td>
                        <td class="text-center">
                            @php
                                $wdClass = $wd->status === 'selesai' ? 'success' : ($wd->status === 'ditolak' ? 'danger' : 'warning');
                            @endphp
                            <span class="adm-pill {{ $wdClass }}">{{ ucfirst($wd->status) }}</span>
                            @if ($wd->bukti_transfer)
                                <div class="mt-1">
                                    <a href="{{ asset('storage/bukti-transaksi/' . $wd->bukti_transfer) }}" target="_blank" style="color:#38bdf8;font-size:12px;font-weight:700;">Bukti Transfer</a>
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
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="fas fa-money-bill-transfer d-block mb-2" style="font-size:28px;color:#52525b;"></i>
                            Belum ada pengajuan pencairan dana.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($pencairans->hasPages())
        <div class="adm-card-head" style="border-top:1px solid rgba(255,255,255,0.08);border-bottom:none;">
            {{ $pencairans->links() }}
        </div>
    @endif
</div>
@endsection
