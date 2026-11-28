@extends('backend.v_layouts.app')

@section('content')
<div class="adm-header">
    <div>
        <h3 class="adm-title">Laporan Pengguna &amp; Audit Chat</h3>
        <p class="adm-subtitle">
            Tindak lanjuti laporan pengguna, audit percakapan terkait laporan (tercatat di log), sembunyikan iklan bermasalah, atau blokir akun pelanggar.
        </p>
    </div>
    <a href="{{ route('backend.refund.index') }}" class="btn btn-danger fw-bold">
        <i class="fas fa-scale-balanced me-1"></i> Kelola Sengketa &amp; Refund
    </a>
</div>

<div class="adm-card">
    <div class="adm-card-head">
        <h5 class="adm-card-title">Daftar Laporan Masuk</h5>
        <span class="adm-pill neutral">{{ $laporans->count() }} laporan</span>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-3">ID</th>
                    <th>Pelapor</th>
                    <th>Target</th>
                    <th>Alasan &amp; Detail</th>
                    <th>Status</th>
                    <th class="pe-3">Tindakan Admin</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($laporans as $lap)
                    <tr>
                        <td class="ps-3 fw-bold text-white">#{{ $lap->id }}</td>
                        <td class="text-white">{{ optional($lap->pelapor)->nama ?? $lap->pelapor_id }}</td>
                        <td>
                            <span class="adm-pill neutral">{{ strtoupper($lap->target_tipe) }}</span>
                            <div style="font-size:12.5px;font-weight:700;margin-top:4px;color:#e4e4e7;">{{ $lap->target_id }}</div>
                        </td>
                        <td>
                            <strong class="text-white">{{ $lap->alasan }}</strong>
                            @if ($lap->detail)
                                <div class="text-muted" style="font-size:12.5px;">{{ $lap->detail }}</div>
                            @endif
                            @if ($lap->catatan_admin)
                                <div style="font-size:12px;color:#34d399;margin-top:4px;"><i class="fas fa-check-circle"></i> {{ $lap->catatan_admin }}</div>
                            @endif
                        </td>
                        <td>
                            @php
                                $lapClass = $lap->status === 'selesai' ? 'success' : ($lap->status === 'diproses' ? 'warning' : 'danger');
                            @endphp
                            <span class="adm-pill {{ $lapClass }}">{{ ucfirst($lap->status) }}</span>
                        </td>
                        <td class="pe-3">
                            <div class="d-flex flex-wrap gap-1 align-items-center">
                                <form action="{{ route('backend.laporan_pengguna.status', $lap->id) }}" method="POST" class="d-inline-flex gap-1 align-items-center m-0">
                                    @csrf
                                    <select name="status" class="form-control form-control-sm" style="width:auto;">
                                        <option value="baru" {{ $lap->status === 'baru' ? 'selected' : '' }}>Baru</option>
                                        <option value="diproses" {{ $lap->status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                                        <option value="selesai" {{ $lap->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-dark fw-bold">Simpan</button>
                                </form>

                                @if ($lap->id_produk || $lap->target_tipe === 'iklan')
                                    <form action="{{ route('backend.laporan_pengguna.hide_ad', $lap->id) }}" method="POST" class="d-inline m-0">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger fw-bold show_confirm" data-konf-delete="Sembunyikan iklan terkait laporan #{{ $lap->id }}">
                                            <i class="fas fa-eye-slash"></i> Sembunyikan Iklan
                                        </button>
                                    </form>
                                @endif

                                <form action="{{ route('backend.laporan_pengguna.block_user', $lap->id) }}" method="POST" class="d-inline m-0">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger fw-bold show_confirm" data-konf-delete="Blokir akun terlapor pada laporan #{{ $lap->id }}">
                                        <i class="fas fa-user-slash"></i> Blokir Akun
                                    </button>
                                </form>

                                @foreach (($chatMap[$lap->id] ?? collect()) as $chatRel)
                                    <a href="{{ route('backend.laporan_pengguna.inspect_chat', [$lap->id, $chatRel->id]) }}" class="btn btn-sm btn-dark fw-bold">
                                        <i class="fas fa-comments"></i> Audit Chat #{{ $chatRel->id }}
                                    </a>
                                @endforeach
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fas fa-flag d-block mb-2" style="font-size:28px;color:#52525b;"></i>
                            Belum ada laporan pengguna.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
