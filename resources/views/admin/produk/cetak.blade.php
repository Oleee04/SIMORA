<style>
    table {
        border-collapse: collapse;
        width: 100%;
        border: 1px solid #ccc;
        font-family: Arial, sans-serif;
        font-size: 13px;
    }

    table tr td,
    table th {
        padding: 7px 8px;
        border: 1px solid #ccc;
    }

    table th {
        background: #111827;
        color: #ffffff;
        text-align: left;
    }
</style>
<table>
    <tr>
        <td align="center" style="border-bottom: none;">
            <img src="{{ asset('image/simora-logo-light.svg') }}" width="180" alt="SIMORA">
        </td>
    </tr>
    <tr>
        <td align="left">
            <strong>Perihal:</strong> {{ $judul }}<br>
            <strong>Periode:</strong> {{ $tanggalAwal }} s/d {{ $tanggalAkhir }}
        </td>
    </tr>
</table>
<p></p>
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Merk</th>
            <th>Nama Motor</th>
            <th>Tahun</th>
            <th>KM</th>
            <th>Status</th>
            <th>Harga</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($cetak as $row)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $row->merk ?? '-' }}</td>
                <td>{{ $row->nama_motor }}</td>
                <td>{{ $row->tahun ?? '-' }}</td>
                <td>{{ $row->km ? number_format($row->km, 0, ',', '.') . ' KM' : '-' }}</td>
                <td>{{ $row->status_iklan ?? $row->status }}</td>
                <td>Rp {{ number_format((float) $row->harga, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7" align="center">Tidak ada data motor pada rentang tanggal ini.</td>
            </tr>
        @endforelse
    </tbody>
</table>
<script>
    window.onload = function () {
        window.print();
    };
</script>
