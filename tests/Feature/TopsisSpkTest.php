<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\TopsisService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class TopsisSpkTest extends TestCase
{
    use DatabaseTransactions;

    public function test_topsis_calculation_matches_hand_calculated_values(): void
    {
        $service = new TopsisService();

        // 3 alternatif dengan nilai konversi 1-4 yang mudah dicek manual:
        // A1: Tahun 2023 (C1=4), Sangat Baik (C2=4), Harga 16jt (C3=3), 110cc (C4=1)
        // A2: Tahun 2022 (C1=4), Baik (C2=3),        Harga 21.5jt (C3=4), 155cc (C4=3)
        // A3: Tahun 2019 (C1=2), Cukup (C2=2),       Harga 7jt (C3=1), 125cc (C4=2)
        $matriks = [
            [
                'id_produk' => 'T1', 'kode_alternatif' => 'A1', 'nama_motor' => 'ALL NEW BEAT',
                'C1' => $service->nilaiTahun(2023),
                'C2' => $service->nilaiKondisi('Sangat Baik'),
                'C3' => $service->nilaiHarga(16000000),
                'C4' => $service->nilaiKapasitas(110),
            ],
            [
                'id_produk' => 'T2', 'kode_alternatif' => 'A2', 'nama_motor' => 'NMAX CONN',
                'C1' => $service->nilaiTahun(2022),
                'C2' => $service->nilaiKondisi('Baik'),
                'C3' => $service->nilaiHarga(21500000),
                'C4' => $service->nilaiKapasitas(155),
            ],
            [
                'id_produk' => 'T3', 'kode_alternatif' => 'A3', 'nama_motor' => 'VARIO 125',
                'C1' => $service->nilaiTahun(2019),
                'C2' => $service->nilaiKondisi('Cukup'),
                'C3' => $service->nilaiHarga(7000000),
                'C4' => $service->nilaiKapasitas(125),
            ],
        ];

        $kriteria = [
            'C1' => ['nama' => 'Tahun', 'bobot' => 0.2, 'atribut' => 'benefit'],
            'C2' => ['nama' => 'Kondisi', 'bobot' => 0.3, 'atribut' => 'benefit'],
            'C3' => ['nama' => 'Harga', 'bobot' => 0.4, 'atribut' => 'cost'],
            'C4' => ['nama' => 'Kapasitas', 'bobot' => 0.1, 'atribut' => 'benefit'],
        ];

        $resManual = $service->hitung($matriks, 'manual', $kriteria);
        $resExcel = $service->hitung($matriks, 'excel_mentah', $kriteria);

        // Hitungan manual pembagi:
        // C1: sqrt(16+16+4) = sqrt(36) = 6.0
        // C2: sqrt(16+9+4)  = sqrt(29)
        // C3: sqrt(9+16+1)  = sqrt(26)
        // C4: sqrt(1+9+4)   = sqrt(14)
        $this->assertEqualsWithDelta(6.0, $resManual['pembagi']['C1'], 0.0001);
        $this->assertEqualsWithDelta(sqrt(29), $resManual['pembagi']['C2'], 0.0001);
        $this->assertEqualsWithDelta(sqrt(26), $resManual['pembagi']['C3'], 0.0001);
        $this->assertEqualsWithDelta(sqrt(14), $resManual['pembagi']['C4'], 0.0001);

        // Cek normalisasi terbobot Y untuk A1:
        $y1C1 = (4 / 6.0) * 0.2;
        $y1C2 = (4 / sqrt(29)) * 0.3;
        $y1C3 = (3 / sqrt(26)) * 0.4;
        $y1C4 = (1 / sqrt(14)) * 0.1;
        $this->assertEqualsWithDelta($y1C1, $resManual['normalisasiY'][0]['C1'], 0.0001);
        $this->assertEqualsWithDelta($y1C2, $resManual['normalisasiY'][0]['C2'], 0.0001);
        $this->assertEqualsWithDelta($y1C3, $resManual['normalisasiY'][0]['C3'], 0.0001);
        $this->assertEqualsWithDelta($y1C4, $resManual['normalisasiY'][0]['C4'], 0.0001);

        // Ideal Positif (C1/C2/C4 max, C3 min) & Negatif (C1/C2/C4 min, C3 max)
        $this->assertEqualsWithDelta((4 / 6.0) * 0.2, $resManual['idealPositif']['C1'], 0.0001);
        $this->assertEqualsWithDelta((1 / sqrt(26)) * 0.4, $resManual['idealPositif']['C3'], 0.0001);
        $this->assertEqualsWithDelta((4 / sqrt(26)) * 0.4, $resManual['idealNegatif']['C3'], 0.0001);

        // Hasil manual dan upload Excel HARUS 100% sama untuk data yang sama
        $this->assertEquals($resManual['ranking'], $resExcel['ranking']);
        $this->assertCount(3, $resManual['ranking']);
        $this->assertSame(1, $resManual['ranking'][0]['ranking']);
    }

    public function test_topsis_handles_empty_single_alternative_and_zero_division(): void
    {
        $service = new TopsisService();

        // 1. Data kosong
        $empty = $service->hitung([], 'manual');
        $this->assertSame([], $empty['ranking']);

        // 2. Satu alternatif (D+ = 0, D- = 0 -> V = 0 tanpa division by zero)
        $single = $service->hitung([
            ['id_produk' => 'S1', 'kode_alternatif' => 'A1', 'nama_motor' => 'SINGLE', 'C1' => 3, 'C2' => 3, 'C3' => 2, 'C4' => 2],
        ], 'manual');
        $this->assertCount(1, $single['ranking']);
        $this->assertSame(0.0, $single['ranking'][0]['nilai_preferensi']);

        // 3. Pembagian dengan nol (semua nilai 0)
        $zeros = $service->hitung([
            ['id_produk' => 'Z1', 'kode_alternatif' => 'A1', 'nama_motor' => 'ZERO 1', 'C1' => 0, 'C2' => 0, 'C3' => 0, 'C4' => 0],
            ['id_produk' => 'Z2', 'kode_alternatif' => 'A2', 'nama_motor' => 'ZERO 2', 'C1' => 0, 'C2' => 0, 'C3' => 0, 'C4' => 0],
        ], 'manual');
        $this->assertCount(2, $zeros['ranking']);
        $this->assertSame(0.0, $zeros['ranking'][0]['nilai_preferensi']);
    }

    public function test_admin_can_manage_topsis_criteria_with_validation_and_download_template(): void
    {
        $admin = User::create([
            'id_user' => 'UT899',
            'nama' => 'Admin SPK Test',
            'email' => 'admin_spk_test@simora.test',
            'password' => bcrypt('Secret#123'),
            'role' => '0',
            'status' => 1,
            'hp' => '081234567890',
        ]);

        // Halaman kriteria & download template
        $this->actingAs($admin)->get(route('backend.topsis.kriteria'))->assertStatus(200);
        $this->actingAs($admin)->get(route('backend.topsis.templateExcel'))->assertStatus(200);

        // Tolak jika total bobot != 1.00
        $this->actingAs($admin)->put(route('backend.topsis.kriteria.update'), [
            'kriteria' => [
                'C1' => ['nama' => 'Tahun', 'bobot' => 0.50, 'atribut' => 'benefit'],
                'C2' => ['nama' => 'Kondisi', 'bobot' => 0.50, 'atribut' => 'benefit'],
                'C3' => ['nama' => 'Harga', 'bobot' => 0.50, 'atribut' => 'cost'],
                'C4' => ['nama' => 'Kapasitas', 'bobot' => 0.10, 'atribut' => 'benefit'],
            ],
        ])->assertSessionHasErrors('total_bobot');

        // Terima jika total bobot == 1.00
        $this->actingAs($admin)->put(route('backend.topsis.kriteria.update'), [
            'kriteria' => [
                'C1' => ['nama' => 'Tahun', 'bobot' => 0.25, 'atribut' => 'benefit'],
                'C2' => ['nama' => 'Kondisi', 'bobot' => 0.25, 'atribut' => 'benefit'],
                'C3' => ['nama' => 'Harga', 'bobot' => 0.35, 'atribut' => 'cost'],
                'C4' => ['nama' => 'Kapasitas', 'bobot' => 0.15, 'atribut' => 'benefit'],
            ],
        ])->assertRedirect(route('backend.topsis.kriteria'))
          ->assertSessionHas('success');
    }
}
