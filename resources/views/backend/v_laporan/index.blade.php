@extends('backend.v_layouts.app')

@section('content')
<div style="padding: 4px 0 28px;">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h3 style="font-size:24px;font-weight:900;color:#111827;margin-bottom:4px;">Laporan Pengguna &amp; Audit Chat</h3>
            <p style="color:#6b7280;margin:0;font-size:13.5px;">Tindak lanjuti laporan pengguna, audit percakapan terkait laporan (tercatat di log), sembunyikan iklan bermasalah, atau blokir akun pelanggar.</p>
        </div>
        <a href="{{ route('backend.refund.index') }}" class="btn btn-danger btn-sm fw-bold" style="border-radius:10px;">
            <i class="fas fa-scale-balanced me-1"></i> Kelola Sengketa &amp; Refund Transaksi
        </a>
    </div>

    <div style="background:#fff;border:1px solid #e5e7eb;border-radius:16px;padding:18px;overflow-x:auto;">
        <table class="table align-middle" style="margin:0;">
            <thead style="background:#f9fafb;font-size:12px;text-transform:uppercase;color:#6b7280;">
                <tr>
                    <th>ID</th>
                    <th>Pelapor</th>
                    <th>Target</th>
                    <th>Alasan &amp; Detail</th>
                    <th>Status</th>
                    <th>Tindakan Admin</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($laporans as $lap)
                    <tr>
                        <td class="fw-bold">#{{ $lap->id }}</td>
                        <td>{{ optional($lap->pelapor)->nama ?? $lap->pelapor_id }}</td>
                        <td>
                            <span class="badge bg-dark">{{ strtoupper($lap->target_tipe) }}</span>
                            <div style="font-size:12.5px;font-weight:700;margin-top:2px;">{{ $lap->target_id }}</div>
                        </td>
                        <td>
                            <strong style="color:#111827;">{{ $lap->alasan }}</strong>
                            @if ($lap->detail)
                                <div style="font-size:12.5px;color:#6b7280;">{{ $lap->detail }}</div>
                            @endif
                            @if ($lap->catatan_admin)
                                <div style="font-size:12px;color:#047857;margin-top:3px;"><i class="fas fa-check-circle"></i> {{ $lap->catatan_admin }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $lap->status === 'selesai' ? 'bg-success' : ($lap->status === 'diproses' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                {{ ucfirst($lap->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-1 align-items-center">
                                <form action="{{ route('backend.laporan_pengguna.status', $lap->id) }}" method="POST" class="d-inline-flex gap-1 align-items-center m-0">
                                    @csrf
                                    <select name="status" class="form-control form-control-sm" style="width:auto;border-radius:8px;">
                                        <option value="baru" {{ $lap->status === 'baru' ? 'selected' : '' }}>Baru</option>
                                        <option value="diproses" {{ $lap->status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                                        <option value="selesai" {{ $lap->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-dark fw-bold" style="border-radius:8px;">Simpan</button>
                                </form>

                                @if ($lap->id_produk || $lap->target_tipe === 'iklan')
                                    <form action="{{ route('backend.laporan_pengguna.hide_ad', $lap->id) }}" method="POST" class="d-inline m-0">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger fw-bold show_confirm" data-konf-delete="Sembunyikan iklan terkait laporan #{{ $lap->id }}" style="border-radius:8px;">
                                            <i class="fas fa-eye-slash"></i> Sembunyikan Iklan
                                        </button>
                                    </form>
                                @endif

                                <form action="{{ route('backend.laporan_pengguna.block_user', $lap->id) }}" method="POST" class="d-inline m-0">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger fw-bold show_confirm" data-konf-delete="Blokir akun terlapor pada laporan #{{ $lap->id }}" style="border-radius:8px;">
                                        <i class="fas fa-user-slash"></i> Blokir Akun
                                    </button>
                                </form>

                                @foreach (($chatMap[$lap->id] ?? collect()) as $chatRel)
                                    <a href="{{ route('backend.laporan_pengguna.inspect_chat', [$lap->id, $chatRel->id]) }}" class="btn btn-sm btn-outline-dark fw-bold" style="border-radius:8px;">
                                        <i class="fas fa-comments"></i> Audit Chat #{{ $chatRel->id }}
                                    </a>
                                @endforeach
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada laporan pengguna.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
