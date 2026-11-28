@extends('backend.v_layouts.app')

@section('content')

<style>
    :root {
        --red: #d71920;
        --red-dark: #b9151b;
        --dark: #181818;
        --text: #2b2b2b;
        --muted: #7b7f87;
        --line: #ececec;
        --white: #ffffff;
        --green: #198754;
        --green-bg: #eaf7ef;
        --green-border: #b7e3c6;
        --yellow: #997404;
        --yellow-bg: #fff8db;
        --yellow-border: #ffe69c;
    }

    .topsis-upload-page {
        min-height: calc(100vh - 130px);
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 18px 16px;
    }

    .upload-card {
        width: 100%;
        max-width: 520px;
        background: var(--white);
        border: 1px solid var(--line);
        border-radius: 20px;
        padding: 24px 28px;
        box-shadow: 0 10px 28px rgba(24, 24, 24, 0.06);
    }

    .upload-header {
        text-align: center;
        margin-bottom: 20px;
    }

    .upload-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: #f7f7f7;
        border: 1px solid var(--line);
        color: var(--red);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        margin-bottom: 12px;
    }

    .upload-header h1 {
        margin: 0 0 8px;
        font-size: 22px;
        font-weight: 800;
        color: var(--dark);
    }

    .upload-header p {
        margin: 0 auto;
        max-width: 430px;
        font-size: 13px;
        color: var(--muted);
        line-height: 1.55;
    }

    .brand-text {
        color: var(--red);
        font-weight: 800;
    }

    .form-group-custom {
        margin-bottom: 16px;
    }

    .upload-label {
        font-size: 13px;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 8px;
        display: block;
    }

    .form-control-file-custom {
        width: 100%;
        min-height: 42px;
        border: 1px solid #dddddd;
        border-radius: 12px;
        padding: 8px 10px;
        font-size: 13px;
        color: var(--text);
        background: #ffffff;
    }

    .form-control-file-custom:focus {
        border-color: var(--red);
        outline: none;
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.08);
    }

    .form-control-file-custom.input-is-valid {
        border-color: var(--green);
        box-shadow: 0 0 0 3px rgba(25, 135, 84, 0.08);
    }

    .form-control-file-custom.input-is-invalid {
        border-color: var(--red);
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.08);
    }

    .format-note {
        margin-top: 10px;
        font-size: 12px;
        color: var(--muted);
        line-height: 1.55;
    }

    .format-note strong {
        color: var(--dark);
    }

    .file-validation-message {
        display: none;
        margin-top: 10px;
        border-radius: 12px;
        font-size: 12.5px;
        padding: 10px 12px;
        line-height: 1.5;
    }

    .file-validation-message.show {
        display: block;
    }

    .file-validation-message.success {
        color: var(--green);
        background: var(--green-bg);
        border: 1px solid var(--green-border);
    }

    .file-validation-message.error {
        color: var(--red);
        background: #fff0f0;
        border: 1px solid #f2b8b8;
    }

    .file-validation-message.loading {
        color: var(--muted);
        background: #f7f7f7;
        border: 1px solid var(--line);
    }

    .file-validation-title {
        font-weight: 800;
        margin-bottom: 4px;
    }

    .file-validation-list {
        margin: 6px 0 0;
        padding-left: 18px;
    }

    .btn-red-full {
        width: 100%;
        height: 42px;
        border: none;
        border-radius: 12px;
        background: var(--red);
        color: #ffffff;
        font-size: 14px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: 0.2s ease;
    }

    .btn-red-full:hover:not(:disabled) {
        background: var(--red-dark);
        color: #ffffff;
        transform: translateY(-1px);
    }

    .btn-red-full:disabled {
        background: #d1d5db;
        color: #ffffff;
        cursor: not-allowed;
        transform: none;
    }

    .upload-info {
        margin-top: 15px;
        padding-top: 14px;
        border-top: 1px solid var(--line);
        display: flex;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .info-pill {
        border: 1px solid var(--line);
        border-radius: 999px;
        padding: 6px 11px;
        font-size: 11.5px;
        color: var(--muted);
        background: #ffffff;
    }

    .info-pill strong {
        color: var(--dark);
    }

    .alert {
        border-radius: 12px;
        font-size: 13px;
        padding: 10px 12px;
    }

    @media (max-height: 760px) {
        .topsis-upload-page {
            align-items: flex-start;
            padding-top: 14px;
        }

        .upload-card {
            padding: 20px 26px;
        }

        .upload-icon {
            width: 44px;
            height: 44px;
            font-size: 19px;
            margin-bottom: 9px;
        }

        .upload-header {
            margin-bottom: 16px;
        }

        .upload-header h1 {
            font-size: 21px;
        }

        .upload-header p {
            font-size: 12.5px;
            line-height: 1.45;
        }

        .form-group-custom {
            margin-bottom: 14px;
        }

        .format-note {
            margin-top: 8px;
        }

        .btn-red-full {
            height: 40px;
        }

        .upload-info {
            margin-top: 12px;
            padding-top: 12px;
        }
    }

    @media (max-width: 576px) {
        .topsis-upload-page {
            align-items: flex-start;
            padding: 16px 12px;
        }

        .upload-card {
            padding: 22px 18px;
            border-radius: 18px;
        }

        .upload-header h1 {
            font-size: 20px;
        }
    }
</style>

<div class="container-fluid topsis-upload-page">
    <div class="upload-card">

        <div class="upload-header">
            <div class="upload-icon">
                <i class="fas fa-chart-line"></i>
            </div>

            <h1>Analisis TOPSIS</h1>

            <p>
                Upload file Excel untuk menghitung rekomendasi motor terbaik menggunakan metode TOPSIS
                <span class="brand-text">SIMORA</span>.
            </p>
        </div>

        @if (session('success'))
            <div class="alert alert-success mb-3">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger mb-3">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger mb-3">
                <ul class="mb-0 pl-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            id="topsisUploadForm"
            action="{{ route('backend.topsis.upload') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            <div class="form-group-custom">
                <label for="file_excel" class="upload-label">Pilih File Excel</label>

                <input
                    type="file"
                    name="file_excel"
                    id="file_excel"
                    class="form-control-file-custom"
                    accept=".xlsx,.xls,.csv"
                    required
                >

                <div id="fileValidationMessage" class="file-validation-message"></div>

                <div class="format-note">
                    Format kolom yang digunakan:
                    <strong>NAMA MOTOR, TAHUN, KONDISI, HARGA, KAPASITAS MESIN</strong>.
                    <br>
                    Kondisi hanya boleh:
                    <strong>Perlu Perhatian, Cukup, Baik, Sangat Baik</strong>.
                    <div class="mt-2 d-flex flex-wrap gap-2">
                        <a href="{{ route('backend.topsis.templateExcel') }}" class="btn btn-sm btn-outline-dark fw-bold" style="border-radius:8px;">
                            <i class="fas fa-download me-1"></i> Download Template Excel
                        </a>
                        <a href="{{ route('backend.topsis.kriteria') }}" class="btn btn-sm btn-outline-danger fw-bold" style="border-radius:8px;">
                            <i class="fas fa-sliders me-1"></i> Atur Kriteria &amp; Bobot
                        </a>
                    </div>
                </div>
            </div>

            <button type="submit" id="btnHitung" class="btn btn-red-full" disabled>
                <i class="fas fa-calculator"></i>
                Hitung TOPSIS
            </button>
        </form>

        <div class="upload-info">
            <span class="info-pill">Sumber Data: <strong>Excel</strong></span>
            <span class="info-pill">Metode: <strong>TOPSIS</strong></span>
            <span class="info-pill">Output: <strong>Ranking</strong></span>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('topsisUploadForm');
        const fileInput = document.getElementById('file_excel');
        const btnHitung = document.getElementById('btnHitung');
        const validationMessage = document.getElementById('fileValidationMessage');

        const allowedExtensions = ['xlsx', 'xls', 'csv'];
        const maxFileSize = 5 * 1024 * 1024; // 5 MB

        const expectedHeaders = [
            'NAMA MOTOR',
            'TAHUN',
            'KONDISI',
            'HARGA',
            'KAPASITAS MESIN'
        ];

        const allowedConditions = [
            'PERLU PERHATIAN',
            'CUKUP',
            'BAIK',
            'SANGAT BAIK'
        ];

        function resetValidation() {
            btnHitung.disabled = true;
            fileInput.classList.remove('input-is-valid', 'input-is-invalid');
            validationMessage.className = 'file-validation-message';
            validationMessage.innerHTML = '';
        }

        function showMessage(type, title, details = []) {
            validationMessage.className = 'file-validation-message show ' + type;

            let html = `<div class="file-validation-title">${title}</div>`;

            if (details.length > 0) {
                html += '<ul class="file-validation-list">';
                details.forEach(function (detail) {
                    html += `<li>${detail}</li>`;
                });
                html += '</ul>';
            }

            validationMessage.innerHTML = html;
        }

        function setValid(title, details = []) {
            btnHitung.disabled = false;
            fileInput.classList.remove('input-is-invalid');
            fileInput.classList.add('input-is-valid');
            showMessage('success', title, details);
        }

        function setInvalid(title, details = []) {
            btnHitung.disabled = true;
            fileInput.classList.remove('input-is-valid');
            fileInput.classList.add('input-is-invalid');
            showMessage('error', title, details);
        }

        function setLoading(title) {
            btnHitung.disabled = true;
            fileInput.classList.remove('input-is-valid', 'input-is-invalid');
            showMessage('loading', title);
        }

        function normalizeText(value) {
            return String(value ?? '')
                .trim()
                .replace(/\s+/g, ' ')
                .toUpperCase();
        }

        function normalizeNumberValue(value) {
            if (value === null || value === undefined) {
                return '';
            }

            let text = String(value).trim();

            if (text === '') {
                return '';
            }

            text = text.replace(/\s/g, '');
            text = text.replace(/[^0-9,.-]/g, '');

            if (text === '' || text === '-') {
                return '';
            }

            // Contoh: 16.500.000 atau 16,500,000
            if (/^-?\d{1,3}([.,]\d{3})+$/.test(text)) {
                text = text.replace(/[.,]/g, '');
            } else if (text.includes('.') && text.includes(',')) {
                // Contoh Indonesia: 16.500,50
                if (text.lastIndexOf(',') > text.lastIndexOf('.')) {
                    text = text.replace(/\./g, '').replace(',', '.');
                } else {
                    // Contoh Inggris: 16,500.50
                    text = text.replace(/,/g, '');
                }
            } else if (text.includes(',')) {
                text = text.replace(',', '.');
            }

            return text;
        }

        function isNumericValue(value) {
            const numberText = normalizeNumberValue(value);
            return numberText !== '' && !Number.isNaN(Number(numberText));
        }

        function isIntegerNumericValue(value) {
            if (!isNumericValue(value)) {
                return false;
            }

            return Number.isInteger(Number(normalizeNumberValue(value)));
        }

        function isHeaderMatch(actual, expected) {
            const normalizedActual = normalizeText(actual);
            const normalizedExpected = normalizeText(expected);

            return normalizedActual === normalizedExpected ||
                normalizedActual.includes(normalizedExpected);
        }

        function validateHeader(rows) {
            const errors = [];

            if (!rows.length) {
                errors.push('File kosong atau sheet pertama tidak memiliki data.');
                return errors;
            }

            const header = rows[0];

            expectedHeaders.forEach(function (expectedHeader, index) {
                const actualHeader = header[index] ?? '';

                if (!isHeaderMatch(actualHeader, expectedHeader)) {
                    errors.push(
                        `Kolom ke-${index + 1} harus berisi "${expectedHeader}", sekarang terbaca "${actualHeader || '-'}".`
                    );
                }
            });

            return errors;
        }

        function validateRows(rows) {
            const errors = [];
            let totalDataRows = 0;
            let validRows = 0;

            for (let i = 1; i < rows.length; i++) {
                const row = rows[i] || [];
                const excelRowNumber = i + 1;

                const namaMotor = row[0] ?? '';
                const tahun = row[1] ?? '';
                const kondisi = row[2] ?? '';
                const harga = row[3] ?? '';
                const kapasitas = row[4] ?? '';

                const isEmptyRow =
                    normalizeText(namaMotor) === '' &&
                    normalizeText(tahun) === '' &&
                    normalizeText(kondisi) === '' &&
                    normalizeText(harga) === '' &&
                    normalizeText(kapasitas) === '';

                if (isEmptyRow) {
                    continue;
                }

                totalDataRows++;

                const rowErrors = [];

                if (normalizeText(namaMotor) === '') {
                    rowErrors.push('NAMA MOTOR kosong');
                }

                if (!isIntegerNumericValue(tahun)) {
                    rowErrors.push('TAHUN harus angka bulat');
                }

                if (!allowedConditions.includes(normalizeText(kondisi))) {
                    rowErrors.push('KONDISI harus Perlu Perhatian / Cukup / Baik / Sangat Baik');
                }

                if (!isNumericValue(harga)) {
                    rowErrors.push('HARGA harus angka');
                }

                if (!isIntegerNumericValue(kapasitas)) {
                    rowErrors.push('KAPASITAS MESIN harus angka bulat');
                }

                if (rowErrors.length > 0) {
                    errors.push(`Baris ${excelRowNumber}: ${rowErrors.join(', ')}.`);
                } else {
                    validRows++;
                }
            }

            if (totalDataRows === 0) {
                errors.push('File belum memiliki baris data. Minimal harus ada 1 data motor di bawah header.');
            }

            if (totalDataRows > 0 && validRows === 0) {
                errors.push('Tidak ada satu pun data motor yang valid.');
            }

            return {
                errors,
                totalDataRows,
                validRows
            };
        }

        function validateFile(file) {
            resetValidation();

            if (!file) {
                setInvalid('File belum dipilih.');
                return;
            }

            const extension = file.name.split('.').pop().toLowerCase();

            if (!allowedExtensions.includes(extension)) {
                setInvalid('Format file tidak valid.', [
                    'File harus berformat .xlsx, .xls, atau .csv.'
                ]);
                return;
            }

            if (file.size > maxFileSize) {
                setInvalid('Ukuran file terlalu besar.', [
                    'Maksimal ukuran file adalah 5 MB.'
                ]);
                return;
            }

            if (typeof XLSX === 'undefined') {
                setInvalid('Library pembaca Excel belum termuat.', [
                    'Pastikan koneksi internet aktif atau pindahkan file xlsx.full.min.js ke folder public/js.'
                ]);
                return;
            }

            setLoading('Sedang memeriksa isi file...');

            const reader = new FileReader();

            reader.onload = function (event) {
                try {
                    const data = new Uint8Array(event.target.result);
                    const workbook = XLSX.read(data, {
                        type: 'array'
                    });

                    if (!workbook.SheetNames.length) {
                        setInvalid('File tidak valid.', [
                            'Sheet Excel tidak ditemukan.'
                        ]);
                        return;
                    }

                    const firstSheetName = workbook.SheetNames[0];
                    const firstSheet = workbook.Sheets[firstSheetName];

                    const rows = XLSX.utils.sheet_to_json(firstSheet, {
                        header: 1,
                        defval: '',
                        raw: false
                    });

                    const headerErrors = validateHeader(rows);

                    if (headerErrors.length > 0) {
                        setInvalid('Header file tidak sesuai.', headerErrors);
                        return;
                    }

                    const rowValidation = validateRows(rows);

                    if (rowValidation.errors.length > 0) {
                        const limitedErrors = rowValidation.errors.slice(0, 8);

                        if (rowValidation.errors.length > 8) {
                            limitedErrors.push(`Dan ${rowValidation.errors.length - 8} error lainnya.`);
                        }

                        setInvalid('Isi file belum valid.', limitedErrors);
                        return;
                    }

                    setValid('File valid dan siap dihitung.', [
                        `Ditemukan ${rowValidation.validRows} data motor yang valid.`
                    ]);
                } catch (error) {
                    setInvalid('File gagal dibaca.', [
                        'Pastikan file tidak rusak dan formatnya benar.'
                    ]);
                }
            };

            reader.onerror = function () {
                setInvalid('File gagal dibaca.', [
                    'Silakan pilih ulang file Excel.'
                ]);
            };

            reader.readAsArrayBuffer(file);
        }

        fileInput.addEventListener('change', function () {
            const file = fileInput.files[0];
            validateFile(file);
        });

        form.addEventListener('submit', function (event) {
            if (btnHitung.disabled) {
                event.preventDefault();
                setInvalid('File belum valid.', [
                    'Pilih file Excel yang sesuai terlebih dahulu sebelum menghitung TOPSIS.'
                ]);
            }
        });
    });
</script>

@endsection