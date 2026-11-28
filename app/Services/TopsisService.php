<?php

namespace App\Services;

use App\Models\TopsisKriteria;
use Illuminate\Support\Facades\Schema;

class TopsisService
{
    /**
     * Ambil definisi kriteria aktif dari database (fallback aman ke default C1-C4).
     */
    public function getKriteria(): array
    {
        $defaults = TopsisKriteria::defaultDefinitions();

        try {
            if (Schema::hasTable('topsis_kriterias')) {
                $rows = TopsisKriteria::orderBy('kode')->get();
                if ($rows->count() >= 4) {
                    $map = [];
                    foreach ($rows as $row) {
                        $map[$row->kode] = [
                            'kode' => $row->kode,
                            'nama' => $row->nama,
                            'bobot' => (float) $row->bobot,
                            'persentase' => round(((float) $row->bobot) * 100, 1) . '%',
                            'atribut' => $row->atribut,
                            'deskripsi' => $row->deskripsi,
                        ];
                    }

                    return $map;
                }
            }
        } catch (\Throwable $e) {
            // Fallback ke default jika tabel belum dimigrasi
        }

        $result = [];
        foreach ($defaults as $kode => $item) {
            $result[$kode] = [
                'kode' => $kode,
                'nama' => $item['nama'],
                'bobot' => (float) $item['bobot'],
                'persentase' => round(((float) $item['bobot']) * 100, 1) . '%',
                'atribut' => $item['atribut'],
                'deskripsi' => '',
            ];
        }

        return $result;
    }

    /**
     * Hitung SPK TOPSIS lengkap (Matriks Keputusan, Pembagi, R, Y, A+, A-, D+, D-, V, Ranking).
     * Aman terhadap data kosong, 1 alternatif, dan pembagian dengan nol.
     */
    public function hitung(array $matriksKeputusan, string $sumberData = 'belum_upload', ?array $kriteriaOverride = null): array
    {
        $kriteria = $kriteriaOverride ?? $this->getKriteria();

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

        // 1. Pembagi normalisasi: sqrt(sum(x_ij^2))
        $pembagi = [];
        foreach ($kriteria as $kode => $item) {
            $jumlahKuadrat = 0.0;
            foreach ($matriksKeputusan as $data) {
                $val = (float) ($data[$kode] ?? 0);
                $jumlahKuadrat += $val * $val;
            }
            $pembagi[$kode] = sqrt($jumlahKuadrat);
        }

        // 2. Matriks Normalisasi R (aman dari pembagian nol)
        $normalisasiR = [];
        foreach ($matriksKeputusan as $data) {
            $row = [
                'id_produk' => $data['id_produk'],
                'kode_alternatif' => $data['kode_alternatif'],
                'nama_motor' => $data['nama_motor'],
            ];
            foreach ($kriteria as $kode => $item) {
                $val = (float) ($data[$kode] ?? 0);
                $row[$kode] = $pembagi[$kode] == 0.0 ? 0.0 : $val / $pembagi[$kode];
            }
            $normalisasiR[] = $row;
        }

        // 3. Matriks Normalisasi Terbobot Y = R * W
        $normalisasiY = [];
        foreach ($normalisasiR as $data) {
            $row = [
                'id_produk' => $data['id_produk'],
                'kode_alternatif' => $data['kode_alternatif'],
                'nama_motor' => $data['nama_motor'],
            ];
            foreach ($kriteria as $kode => $item) {
                $row[$kode] = $data[$kode] * (float) $item['bobot'];
            }
            $normalisasiY[] = $row;
        }

        // 4. Solusi Ideal Positif (A+) & Negatif (A-)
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

        // 5. Jarak Euclidean D+ dan D-
        $jarakIdeal = [];
        foreach ($normalisasiY as $data) {
            $dPlus = 0.0;
            $dMinus = 0.0;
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

        // 6. Nilai Preferensi V = D- / (D+ + D-) (aman dari 0/0 termasuk kasus 1 alternatif)
        $preferensi = [];
        foreach ($jarakIdeal as $data) {
            $dPlus = $data['D_plus'];
            $dMinus = $data['D_minus'];
            $denom = $dPlus + $dMinus;
            $nilaiPreferensi = $denom == 0.0 ? 0.0 : $dMinus / $denom;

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

    public function nilaiTahun(int $tahun): int
    {
        if ($tahun <= 2018) return 1;
        if ($tahun === 2019) return 2;
        if ($tahun >= 2020 && $tahun <= 2021) return 3;
        return 4;
    }

    public function nilaiKondisi(string $kondisi): int
    {
        $kondisi = strtolower(trim($kondisi));
        if ($kondisi === 'perlu perhatian') return 1;
        if ($kondisi === 'cukup') return 2;
        if ($kondisi === 'baik') return 3;
        if ($kondisi === 'sangat baik') return 4;
        return 1;
    }

    public function nilaiHarga(float $harga): int
    {
        if ($harga <= 9000000) return 1;
        if ($harga <= 14000000) return 2;
        if ($harga <= 19000000) return 3;
        return 4;
    }

    public function nilaiKapasitas(int $kapasitas): int
    {
        if ($kapasitas <= 110) return 1;
        if ($kapasitas <= 125) return 2;
        if ($kapasitas <= 155) return 3;
        return 4;
    }
}
