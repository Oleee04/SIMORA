@extends('penjual.layout')

@section('title', 'Rekening Bank Showroom')
@section('page_title', 'Rekening Bank Showroom')

@section('content')
<div class="card-clean" style="max-width:680px;">
    <h3 style="margin:0 0 6px;font-size:18px;font-weight:800;">Rekening Tujuan Pencairan Dana</h3>
    <p style="margin:0 0 18px;font-size:13.5px;color:var(--muted);">
        Dana hasil penjualan motor yang sudah dikonfirmasi pembeli akan masuk ke Saldo Showroom dan dicairkan oleh Admin SIMORA ke rekening di bawah ini.
    </p>

    <form action="{{ route('penjual.rekening.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Bank *</label>
            <select name="nama_bank" class="form-control" required>
                <option value="">-- Pilih Bank --</option>
                @foreach (['BCA', 'Mandiri', 'BNI', 'BRI', 'BSI', 'CIMB Niaga', 'Permata', 'Danamon', 'OCBC NISP'] as $bank)
                    <option value="{{ $bank }}" {{ old('nama_bank', $profile->nama_bank) === $bank ? 'selected' : '' }}>{{ $bank }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Nomor Rekening *</label>
            <input type="text" name="nomor_rekening" class="form-control" value="{{ old('nomor_rekening', $profile->nomor_rekening) }}" placeholder="Contoh: 1234567890" required>
        </div>

        <div class="form-group">
            <label>Nama Pemilik Rekening (Sesuai Buku Tabungan) *</label>
            <input type="text" name="atas_nama_rekening" class="form-control" value="{{ old('atas_nama_rekening', $profile->atas_nama_rekening) }}" placeholder="Contoh: PT BISMILLAH S.KOM" required>
        </div>

        <button type="submit" class="btn-red">
            <i class="fa-solid fa-building-columns"></i> Simpan Rekening Bank
        </button>
    </form>
</div>
@endsection
