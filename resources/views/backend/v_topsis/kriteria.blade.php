@extends('backend.v_layouts.app')

@section('content')
<div class="adm-header">
    <div>
        <h3 class="adm-title">Kriteria &amp; Bobot SPK TOPSIS</h3>
        <p class="adm-subtitle">
            Kelola bobot dan atribut (Benefit / Cost) untuk perhitungan rekomendasi motor. Total bobot seluruh kriteria wajib tepat <strong>1.00 (100%)</strong>.
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('backend.topsis.manual') }}" class="btn btn-dark fw-bold">
            <i class="fas fa-calculator me-1"></i> Hitung Manual
        </a>
        <a href="{{ route('backend.topsis.index') }}" class="btn btn-dark fw-bold">
            <i class="fas fa-file-excel me-1"></i> Upload Excel
        </a>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger" style="border-radius:14px;">
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="adm-card">
    <div class="adm-card-head">
        <h5 class="adm-card-title">Konfigurasi Bobot Kriteria</h5>
        <div style="font-size:13px;font-weight:700;color:#cbd5e1;">
            Total Bobot:
            <span id="totalBobotBadge" class="adm-pill success ms-1">1.00 (100%)</span>
        </div>
    </div>
    <div class="adm-card-body">
        <form method="POST" action="{{ route('backend.topsis.kriteria.update') }}" id="kriteriaForm">
            @csrf
            @method('PUT')

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width:90px;">Kode</th>
                            <th>Nama Kriteria</th>
                            <th style="width:170px;">Bobot (0.01 - 1.00)</th>
                            <th style="width:240px;">Atribut</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kriterias as $k)
                            <tr>
                                <td><span class="adm-pill danger">{{ $k->kode }}</span></td>
                                <td>
                                    <input type="text" name="kriteria[{{ $k->kode }}][nama]" value="{{ old('kriteria.' . $k->kode . '.nama', $k->nama) }}" class="form-control fw-bold" required maxlength="100">
                                </td>
                                <td>
                                    <input type="number" step="0.01" min="0.01" max="1" name="kriteria[{{ $k->kode }}][bobot]" value="{{ old('kriteria.' . $k->kode . '.bobot', number_format((float) $k->bobot, 2, '.', '')) }}" class="form-control bobot-input fw-bold" required>
                                </td>
                                <td>
                                    <select name="kriteria[{{ $k->kode }}][atribut]" class="form-control fw-bold" required>
                                        <option value="benefit" {{ old('kriteria.' . $k->kode . '.atribut', $k->atribut) === 'benefit' ? 'selected' : '' }}>Benefit (Makin tinggi makin baik)</option>
                                        <option value="cost" {{ old('kriteria.' . $k->kode . '.atribut', $k->atribut) === 'cost' ? 'selected' : '' }}>Cost (Makin rendah makin baik)</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="kriteria[{{ $k->kode }}][deskripsi]" value="{{ old('kriteria.' . $k->kode . '.deskripsi', $k->deskripsi) }}" class="form-control" maxlength="255">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end flex-wrap gap-2 mt-4 pt-3 border-top">
                <button type="submit" name="reset_default" value="1" class="btn btn-dark fw-bold">
                    <i class="fas fa-rotate-left me-1"></i> Reset Default (20/30/40/10%)
                </button>
                <button type="submit" class="btn btn-danger fw-bold px-4">
                    <i class="fas fa-save me-1"></i> Simpan Kriteria &amp; Bobot
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputs = document.querySelectorAll('.bobot-input');
    const badge = document.getElementById('totalBobotBadge');

    function updateTotal() {
        let sum = 0;
        inputs.forEach(function (inp) {
            sum += parseFloat(inp.value) || 0;
        });
        const ok = Math.abs(sum - 1.0) <= 0.001;
        badge.textContent = sum.toFixed(2) + ' (' + Math.round(sum * 100) + '%)';
        badge.className = 'adm-pill ms-1 ' + (ok ? 'success' : 'danger');
    }

    inputs.forEach(function (inp) { inp.addEventListener('input', updateTotal); });
    updateTotal();
});
</script>
@endsection
