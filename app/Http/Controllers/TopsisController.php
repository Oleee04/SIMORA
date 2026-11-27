<?php

namespace App\Http\Controllers;

use App\Exports\HasilTopsisExport;
use App\Models\Produk;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class TopsisController extends Controller
{
    public function index()
    {
        $hasil = $this->hitungTopsis([], 'belum_upload');

        return view('backend.v_topsis.index', $hasil);
    }

    /**
     * Halaman Perhitungan Manual SPK Metode TOPSIS (Input Interaktif Baris demi Baris)
     */
    public function manual()
    {
        $kriteria = [
            'C1' => ['nama' => 'Tahun', 'bobot' => 0.2, 'persentase' => '20%', 'atribut' => 'benefit'],
            'C2' => ['nama' => 'Kondisi', 'bobot' => 0.3, 'persentase' => '30%', 'atribut' => 'benefit'],
            'C3' => ['nama' => 'Harga', 'bobot' => 0.4, 'persentase' => '40%', 'atribut' => 'cost'],
            'C4' => ['nama' => 'Kapasitas', 'bobot' => 0.1, 'persentase' => '10%', 'atribut' => 'benefit'],
        ];

        // Ambil produk showroom yang tersedia untuk fitur 'Muat Data Produk'
        $produkDatabase = Produk::orderBy('status', 'asc')
            ->orderBy('updated_at', 'desc')
            ->get()
            ->map(function ($p) {
                return [
                    'id_produk' => $p->id_produk,
                    'nama_motor' => $p->nama_motor,
                    'tahun' => (int) ($p->tahun ?? 2022),
                    'kondisi' => ucfirst(strtolower($p->kondisi ?? 'Baik')),
                    'harga' => (float) ($p->harga ?? 15000000),
                    'kapasitas' => (int) ($p->kapasitas_mesin ?? 125),
                ];
            });

        $hasil = session('hasil_topsis_manual');
        $inputTerakhir = session('input_manual_terakhir', []);

        return view('backend.v_topsis.manual', compact('kriteria', 'produkDatabase', 'hasil', 'inputTerakhir'));
    }

    /**
     * Proses Perhitungan Manual TOPSIS dari Input Form Admin
     */
    public function prosesManual(Request $request)
    {
        $rawAlternatif = $request->input('alternatif', []);

        if (!is_array($rawAlternatif) || count($rawAlternatif) < 2) {
            return redirect()
                ->route('backend.topsis.manual')
                ->withInput()
                ->with('error', 'Perhitungan TOPSIS memerlukan minimal 2 alternatif unit motor untuk perbandingan.');
        }

        $matriksKeputusan = [];
        $errors = [];
        $index = 0;

        foreach ($rawAlternatif as $idx => $row) {
            $namaMotor = trim((string) ($row['nama_motor'] ?? ''));
            if ($namaMotor === '__custom__' || $namaMotor === '') {
                $namaMotor = trim((string) ($row['nama_motor_custom'] ?? ''));
            }
            $tahun = $this->bersihkanAngka($row['tahun'] ?? null);
            $kondisi = trim((string) ($row['kondisi'] ?? ''));
            $harga = $this->bersihkanAngka($row['harga'] ?? null);
            $kapasitas = $this->bersihkanAngka($row['kapasitas'] ?? null);

            // Jika baris benar-benar kosong, lewati
            if ($namaMotor === '' && $tahun === null && $kondisi === '' && $harga === null && $kapasitas === null) {
                continue;
            }

            $barisKe = $idx + 1;
            if ($namaMotor === '') {
                $errors[] = "Baris $barisKe: Silakan pilih motor atau isi nama motor.";
            }
            if ($tahun === null || $tahun < 1990 || $tahun > 2035) {
                $errors[] = "Baris $barisKe: Tahun tidak valid.";
            }
            if (!$this->kondisiValid($kondisi)) {
                $errors[] = "Baris $barisKe: Kondisi harus Perlu Perhatian, Cukup, Baik, atau Sangat Baik.";
            }
            if ($harga === null || $harga <= 0) {
                $errors[] = "Baris $barisKe: Harga harus angka lebih dari 0.";
            }
            if ($kapasitas === null || $kapasitas <= 0) {
                $errors[] = "Baris $barisKe: Kapasitas mesin (CC) harus angka positif.";
            }

            $kodeAlt = 'A' . ($index + 1);

            $matriksKeputusan[] = [
                'id_produk' => $row['id_produk'] ?? $kodeAlt,
                'kode_alternatif' => $kodeAlt,
                'nama_motor' => $namaMotor,
                'tahun_asli' => (int) $tahun,
                'kondisi_asli' => ucfirst(strtolower($kondisi)),
                'harga_asli' => (float) $harga,
                'kapasitas_asli' => (int) $kapasitas,
                'C1' => $this->nilaiTahun((int) $tahun),
                'C2' => $this->nilaiKondisi($kondisi),
                'C3' => $this->nilaiHarga((float) $harga),
                'C4' => $this->nilaiKapasitas((int) $kapasitas),
            ];

            $index++;
        }

        if (!empty($errors)) {
            return redirect()
                ->route('backend.topsis.manual')
                ->withInput()
                ->withErrors($errors)
                ->with('error', 'Terdapat data input yang belum lengkap atau tidak valid.');
        }

        if (count($matriksKeputusan) < 2) {
            return redirect()
                ->route('backend.topsis.manual')
                ->withInput()
                ->with('error', 'Minimal harus mengisi 2 baris data motor yang valid untuk perbandingan TOPSIS.');
        }

        $hasil = $this->hitungTopsis($matriksKeputusan, 'manual');

        session([
            'hasil_topsis_manual' => $hasil,
            'hasil_topsis' => $hasil,
            'input_manual_terakhir' => $rawAlternatif,
        ]);

        return redirect()
            ->route('backend.topsis.manual')
            ->with('success', 'Perhitungan manual TOPSIS berhasil dijalankan! Hasil ranking dan matriks perhitungan dapat dilihat di bawah.');
    }

    /**
     * Reset Hasil Perhitungan Manual
     */
    public function resetManual()
    {
        session()->forget(['hasil_topsis_manual', 'input_manual_terakhir']);

        return redirect()
            ->route('backend.topsis.manual')
            ->with('success', 'Form dan hasil perhitungan manual telah di-reset.');
    }

    /**
     * Halaman Informasi & Edukasi SPK Metode TOPSIS untuk Admin
     */
    public function tentang()
    {
        $kriteria = [
            'C1' => [
                'kode' => 'C1',
                'nama' => 'Tahun Pembuatan',
                'bobot' => 0.2,
                'persentase' => '20%',
                'atribut' => 'benefit',
                'deskripsi' => 'Mempresentasikan usia dan kebaruan unit motor. Semakin muda tahun motor, semakin tinggi nilainya.',
                'subkriteria' => [
                    ['rentang' => '<= 2018', 'nilai' => 1, 'keterangan' => 'Sangat Lama (Kategori lawas)'],
                    ['rentang' => '2019', 'nilai' => 2, 'keterangan' => 'Lama (Usia motor > 4 tahun)'],
                    ['rentang' => '2020 - 2021', 'nilai' => 3, 'keterangan' => 'Baru (Usia motor 2 - 3 tahun)'],
                    ['rentang' => '>= 2022', 'nilai' => 4, 'keterangan' => 'Sangat Baru (Tahun muda / modern)'],
                ]
            ],
            'C2' => [
                'kode' => 'C2',
                'nama' => 'Kondisi Motor',
                'bobot' => 0.3,
                'persentase' => '30%',
                'atribut' => 'benefit',
                'deskripsi' => 'Hasil inspeksi kelayakan mesin, transmisi CVT, kelistrikan, sasis, dan bodi motor.',
                'subkriteria' => [
                    ['rentang' => 'Perlu Perhatian', 'nilai' => 1, 'keterangan' => 'Perlu perbaikan/servis signifikan'],
                    ['rentang' => 'Cukup', 'nilai' => 2, 'keterangan' => 'Mesin standar, lecet pemakaian wajar'],
                    ['rentang' => 'Baik', 'nilai' => 3, 'keterangan' => 'Mesin halus, servis rutin, mulus'],
                    ['rentang' => 'Sangat Baik', 'nilai' => 4, 'keterangan' => 'Kondisi istimewa, orisinil, siap pakai'],
                ]
            ],
            'C3' => [
                'kode' => 'C3',
                'nama' => 'Harga Motor',
                'bobot' => 0.4,
                'persentase' => '40%',
                'atribut' => 'cost',
                'deskripsi' => 'Harga penawaran motor bekas. Sebagai kriteria Cost, harga lebih ekonomis didekatkan ke solusi ideal positif.',
                'subkriteria' => [
                    ['rentang' => '<= Rp 9.000.000', 'nilai' => 1, 'keterangan' => 'Sangat Terjangkau (Budget hemat)'],
                    ['rentang' => 'Rp 9.000.001 - Rp 14.000.000', 'nilai' => 2, 'keterangan' => 'Terjangkau (Ekonomis harian)'],
                    ['rentang' => 'Rp 14.000.001 - Rp 19.000.000', 'nilai' => 3, 'keterangan' => 'Menengah (Matic modern / populer)'],
                    ['rentang' => '> Rp 19.000.000', 'nilai' => 4, 'keterangan' => 'Premium (Kelas maxi / edisi khusus)'],
                ]
            ],
            'C4' => [
                'kode' => 'C4',
                'nama' => 'Kapasitas Mesin (CC)',
                'bobot' => 0.1,
                'persentase' => '10%',
                'atribut' => 'benefit',
                'deskripsi' => 'Kapasitas volume silinder mesin (CC) untuk menunjang performa akselerasi dan mobilitas pengendara.',
                'subkriteria' => [
                    ['rentang' => '<= 110 CC', 'nilai' => 1, 'keterangan' => 'Kompak & Irit BBM'],
                    ['rentang' => '111 - 125 CC', 'nilai' => 2, 'keterangan' => 'Standar Komuter Perkotaan'],
                    ['rentang' => '126 - 155 CC', 'nilai' => 3, 'keterangan' => 'Bertenaga & Nyaman Jarak Jauh'],
                    ['rentang' => '>= 156 CC', 'nilai' => 4, 'keterangan' => 'Performa Tinggi & Touring'],
                ]
            ],
        ];

        return view('backend.v_topsis.tentang', [
            'judul' => 'SPK Metode TOPSIS',
            'subJudul' => 'Panduan & Teori Sistem Pendukung Keputusan Pemilihan Motor Bekas',
            'kriteria' => $kriteria,
        ]);
    }

    public function uploadExcel(Request $request)
    {
        $request->validate(
            [
                'file_excel' => 'required|file|mimes:xlsx,xls,csv|max:5120',
            ],
            [
                'file_excel.required' => 'File Excel wajib dipilih.',
                'file_excel.file' => 'File yang diupload tidak valid.',
                'file_excel.mimes' => 'Format file harus .xlsx, .xls, atau .csv.',
                'file_excel.max' => 'Ukuran file maksimal 5 MB.',
            ]
        );

        $file = $request->file('file_excel');

        try {
            $sheets = Excel::toArray([], $file);
        } catch (\Throwable $e) {
            return redirect()
                ->route('backend.topsis.index')
                ->with('error', 'File gagal dibaca. Pastikan file tidak rusak dan formatnya benar.');
        }

        $rows = $sheets[0] ?? [];

        if (count($rows) < 2) {
            return redirect()
                ->route('backend.topsis.index')
                ->with('error', 'File Excel belum memiliki data. Minimal harus ada header dan 1 baris data motor.');
        }

        $headerErrors = $this->validasiHeaderExcel($rows[0] ?? []);

        if (!empty($headerErrors)) {
            return redirect()
                ->route('backend.topsis.index')
                ->with('error', 'Header file Excel tidak sesuai.')
                ->withErrors($headerErrors);
        }

        $matriksKeputusan = [];
        $invalidRows = [];

        foreach ($rows as $index => $row) {
            // Lewati baris pertama/header
            if ($index === 0) {
                continue;
            }

            /*
                Format Excel:
                Kolom 0 = NAMA MOTOR
                Kolom 1 = TAHUN
                Kolom 2 = KONDISI
                Kolom 3 = HARGA
                Kolom 4 = KAPASITAS MESIN

                Contoh:
                R15 BIRU | 2020 | Baik | 16500000 | 155
            */

            $excelRowNumber = $index + 1;

            $namaMotor = trim((string) ($row[0] ?? ''));
            $tahunRaw = $row[1] ?? null;
            $kondisi = trim((string) ($row[2] ?? ''));
            $hargaRaw = $row[3] ?? null;
            $kapasitasRaw = $row[4] ?? null;

            $tahun = $this->bersihkanAngka($tahunRaw);
            $harga = $this->bersihkanAngka($hargaRaw);
            $kapasitas = $this->bersihkanAngka($kapasitasRaw);

            // Lewati baris kosong
            if (
                $namaMotor === '' &&
                $this->nilaiKosong($tahunRaw) &&
                $kondisi === '' &&
                $this->nilaiKosong($hargaRaw) &&
                $this->nilaiKosong($kapasitasRaw)
            ) {
                continue;
            }

            $rowErrors = [];

            if ($namaMotor === '') {
                $rowErrors[] = 'NAMA MOTOR kosong';
            }

            if ($tahun === null || floor($tahun) != $tahun) {
                $rowErrors[] = 'TAHUN harus angka bulat';
            }

            if (!$this->kondisiValid($kondisi)) {
                $rowErrors[] = 'KONDISI harus Perlu Perhatian / Cukup / Baik / Sangat Baik';
            }

            if ($harga === null) {
                $rowErrors[] = 'HARGA harus angka';
            }

            if ($kapasitas === null || floor($kapasitas) != $kapasitas) {
                $rowErrors[] = 'KAPASITAS MESIN harus angka bulat';
            }

            if (!empty($rowErrors)) {
                $invalidRows[] = 'Baris ' . $excelRowNumber . ': ' . implode(', ', $rowErrors) . '.';
                continue;
            }

            $nomorAlternatif = count($matriksKeputusan) + 1;

            $matriksKeputusan[] = [
                'id_produk' => 'EX' . str_pad((string) $nomorAlternatif, 4, '0', STR_PAD_LEFT),
                'kode_alternatif' => 'A' . $nomorAlternatif,
                'nama_motor' => $namaMotor,

                // Data asli dari Excel
                'tahun_asli' => (int) $tahun,
                'kondisi_asli' => $kondisi,
                'harga_asli' => (float) $harga,
                'kapasitas_asli' => (int) $kapasitas,

                // Konversi otomatis menjadi nilai C1-C4
                'C1' => $this->nilaiTahun((int) $tahun),
                'C2' => $this->nilaiKondisi($kondisi),
                'C3' => $this->nilaiHarga((float) $harga),
                'C4' => $this->nilaiKapasitas((int) $kapasitas),
            ];
        }

        if (!empty($invalidRows)) {
            $limitedErrors = array_slice($invalidRows, 0, 10);

            if (count($invalidRows) > 10) {
                $limitedErrors[] = 'Dan ' . (count($invalidRows) - 10) . ' error lainnya.';
            }

            return redirect()
                ->route('backend.topsis.index')
                ->with('error', 'File Excel belum valid. Perbaiki data yang salah terlebih dahulu.')
                ->withErrors($limitedErrors);
        }

        if (empty($matriksKeputusan)) {
            return redirect()
                ->route('backend.topsis.index')
                ->with('error', 'File Excel tidak memiliki data motor yang valid.');
        }

        $hasil = $this->hitungTopsis($matriksKeputusan, 'excel_mentah');

        session([
            'hasil_topsis_upload' => $hasil,
            'hasil_topsis' => $hasil,
        ]);

        return redirect()
            ->route('backend.topsis.hasil')
            ->with('success', 'File Excel valid, berhasil diupload, dan berhasil dihitung menggunakan metode TOPSIS.');
    }

    public function hasil()
    {
        $hasil = session('hasil_topsis_upload');

        if (!$hasil) {
            return redirect()
                ->route('backend.topsis.index')
                ->with('error', 'Silakan upload file Excel terlebih dahulu.');
        }

        return view('backend.v_topsis.hasil', $hasil);
    }

    public function downloadExcel()
    {
        $hasil = session('hasil_topsis');

        if (!$hasil) {
            return redirect()
                ->route('backend.topsis.index')
                ->with('error', 'Belum ada hasil analisis. Silakan upload file Excel terlebih dahulu.');
        }

        return Excel::download(
            new HasilTopsisExport($hasil),
            'hasil_analisis_topsis.xlsx'
        );
    }

    private function validasiHeaderExcel(array $header): array
    {
        $expectedHeaders = [
            'NAMA MOTOR',
            'TAHUN',
            'KONDISI',
            'HARGA',
            'KAPASITAS MESIN',
        ];

        $errors = [];

        foreach ($expectedHeaders as $index => $expectedHeader) {
            $actualHeader = $header[$index] ?? '';

            $normalizedActual = $this->normalisasiText($actualHeader);
            $normalizedExpected = $this->normalisasiText($expectedHeader);

            $headerValid =
                $normalizedActual === $normalizedExpected ||
                strpos($normalizedActual, $normalizedExpected) !== false;

            if (!$headerValid) {
                $errors[] = 'Kolom ke-' . ($index + 1) .
                    ' harus berisi "' . $expectedHeader .
                    '", sekarang terbaca "' . ($actualHeader ?: '-') . '".';
            }
        }

        return $errors;
    }

    private function nilaiKosong($value): bool
    {
        return trim((string) ($value ?? '')) === '';
    }

    private function normalisasiText($value): string
    {
        return strtoupper(trim(preg_replace('/\s+/', ' ', (string) $value)));
    }

    private function kondisiValid(string $kondisi): bool
    {
        $kondisi = $this->normalisasiText($kondisi);

        return in_array($kondisi, [
            'PERLU PERHATIAN',
            'CUKUP',
            'BAIK',
            'SANGAT BAIK',
        ], true);
    }

    private function bersihkanAngka($value): ?float
    {
        if ($value === null) {
            return null;
        }

        if (is_int($value) || is_float($value)) {
            return (float) $value;
        }

        $text = trim((string) $value);

        if ($text === '') {
            return null;
        }

        $text = preg_replace('/\s+/', '', $text);
        $text = preg_replace('/[^0-9,.\-]/', '', $text);

        if ($text === '' || $text === '-') {
            return null;
        }

        // Contoh: 16.500.000 atau 16,500,000
        if (preg_match('/^-?\d{1,3}([.,]\d{3})+$/', $text)) {
            $text = str_replace(['.', ','], '', $text);
        } elseif (strpos($text, '.') !== false && strpos($text, ',') !== false) {
            // Contoh Indonesia: 16.500,50
            if (strrpos($text, ',') > strrpos($text, '.')) {
                $text = str_replace('.', '', $text);
                $text = str_replace(',', '.', $text);
            } else {
                // Contoh Inggris: 16,500.50
                $text = str_replace(',', '', $text);
            }
        } elseif (strpos($text, ',') !== false) {
            $text = str_replace(',', '.', $text);
        }

        return is_numeric($text) ? (float) $text : null;
    }

    private function hitungTopsis(array $matriksKeputusan, string $sumberData = 'belum_upload'): array
    {
        $kriteria = [
            'C1' => [
                'nama' => 'Tahun',
                'bobot' => 0.2,
                'atribut' => 'benefit',
            ],
            'C2' => [
                'nama' => 'Kondisi',
                'bobot' => 0.3,
                'atribut' => 'benefit',
            ],
            'C3' => [
                'nama' => 'Harga',
                'bobot' => 0.4,
                'atribut' => 'cost',
            ],
            'C4' => [
                'nama' => 'Kapasitas',
                'bobot' => 0.1,
                'atribut' => 'benefit',
            ],
        ];

        if (count($matriksKeputusan) === 0) {
            return [
                'sumberData' => $sumberData,
                'kriteria' => $kriteria,
                'matriksKeputusan' => [],
                'pembagi' => [],
                'normalisasiR' => [],
                'normalisasiY' => [],
                'idealPositif' => [],
                'idealNegatif' => [],
                'jarakIdeal' => [],
                'ranking' => [],
            ];
        }

        $pembagi = [];

        foreach ($kriteria as $kode => $item) {
            $jumlahKuadrat = 0;

            foreach ($matriksKeputusan as $data) {
                $jumlahKuadrat += pow($data[$kode], 2);
            }

            $pembagi[$kode] = sqrt($jumlahKuadrat);
        }

        $normalisasiR = [];

        foreach ($matriksKeputusan as $data) {
            $row = [
                'id_produk' => $data['id_produk'],
                'kode_alternatif' => $data['kode_alternatif'],
                'nama_motor' => $data['nama_motor'],
            ];

            foreach ($kriteria as $kode => $item) {
                $row[$kode] = $pembagi[$kode] == 0
                    ? 0
                    : $data[$kode] / $pembagi[$kode];
            }

            $normalisasiR[] = $row;
        }

        $normalisasiY = [];

        foreach ($normalisasiR as $data) {
            $row = [
                'id_produk' => $data['id_produk'],
                'kode_alternatif' => $data['kode_alternatif'],
                'nama_motor' => $data['nama_motor'],
            ];

            foreach ($kriteria as $kode => $item) {
                $row[$kode] = $data[$kode] * $item['bobot'];
            }

            $normalisasiY[] = $row;
        }

        $idealPositif = [];
        $idealNegatif = [];

        foreach ($kriteria as $kode => $item) {
            $nilaiKolom = array_column($normalisasiY, $kode);

            if ($item['atribut'] === 'benefit') {
                $idealPositif[$kode] = max($nilaiKolom);
                $idealNegatif[$kode] = min($nilaiKolom);
            } else {
                $idealPositif[$kode] = min($nilaiKolom);
                $idealNegatif[$kode] = max($nilaiKolom);
            }
        }

        $jarakIdeal = [];

        foreach ($normalisasiY as $data) {
            $dPlus = 0;
            $dMinus = 0;

            foreach ($kriteria as $kode => $item) {
                $dPlus += pow($data[$kode] - $idealPositif[$kode], 2);
                $dMinus += pow($data[$kode] - $idealNegatif[$kode], 2);
            }

            $jarakIdeal[] = [
                'id_produk' => $data['id_produk'],
                'kode_alternatif' => $data['kode_alternatif'],
                'nama_motor' => $data['nama_motor'],
                'D_plus' => sqrt($dPlus),
                'D_minus' => sqrt($dMinus),
            ];
        }

        $preferensi = [];

        foreach ($jarakIdeal as $data) {
            $dPlus = $data['D_plus'];
            $dMinus = $data['D_minus'];

            $nilaiPreferensi = ($dPlus + $dMinus) == 0
                ? 0
                : $dMinus / ($dPlus + $dMinus);

            $preferensi[] = [
                'id_produk' => $data['id_produk'],
                'kode_alternatif' => $data['kode_alternatif'],
                'nama_motor' => $data['nama_motor'],
                'D_plus' => $dPlus,
                'D_minus' => $dMinus,
                'nilai_preferensi' => $nilaiPreferensi,
            ];
        }

        usort($preferensi, function (array $a, array $b): int {
            return $b['nilai_preferensi'] <=> $a['nilai_preferensi'];
        });

        $ranking = [];
        $no = 1;

        foreach ($preferensi as $data) {
            $ranking[] = [
                'ranking' => $no++,
                'id_produk' => $data['id_produk'],
                'kode_alternatif' => $data['kode_alternatif'],
                'nama_motor' => $data['nama_motor'],
                'D_plus' => $data['D_plus'],
                'D_minus' => $data['D_minus'],
                'nilai_preferensi' => $data['nilai_preferensi'],
            ];
        }

        return [
            'sumberData' => $sumberData,
            'kriteria' => $kriteria,
            'matriksKeputusan' => $matriksKeputusan,
            'pembagi' => $pembagi,
            'normalisasiR' => $normalisasiR,
            'normalisasiY' => $normalisasiY,
            'idealPositif' => $idealPositif,
            'idealNegatif' => $idealNegatif,
            'jarakIdeal' => $jarakIdeal,
            'ranking' => $ranking,
        ];
    }

    private function nilaiTahun(int $tahun): int
    {
        if ($tahun <= 2018) {
            return 1;
        } elseif ($tahun === 2019) {
            return 2;
        } elseif ($tahun >= 2020 && $tahun <= 2021) {
            return 3;
        } elseif ($tahun >= 2022) {
            return 4;
        }

        return 1;
    }

    private function nilaiKondisi(string $kondisi): int
    {
        $kondisi = strtolower(trim($kondisi));

        if ($kondisi === 'perlu perhatian') {
            return 1;
        } elseif ($kondisi === 'cukup') {
            return 2;
        } elseif ($kondisi === 'baik') {
            return 3;
        } elseif ($kondisi === 'sangat baik') {
            return 4;
        }

        return 1;
    }

    private function nilaiHarga(float $harga): int
    {
        if ($harga <= 9000000) {
            return 1;
        } elseif ($harga >= 9000001 && $harga <= 14000000) {
            return 2;
        } elseif ($harga >= 14000001 && $harga <= 19000000) {
            return 3;
        } elseif ($harga > 19000000) {
            return 4;
        }

        return 1;
    }

    private function nilaiKapasitas(int $kapasitas): int
    {
        if ($kapasitas <= 110) {
            return 1;
        } elseif ($kapasitas >= 111 && $kapasitas <= 125) {
            return 2;
        } elseif ($kapasitas >= 126 && $kapasitas <= 155) {
            return 3;
        } elseif ($kapasitas >= 156) {
            return 4;
        }

        return 1;
    }
}