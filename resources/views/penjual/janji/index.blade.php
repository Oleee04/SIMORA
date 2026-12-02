@extends('penjual.layout')

@section('title', 'Janji Cek Motor')
@section('page_title', 'Permintaan Janji Cek Motor')

@section('content')
<div class="card-clean">
    <div style="overflow-x:auto;">
        <table class="clean-table">
            <thead>
                <tr>
                    <th>Unit Motor</th>
                    <th>Pembeli</th>
                    <th>Jadwal &amp; Lokasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($janjiCeks as $j)
                    <tr>
                        <td style="font-weight:700;">{{ optional($j->produk)->nama_motor ?? '-' }}</td>
                        <td>{{ optional($j->pembeli)->nama ?? '-' }}</td>
                        <td style="font-size:13px;">
                            <div><strong>{{ $j->tanggal_cek }}</strong> pukul {{ $j->jam_cek }}</div>
                            <div style="color:var(--muted);">{{ $j->lokasi_cek }}</div>
                            @if ($j->catatan)
                                <div style="font-size:12px;color:#475569;">Catatan: {{ $j->catatan }}</div>
                            @endif
                            @if ($j->harga_tawaran !== null)
                                <div style="font-size:12px;color:#15803d;font-weight:800;">Harga disepakati: Rp {{ number_format((float) $j->harga_tawaran, 0, ',', '.') }}</div>
                            @else
                                <div style="font-size:12px;color:#9a3412;font-weight:700;">Harga belum disepakati</div>
                            @endif
                        </td>
                        <td>
                            <span class="badge-pill {{ $j->status === 'selesai' ? 'badge-green' : ($j->status === 'disetujui' ? 'badge-blue' : ($j->status === 'dibatalkan' ? 'badge-red' : 'badge-yellow')) }}">
                                {{ ucfirst($j->status) }}
                            </span>
                        </td>
                        <td style="white-space:nowrap;">
                            @if ($j->status === 'menunggu')
                                <form action="{{ route('janji.status', $j->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <input type="hidden" name="status" value="disetujui">
                                    <button type="submit" class="btn-dark" style="padding:5px 10px;font-size:12px;">Setujui</button>
                                </form>
                                <form action="{{ route('janji.status', $j->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <input type="hidden" name="status" value="dibatalkan">
                                    <button type="submit" class="btn-outline" style="padding:5px 10px;font-size:12px;">Tolak</button>
                                </form>
                            @elseif ($j->status === 'disetujui')
                                <form action="{{ route('janji.status', $j->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <input type="hidden" name="status" value="selesai">
                                    <button type="submit" class="btn-red" style="padding:5px 10px;font-size:12px;">Tandai Selesai</button>
                                </form>
                            @else
                                <span style="font-size:12px;color:var(--muted);">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:24px;">Belum ada permintaan janji cek motor.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:16px;">{{ $janjiCeks->links() }}</div>
</div>
@endsection
