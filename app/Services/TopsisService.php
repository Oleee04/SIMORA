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

    /**
     * Profil bobot & sifat kriteria SPK TOPSIS berdasarkan kebutuhan pengguna.
     * Total bobot setiap profil tepat 1.00 (100%) dan tetap memakai rumus TOPSIS yang sama.
     */
    public function getPresetKebutuhan(): array
    {
        return [
            'standar' => [
                'kode' => 'standar',
                'label' => 'Standar SIMORA',
                'ikon' => 'fa-sliders',
                'deskripsi' => 'Menggunakan bobot kriteria resmi yang diatur Admin SIMORA.',
                'kriteria' => null, // pakai default DB
            ],
            'ojol' => [
                'kode' => 'ojol',
                'label' => 'Ojek Online',
                'ikon' => 'fa-motorcycle',
                'deskripsi' => 'Prioritas kondisi mesin tangguh, harga ekonomis, tahun muda, dan CC hemat BBM untuk operasional harian.',
                'kriteria' => [
                    'C1' => ['kode' => 'C1', 'nama' => 'Tahun', 'bobot' => 0.25, 'persentase' => '25%', 'atribut' => 'benefit', 'deskripsi' => 'Unit lebih muda lebih awet untuk jam kerja tinggi.'],
                    'C2' => ['kode' => 'C2', 'nama' => 'Kondisi', 'bobot' => 0.35, 'persentase' => '35%', 'atribut' => 'benefit', 'deskripsi' => 'Kondisi mesin & CVT prima mengurangi biaya servis.'],
                    'C3' => ['kode' => 'C3', 'nama' => 'Harga', 'bobot' => 0.30, 'persentase' => '30%', 'atribut' => 'cost', 'deskripsi' => 'Harga terjangkau mempercepat balik modal.'],
                    'C4' => ['kode' => 'C4', 'nama' => 'Kapasitas', 'bobot' => 0.10, 'persentase' => '10%', 'atribut' => 'cost', 'deskripsi' => 'CC lebih kecil (110-125cc) lebih irit bahan bakar.'],
                ],
            ],
            'harian' => [
                'kode' => 'harian',
                'label' => 'Harian Kuliah/Kerja',
                'ikon' => 'fa-briefcase',
                'deskripsi' => 'Fokus harga paling ramah kantong, praktis dipakai komuter harian, irit BBM, dan mudah dirawat.',
                'kriteria' => [
                    'C1' => ['kode' => 'C1', 'nama' => 'Tahun', 'bobot' => 0.20, 'persentase' => '20%', 'atribut' => 'benefit', 'deskripsi' => 'Usia motor relatif baru dan fitur modern.'],
                    'C2' => ['kode' => 'C2', 'nama' => 'Kondisi', 'bobot' => 0.25, 'persentase' => '25%', 'atribut' => 'benefit', 'deskripsi' => 'Siap pakai tanpa banyak perbaikan.'],
                    'C3' => ['kode' => 'C3', 'nama' => 'Harga', 'bobot' => 0.45, 'persentase' => '45%', 'atribut' => 'cost', 'deskripsi' => 'Budget ekonomis jadi prioritas utama komuter.'],
                    'C4' => ['kode' => 'C4', 'nama' => 'Kapasitas', 'bobot' => 0.10, 'persentase' => '10%', 'atribut' => 'cost', 'deskripsi' => 'Kapasitas ringan dan efisien di kemacetan kota.'],
                ],
            ],
            'lifestyle' => [
                'kode' => 'lifestyle',
                'label' => 'Lifestyle',
                'ikon' => 'fa-star',
                'deskripsi' => 'Mengutamakan tahun terbaru, kondisi bodi & mesin sangat mulus, serta tampilan & performa bergaya.',
                'kriteria' => [
                    'C1' => ['kode' => 'C1', 'nama' => 'Tahun', 'bobot' => 0.35, 'persentase' => '35%', 'atribut' => 'benefit', 'deskripsi' => 'Model dan tahun terbaru lebih kekinian.'],
                    'C2' => ['kode' => 'C2', 'nama' => 'Kondisi', 'bobot' => 0.35, 'persentase' => '35%', 'atribut' => 'benefit', 'deskripsi' => 'Fisik mulus dan terawat menjadi nilai utama.'],
                    'C3' => ['kode' => 'C3', 'nama' => 'Harga', 'bobot' => 0.10, 'persentase' => '10%', 'atribut' => 'cost', 'deskripsi' => 'Harga lebih fleksibel demi kualitas & gaya.'],
                    'C4' => ['kode' => 'C4', 'nama' => 'Kapasitas', 'bobot' => 0.20, 'persentase' => '20%', 'atribut' => 'benefit', 'deskripsi' => 'Kapasitas mesin lebih besar memberi kesan premium.'],
                ],
            ],
            'touring' => [
                'kode' => 'touring',
                'label' => 'Touring',
                'ikon' => 'fa-road',
                'deskripsi' => 'Memprioritaskan kapasitas mesin (CC) besar dan bertenaga, kondisi mesin tangguh, serta nyaman jarak jauh.',
                'kriteria' => [
                    'C1' => ['kode' => 'C1', 'nama' => 'Tahun', 'bobot' => 0.20, 'persentase' => '20%', 'atribut' => 'benefit', 'deskripsi' => 'Usia motor muda lebih andal untuk perjalanan jauh.'],
                    'C2' => ['kode' => 'C2', 'nama' => 'Kondisi', 'bobot' => 0.30, 'persentase' => '30%', 'atribut' => 'benefit', 'deskripsi' => 'Kaki-kaki dan mesin sehat wajib untuk touring.'],
                    'C3' => ['kode' => 'C3', 'nama' => 'Harga', 'bobot' => 0.10, 'persentase' => '10%', 'atribut' => 'cost', 'deskripsi' => 'Harga tetap diperhitungkan secara proporsional.'],
                    'C4' => ['kode' => 'C4', 'nama' => 'Kapasitas', 'bobot' => 0.40, 'persentase' => '40%', 'atribut' => 'benefit', 'deskripsi' => 'CC besar (150cc+) sangat dibutuhkan untuk tenaga di jalan luar kota.'],
                ],
            ],
            'keluarga' => [
                'kode' => 'keluarga',
                'label' => 'Keluarga',
                'ikon' => 'fa-users',
                'deskripsi' => 'Seimbang antara kondisi nyaman & aman untuk boncengan, harga ramah keluarga, tahun muda, dan tenaga cukup.',
                'kriteria' => [
                    'C1' => ['kode' => 'C1', 'nama' => 'Tahun', 'bobot' => 0.20, 'persentase' => '20%', 'atribut' => 'benefit', 'deskripsi' => 'Tahun muda untuk kenyamanan dan keandalan.'],
                    'C2' => ['kode' => 'C2', 'nama' => 'Kondisi', 'bobot' => 0.35, 'persentase' => '35%', 'atribut' => 'benefit', 'deskripsi' => 'Keamanan rem, suspensi, dan mesin jadi prioritas keluarga.'],
                    'C3' => ['kode' => 'C3', 'nama' => 'Harga', 'bobot' => 0.30, 'persentase' => '30%', 'atribut' => 'cost', 'deskripsi' => 'Harga ekonomis sesuai anggaran rumah tangga.'],
                    'C4' => ['kode' => 'C4', 'nama' => 'Kapasitas', 'bobot' => 0.15, 'persentase' => '15%', 'atribut' => 'benefit', 'deskripsi' => 'Tenaga cukup nyaman saat membawa penumpang/barang.'],
                ],
            ],
        ];
    }

    /**
     * Hitung kartu ringkas 5 kebutuhan (Ojek Online, Harian Kuliah/Kerja, Lifestyle, Touring, Keluarga)
     * lengkap dengan pemenang #1 TOPSIS & foto unit asli dari database.
     */
    public function buildNeedCards($produks): array
    {
        $presets = $this->getPresetKebutuhan();
        unset($presets['standar']);

        $matriks = [];
        $produkMap = [];
        $i = 1;
        foreach ($produks as $p) {
            $produkMap[$p->id_produk] = $p;
            $matriks[] = [
                'id_produk' => $p->id_produk,
                'kode_alternatif' => 'A' . $i++,
                'nama_motor' => $p->nama_motor,
                'C1' => $this->nilaiTahun((int) $p->tahun),
                'C2' => $this->nilaiKondisi((string) $p->kondisi),
                'C3' => $this->nilaiHarga((float) $p->harga),
                'C4' => $this->nilaiKapasitas((int) $p->kapasitas_mesin),
            ];
        }

        $cards = [];
        $accentGradients = [
            'ojol' => 'linear-gradient(155deg, #18181b 0%, #27272a 55%, #7f1d1d 100%)',
            'harian' => 'linear-gradient(155deg, #0f172a 0%, #1e293b 55%, #991b1b 100%)',
            'lifestyle' => 'linear-gradient(155deg, #1f1118 0%, #3b0d18 55%, #dc2626 100%)',
            'touring' => 'linear-gradient(155deg, #09090b 0%, #18181b 55%, #b91c1c 100%)',
            'keluarga' => 'linear-gradient(155deg, #111827 0%, #1f2937 55%, #991b1b 100%)',
        ];

        $usedIds = [];
        foreach ($presets as $kode => $pr) {
            $hasil = $this->hitung($matriks, 'card_' . $kode, $pr['kriteria']);
            $top = $hasil['ranking'][0] ?? null;

            // Untuk variasi foto poster agar 5 kartu terlihat beragam, pilih foto dari top 3 jika #1 sudah dipakai kartu lain
            $visualUnit = $top ? ($produkMap[$top['id_produk']] ?? null) : null;
            foreach (array_slice($hasil['ranking'], 0, 5) as $cand) {
                $u = $produkMap[$cand['id_produk']] ?? null;
                if ($u && !in_array($u->id_produk, $usedIds, true)) {
                    $visualUnit = $u;
                    $usedIds[] = $u->id_produk;
                    break;
                }
            }

            $topUnit = $top ? ($produkMap[$top['id_produk']] ?? null) : null;

            $needPosterMap = [
                'ojol' => ['ojek-online.jpg', 'scoopy-coklat.jpg'],
                'harian' => ['harian.jpg', 'all-new-beat-biru-hitam.jpg'],
                'lifestyle' => ['lifestyle.jpg', 'pcx-160-hitam.jpg'],
                'touring' => ['touring.jpg', 'nmax-abs-abu-abu.jpg'],
                'keluarga' => ['keluarga.jpg', 'pcx-160-hitam.jpg'],
            ];

            $fotoUrl = null;
            foreach (($needPosterMap[$kode] ?? []) as $posterFile) {
                if (file_exists(public_path('image/generated-motor/' . $posterFile))) {
                    $fotoUrl = asset('image/generated-motor/' . $posterFile);
                    break;
                }
            }
            if (!$fotoUrl) {
                $fotoUrl = ($visualUnit && $visualUnit->foto)
                    ? asset('storage/img-produk/' . $visualUnit->foto)
                    : asset('image/no-image.png');
            }

            $cards[] = [
                'kode' => $kode,
                'label' => $pr['label'],
                'sub' => $topUnit ? $topUnit->nama_motor : 'Lihat Rekomendasi',
                'skor' => $top ? number_format((float) $top['nilai_preferensi'], 4) : '0.0000',
                'foto' => $fotoUrl,
                'bg' => $accentGradients[$kode] ?? $accentGradients['ojol'],
                'url' => route('spk.rekomendasi', ['kebutuhan' => $kode]),
            ];
        }

        return $cards;
    }
}
