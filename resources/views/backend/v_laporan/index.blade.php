@extends('backend.v_layouts.app')

@section('content')
<div style="padding: 4px 0 28px;">
    <h3 style="font-size:25px;font-weight:900;color:#111827;margin-bottom:6px;">Laporan Iklan &amp; Penjual</h3>
    <p style="color:#6b7280;margin-bottom:18px;">Tinjau laporan dari pengguna untuk menjaga keamanan transaksi di marketplace SIMORA.</p>

    @if (session('success'))
        <div class="alert alert-success" style="border-radius:12px;">{{ session('success') }}</div>
    @endif

    <div style="background:#fff;border:1px solid #e5e7eb;border-radius:16px;padding:18px;overflow-x:auto;">
        <table class="table" style="margin:0;">
            <thead>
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
                        <td>#{{ $lap->id }}</td>
                        <td>{{ optional($lap->pelapor)->nama ?? $lap->pelapor_id }}</td>
                        <td><strong>{{ strtoupper($lap->target_tipe) }}</strong>: {{ $lap->target_id }}</td>
                        <td>
                            <strong>{{ $lap->alasan }}</strong>
                            @if ($lap->detail)<div style="font-size:12.5px;color:#6b7280;">{{ $lap->detail }}</div>@endif
                        </td>
                        <td><span class="badge-soft {{ $lap->status === 'selesai' ? 'success' : 'warning' }}">{{ ucfirst($lap->status) }}</span></td>
                        <td>
                            <form action="{{ route('backend.laporan_pengguna.status', $lap->id) }}" method="POST" style="display:flex;gap:6px;align-items:center;margin:0;">
                                @csrf
                                <select name="status" class="form-control" style="height:34px;font-size:12.5px;width:auto;">
                                    <option value="baru" {{ $lap->status === 'baru' ? 'selected' : '' }}>Baru</option>
                                    <option value="diproses" {{ $lap->status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                                    <option value="selesai" {{ $lap->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-danger">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center">Belum ada laporan pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
