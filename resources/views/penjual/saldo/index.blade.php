@extends('penjual.layout')

@section('title', 'Saldo & Pencairan')
@section('page_title', 'Saldo & Pencairan Dana Showroom')

@section('content')
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:16px;margin-bottom:20px;">
    <div class="card-clean">
        <div style="font-size:12px;font-weight:700;color:var(--muted);text-transform:uppercase;">Saldo Tersedia (Siap Cair)</div>
        <div style="font-size:28px;font-weight:900;color:#15803d;margin-top:6px;">Rp {{ number_format((float) $profile->saldo_tersedia, 0, ',', '.') }}</div>
    </div>
    <div class="card-clean">
        <div style="font-size:12px;font-weight:700;color:var(--muted);text-transform:uppercase;">Dana Ditahan (Escrow Transaksi Berjalan)</div>
        <div style="font-size:28px;font-weight:900;color:#b45309;margin-top:6px;">Rp {{ number_format((float) $profile->saldo_ditahan, 0, ',', '.') }}</div>
    </div>
    <div class="card-clean">
        <div style="font-size:12px;font-weight:700;color:var(--muted);text-transform:uppercase;">Rekening Pencairan</div>
        @if ($profile->hasBankAccount())
            <div style="font-weight:800;font-size:15px;margin-top:6px;">{{ $profile->nama_bank }} — {{ $profile->nomor_rekening }}</div>
            <div style="font-size:13px;color:var(--muted);">a.n. {{ $profile->atas_nama_rekening }}</div>
        @else
            <div style="font-size:13px;color:var(--red);font-weight:700;margin-top:6px;">Belum mengatur rekening bank.</div>
            <a href="{{ route('penjual.rekening') }}" class="btn-outline" style="margin-top:8px;padding:6px 10px;font-size:12px;">Atur Rekening</a>
        @endif
    </div>
</div>

<div class="card-clean" style="margin-bottom:20px;max-width:600px;">
    <h4 style="margin:0 0 8px;font-size:16px;font-weight:800;">Ajukan Pencairan Dana</h4>
    <p style="font-size:13px;color:var(--muted);margin:0 0 14px;">
        Nominal yang diajukan akan langsung dipotong dari Saldo Tersedia untuk mencegah pencairan ganda, lalu ditransfer oleh Admin SIMORA ke rekening showroom Anda.
    </p>
    <form action="{{ route('penjual.saldo.ajukan') }}" method="POST" style="display:flex;gap:10px;align-items:end;flex-wrap:wrap;">
        @csrf
        <div class="form-group" style="margin:0;flex:1;min-width:200px;">
            <label>Nominal Pencairan (Rp)</label>
            <input type="number" name="nominal" class="form-control" min="10000" max="{{ (int) $profile->saldo_tersedia }}" step="1000" value="{{ (int) $profile->saldo_tersedia }}" required>
        </div>
        <button type="submit" class="btn-red" {{ ((float) $profile->saldo_tersedia < 10000 || !$profile->hasBankAccount()) ? 'disabled style=opacity:0.5;cursor:not-allowed;' : '' }}>
            <i class="fa-solid fa-money-bill-transfer"></i> Ajukan Pencairan
        </button>
    </form>
</div>

<div class="card-clean" style="margin-bottom:20px;">
    <h4 style="margin:0 0 12px;font-size:16px;font-weight:800;">Riwayat Pengajuan Pencairan</h4>
    <div style="overflow-x:auto;">
        <table class="clean-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Rekening Tujuan</th>
                    <th>Nominal</th>
                    <th>Status</th>
                    <th>Bukti Transfer</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pencairans as $wd)
                    <tr>
                        <td style="font-weight:800;">{{ $wd->kode_pencairan }}</td>
                        <td>{{ $wd->nama_bank }} {{ $wd->nomor_rekening }} (a.n. {{ $wd->atas_nama_rekening }})</td>
                        <td style="font-weight:800;">Rp {{ number_format((float) $wd->nominal, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge-pill {{ $wd->status === 'selesai' ? 'badge-green' : ($wd->status === 'ditolak' ? 'badge-red' : 'badge-yellow') }}">
                                {{ ucfirst($wd->status) }}
                            </span>
                            @if ($wd->catatan_admin)
                                <div style="font-size:11.5px;color:var(--muted);margin-top:2px;">{{ $wd->catatan_admin }}</div>
                            @endif
                        </td>
                        <td>
                            @if ($wd->bukti_transfer)
                                <a href="{{ asset('storage/bukti-transaksi/' . $wd->bukti_transfer) }}" target="_blank" style="color:var(--red);font-weight:700;">Lihat Bukti</a>
                            @else
                                <span style="color:var(--muted);">-</span>
                            @endif
                        </td>
                        <td style="font-size:12.5px;color:var(--muted);">{{ optional($wd->created_at)->format('d M Y H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:18px;">Belum ada pengajuan pencairan dana.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card-clean">
    <h4 style="margin:0 0 12px;font-size:16px;font-weight:800;">Mutasi Saldo Permanen (Tidak Dapat Dihapus)</h4>
    <div style="overflow-x:auto;">
        <table class="clean-table">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Tipe</th>
                    <th>Nominal</th>
                    <th>Saldo Tersedia</th>
                    <th>Saldo Ditahan</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($ledgers as $lg)
                    <tr>
                        <td style="font-size:12px;color:var(--muted);white-space:nowrap;">{{ optional($lg->created_at)->format('d M Y H:i') }}</td>
                        <td><span class="badge-pill badge-gray">{{ $lg->tipe }}</span></td>
                        <td style="font-weight:800;white-space:nowrap;">Rp {{ number_format((float) $lg->nominal, 0, ',', '.') }}</td>
                        <td style="white-space:nowrap;">Rp {{ number_format((float) $lg->saldo_tersedia_sesudah, 0, ',', '.') }}</td>
                        <td style="white-space:nowrap;">Rp {{ number_format((float) $lg->saldo_ditahan_sesudah, 0, ',', '.') }}</td>
                        <td style="font-size:12.5px;">{{ $lg->keterangan }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:18px;">Belum ada mutasi saldo.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
