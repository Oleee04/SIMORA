<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class HasilTopsisExport implements FromArray, WithEvents, WithTitle
{
    protected array $hasil;

    public function __construct(array $hasil)
    {
        $this->hasil = $hasil;
    }

    public function array(): array
    {
        // Data diisi manual melalui AfterSheet agar bisa disusun ke samping
        return [];
    }

    public function title(): string
    {
        return 'TOPSIS';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $jumlahData = count($this->hasil['matriksKeputusan']);
                $barisAwalData = 3;
                $barisAkhirData = $jumlahData + 2;

                /*
                =========================================================
                1. DATA ASLI
                =========================================================
                */
                $sheet->mergeCells('A1:F1');
                $sheet->setCellValue('A1', 'DATA ASLI');

                $headerDataAsli = [
                    'Alternatif',
                    'Nama Motor',
                    'Tahun',
                    'Kondisi',
                    'Harga',
                    'Kapasitas Mesin',
                ];

                $kolomDataAsli = ['A', 'B', 'C', 'D', 'E', 'F'];

                foreach ($headerDataAsli as $index => $header) {
                    $sheet->setCellValue($kolomDataAsli[$index] . '2', $header);
                }

                foreach ($this->hasil['matriksKeputusan'] as $index => $row) {
                    $baris = $index + 3;

                    $sheet->setCellValue('A' . $baris, $row['kode_alternatif']);
                    $sheet->setCellValue('B' . $baris, $row['nama_motor']);
                    $sheet->setCellValue('C' . $baris, $row['tahun_asli']);
                    $sheet->setCellValue('D' . $baris, $row['kondisi_asli']);
                    $sheet->setCellValue('E' . $baris, $row['harga_asli']);
                    $sheet->setCellValue('F' . $baris, $row['kapasitas_asli']);
                }

                /*
                =========================================================
                2. KRITERIA NILAI BOBOT
                =========================================================
                */
                $sheet->mergeCells('H1:K1');
                $sheet->setCellValue('H1', 'KRITERIA NILAI BOBOT');

                $sheet->setCellValue('H2', 'No');
                $sheet->setCellValue('I2', 'Kode Kriteria');
                $sheet->setCellValue('J2', 'Bobot');
                $sheet->setCellValue('K2', 'Atribut');

                $no = 1;
                $baris = 3;

                foreach ($this->hasil['kriteria'] as $kode => $item) {
                    $sheet->setCellValue('H' . $baris, $no++);
                    $sheet->setCellValue('I' . $baris, $kode);
                    $sheet->setCellValue('J' . $baris, $item['bobot']);
                    $sheet->setCellValue('K' . $baris, ucfirst($item['atribut']));
                    $baris++;
                }

                /*
                =========================================================
                3. DATA SUB KRITERIA
                =========================================================
                */
                $sheet->mergeCells('M1:P1');
                $sheet->setCellValue('M1', 'DATA SUB KRITERIA');

                $sheet->setCellValue('M2', 'Kriteria');
                $sheet->setCellValue('N2', 'Subkriteria');
                $sheet->setCellValue('O2', 'Nilai');
                $sheet->setCellValue('P2', 'Keterangan');

                $subkriteria = [
                    ['Tahun Motor', '≤ 2018', 1, 'Sangat Lama'],
                    ['', '2019', 2, 'Lama'],
                    ['', '2020 - 2021', 3, 'Baru'],
                    ['', '≥ 2022', 4, 'Sangat Baru'],

                    ['Kondisi Motor', 'Perlu Perhatian', 1, 'Sangat Buruk'],
                    ['', 'Cukup', 2, 'Kurang Baik'],
                    ['', 'Baik', 3, 'Baik'],
                    ['', 'Sangat Baik', 4, 'Sangat Baik'],

                    ['Harga Motor', '≤ Rp 9.000.000', 1, 'Sangat Murah'],
                    ['', 'Rp 9.000.001 - Rp 14.000.000', 2, 'Murah'],
                    ['', 'Rp 14.000.001 - Rp 19.000.000', 3, 'Mahal'],
                    ['', '> Rp 19.000.000', 4, 'Sangat Mahal'],

                    ['Kapasitas Mesin', '≤ 110 CC', 1, 'Sangat Kecil'],
                    ['', '111 - 125 CC', 2, 'Kecil'],
                    ['', '126 - 155 CC', 3, 'Sedang'],
                    ['', '≥ 156 CC', 4, 'Besar'],
                ];

                $barisSub = 3;

                foreach ($subkriteria as $sub) {
                    $sheet->setCellValue('M' . $barisSub, $sub[0]);
                    $sheet->setCellValue('N' . $barisSub, $sub[1]);
                    $sheet->setCellValue('O' . $barisSub, $sub[2]);
                    $sheet->setCellValue('P' . $barisSub, $sub[3]);
                    $barisSub++;
                }

                $sheet->mergeCells('M3:M6');
                $sheet->mergeCells('M7:M10');
                $sheet->mergeCells('M11:M14');
                $sheet->mergeCells('M15:M18');

                /*
                =========================================================
                4. DATA ALTERNATIF
                =========================================================
                */
                $sheet->mergeCells('R1:S1');
                $sheet->setCellValue('R1', 'DATA ALTERNATIF');

                $sheet->setCellValue('R2', 'Alternatif');
                $sheet->setCellValue('S2', 'Nama Motor');

                foreach ($this->hasil['matriksKeputusan'] as $index => $row) {
                    $baris = $index + 3;

                    $sheet->setCellValue('R' . $baris, $row['kode_alternatif']);
                    $sheet->setCellValue('S' . $baris, $row['nama_motor']);
                }

                /*
                =========================================================
                5. MATRIKS KEPUTUSAN
                Pakai rumus konversi dari data asli
                =========================================================
                */
                $sheet->mergeCells('U1:Y1');
                $sheet->setCellValue('U1', 'MATRIKS KEPUTUSAN');

                $sheet->setCellValue('U2', 'Alternatif');
                $sheet->setCellValue('V2', 'C1');
                $sheet->setCellValue('W2', 'C2');
                $sheet->setCellValue('X2', 'C3');
                $sheet->setCellValue('Y2', 'C4');

                for ($baris = $barisAwalData; $baris <= $barisAkhirData; $baris++) {
                    $sheet->setCellValue('U' . $baris, '=A' . $baris);

                    // C1 = Tahun Motor
                    $sheet->setCellValue(
                        'V' . $baris,
                        '=IF(C' . $baris . '<=2018,1,IF(C' . $baris . '=2019,2,IF(AND(C' . $baris . '>=2020,C' . $baris . '<=2021),3,IF(C' . $baris . '>=2022,4,1))))'
                    );

                    // C2 = Kondisi Motor
                    $sheet->setCellValue(
                        'W' . $baris,
                        '=IF(D' . $baris . '="Perlu Perhatian",1,IF(D' . $baris . '="Cukup",2,IF(D' . $baris . '="Baik",3,IF(D' . $baris . '="Sangat Baik",4,1))))'
                    );

                    // C3 = Harga Motor
                    $sheet->setCellValue(
                        'X' . $baris,
                        '=IF(E' . $baris . '<=9000000,1,IF(E' . $baris . '<=14000000,2,IF(E' . $baris . '<=19000000,3,4)))'
                    );

                    // C4 = Kapasitas Mesin
                    $sheet->setCellValue(
                        'Y' . $baris,
                        '=IF(F' . $baris . '<=110,1,IF(F' . $baris . '<=125,2,IF(F' . $baris . '<=155,3,4)))'
                    );
                }

                /*
                =========================================================
                6. MATRIKS TERNORMALISASI R
                Mulai proses perhitungan TOPSIS
                =========================================================
                */
                $sheet->mergeCells('AA1:AE1');
                $sheet->setCellValue('AA1', 'MATRIKS TERNORMALISASI');

                $sheet->setCellValue('AA2', 'Pembagi');
                $sheet->setCellValue('AB2', '=SQRT(SUMSQ(V' . $barisAwalData . ':V' . $barisAkhirData . '))');
                $sheet->setCellValue('AC2', '=SQRT(SUMSQ(W' . $barisAwalData . ':W' . $barisAkhirData . '))');
                $sheet->setCellValue('AD2', '=SQRT(SUMSQ(X' . $barisAwalData . ':X' . $barisAkhirData . '))');
                $sheet->setCellValue('AE2', '=SQRT(SUMSQ(Y' . $barisAwalData . ':Y' . $barisAkhirData . '))');

                $sheet->setCellValue('AA3', 'Alternatif');
                $sheet->setCellValue('AB3', 'C1');
                $sheet->setCellValue('AC3', 'C2');
                $sheet->setCellValue('AD3', 'C3');
                $sheet->setCellValue('AE3', 'C4');

                $barisR = 4;

                for ($baris = $barisAwalData; $baris <= $barisAkhirData; $baris++) {
                    $sheet->setCellValue('AA' . $barisR, '=U' . $baris);
                    $sheet->setCellValue('AB' . $barisR, '=V' . $baris . '/$AB$2');
                    $sheet->setCellValue('AC' . $barisR, '=W' . $baris . '/$AC$2');
                    $sheet->setCellValue('AD' . $barisR, '=X' . $baris . '/$AD$2');
                    $sheet->setCellValue('AE' . $barisR, '=Y' . $baris . '/$AE$2');
                    $barisR++;
                }

                $barisAkhirR = $jumlahData + 3;

                /*
                =========================================================
                7. MATRIKS TERNORMALISASI TERBOBOT Y
                =========================================================
                */
                $sheet->mergeCells('AG1:AK1');
                $sheet->setCellValue('AG1', 'MATRIKS TERNORMALISASI TERBOBOT');

                $sheet->setCellValue('AG2', 'Alternatif');
                $sheet->setCellValue('AH2', 'C1');
                $sheet->setCellValue('AI2', 'C2');
                $sheet->setCellValue('AJ2', 'C3');
                $sheet->setCellValue('AK2', 'C4');

                $barisY = 3;

                for ($baris = 4; $baris <= $barisAkhirR; $baris++) {
                    $sheet->setCellValue('AG' . $barisY, '=AA' . $baris);
                    $sheet->setCellValue('AH' . $barisY, '=AB' . $baris . '*$J$3');
                    $sheet->setCellValue('AI' . $barisY, '=AC' . $baris . '*$J$4');
                    $sheet->setCellValue('AJ' . $barisY, '=AD' . $baris . '*$J$5');
                    $sheet->setCellValue('AK' . $barisY, '=AE' . $baris . '*$J$6');
                    $barisY++;
                }

                $barisAkhirY = $jumlahData + 2;

                /*
                =========================================================
                8. SOLUSI IDEAL POSITIF & NEGATIF
                =========================================================
                */
                $sheet->mergeCells('AM1:AQ1');
                $sheet->setCellValue('AM1', 'SOLUSI IDEAL POSITIF & NEGATIF');

                $sheet->setCellValue('AM2', 'Keterangan');
                $sheet->setCellValue('AN2', 'C1');
                $sheet->setCellValue('AO2', 'C2');
                $sheet->setCellValue('AP2', 'C3');
                $sheet->setCellValue('AQ2', 'C4');

                $sheet->setCellValue('AM3', 'Solusi Ideal Positif');
                $sheet->setCellValue('AN3', '=MAX(AH3:AH' . $barisAkhirY . ')');
                $sheet->setCellValue('AO3', '=MAX(AI3:AI' . $barisAkhirY . ')');
                $sheet->setCellValue('AP3', '=MIN(AJ3:AJ' . $barisAkhirY . ')');
                $sheet->setCellValue('AQ3', '=MAX(AK3:AK' . $barisAkhirY . ')');

                $sheet->setCellValue('AM4', 'Solusi Ideal Negatif');
                $sheet->setCellValue('AN4', '=MIN(AH3:AH' . $barisAkhirY . ')');
                $sheet->setCellValue('AO4', '=MIN(AI3:AI' . $barisAkhirY . ')');
                $sheet->setCellValue('AP4', '=MAX(AJ3:AJ' . $barisAkhirY . ')');
                $sheet->setCellValue('AQ4', '=MIN(AK3:AK' . $barisAkhirY . ')');

                /*
                =========================================================
                9. JARAK SOLUSI IDEAL
                =========================================================
                */
                $sheet->mergeCells('AS1:AU1');
                $sheet->setCellValue('AS1', 'JARAK SOLUSI IDEAL');

                $sheet->setCellValue('AS2', 'Alternatif');
                $sheet->setCellValue('AT2', 'D+');
                $sheet->setCellValue('AU2', 'D-');

                for ($baris = 3; $baris <= $barisAkhirY; $baris++) {
                    $sheet->setCellValue('AS' . $baris, '=AG' . $baris);

                    $sheet->setCellValue(
                        'AT' . $baris,
                        '=SQRT((AH' . $baris . '-$AN$3)^2+(AI' . $baris . '-$AO$3)^2+(AJ' . $baris . '-$AP$3)^2+(AK' . $baris . '-$AQ$3)^2)'
                    );

                    $sheet->setCellValue(
                        'AU' . $baris,
                        '=SQRT((AH' . $baris . '-$AN$4)^2+(AI' . $baris . '-$AO$4)^2+(AJ' . $baris . '-$AP$4)^2+(AK' . $baris . '-$AQ$4)^2)'
                    );
                }

                /*
                =========================================================
                10. NILAI PREFERENSI & RANKING
                =========================================================
                */
                $sheet->mergeCells('AW1:BA1');
                $sheet->setCellValue('AW1', 'NILAI PREFERENSI & RANKING');

                $sheet->setCellValue('AW2', 'Alternatif');
                $sheet->setCellValue('AX2', 'D+');
                $sheet->setCellValue('AY2', 'D-');
                $sheet->setCellValue('AZ2', 'Nilai Preferensi');
                $sheet->setCellValue('BA2', 'Ranking');

                for ($baris = 3; $baris <= $barisAkhirY; $baris++) {
                    $sheet->setCellValue('AW' . $baris, '=AS' . $baris);
                    $sheet->setCellValue('AX' . $baris, '=AT' . $baris);
                    $sheet->setCellValue('AY' . $baris, '=AU' . $baris);
                    $sheet->setCellValue('AZ' . $baris, '=AY' . $baris . '/(AX' . $baris . '+AY' . $baris . ')');
                    $sheet->setCellValue('BA' . $baris, '=RANK.EQ(AZ' . $baris . ',$AZ$3:$AZ$' . $barisAkhirY . ',0)');
                }

                /*
                =========================================================
                FORMAT
                =========================================================
                */
                $headerUtama = [
                    'A1:F1',
                    'H1:K1',
                    'M1:P1',
                    'R1:S1',
                    'U1:Y1',
                    'AA1:AE1',
                    'AG1:AK1',
                    'AM1:AQ1',
                    'AS1:AU1',
                    'AW1:BA1',
                ];

                foreach ($headerUtama as $range) {
                    $sheet->getStyle($range)->applyFromArray([
                        'font' => [
                            'bold' => true,
                            'color' => ['FFFFFF'],
                        ],
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['1F4E78'],
                        ],
                        'alignment' => [
                            'horizontal' => Alignment::HORIZONTAL_CENTER,
                            'vertical' => Alignment::VERTICAL_CENTER,
                        ],
                    ]);
                }

                $subHeader = [
                    'A2:F2',
                    'H2:K2',
                    'M2:P2',
                    'R2:S2',
                    'U2:Y2',
                    'AA2:AE3',
                    'AG2:AK2',
                    'AM2:AQ2',
                    'AS2:AU2',
                    'AW2:BA2',
                ];

                foreach ($subHeader as $range) {
                    $sheet->getStyle($range)->applyFromArray([
                        'font' => [
                            'bold' => true,
                            'color' => ['FFFFFF'],
                        ],
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['244062'],
                        ],
                        'alignment' => [
                            'horizontal' => Alignment::HORIZONTAL_CENTER,
                            'vertical' => Alignment::VERTICAL_CENTER,
                        ],
                    ]);
                }

                $areaBorder = [
                    'A1:F' . $barisAkhirData,
                    'H1:K6',
                    'M1:P18',
                    'R1:S' . $barisAkhirData,
                    'U1:Y' . $barisAkhirData,
                    'AA1:AE' . $barisAkhirR,
                    'AG1:AK' . $barisAkhirY,
                    'AM1:AQ4',
                    'AS1:AU' . $barisAkhirY,
                    'AW1:BA' . $barisAkhirY,
                ];

                foreach ($areaBorder as $range) {
                    $sheet->getStyle($range)->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => Border::BORDER_THIN,
                                'color' => ['000000'],
                            ],
                        ],
                    ]);
                }

                $maxRow = max($barisAkhirData, $barisAkhirY, 18);

                $sheet->getStyle('A1:BA' . $maxRow)
                    ->getAlignment()
                    ->setVertical(Alignment::VERTICAL_CENTER);

                $sheet->getStyle('A1:BA' . $maxRow)
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $widths = [
                    'A' => 12, 'B' => 22, 'C' => 10, 'D' => 16, 'E' => 14, 'F' => 16,
                    'H' => 8, 'I' => 14, 'J' => 10, 'K' => 12,
                    'M' => 18, 'N' => 22, 'O' => 10, 'P' => 18,
                    'R' => 12, 'S' => 22,
                    'U' => 12, 'V' => 8, 'W' => 8, 'X' => 8, 'Y' => 8,
                    'AA' => 12, 'AB' => 10, 'AC' => 10, 'AD' => 10, 'AE' => 10,
                    'AG' => 12, 'AH' => 10, 'AI' => 10, 'AJ' => 10, 'AK' => 10,
                    'AM' => 22, 'AN' => 10, 'AO' => 10, 'AP' => 10, 'AQ' => 10,
                    'AS' => 12, 'AT' => 12, 'AU' => 12,
                    'AW' => 12, 'AX' => 12, 'AY' => 12, 'AZ' => 16, 'BA' => 12,
                ];

                foreach ($widths as $kolom => $lebar) {
                    $sheet->getColumnDimension($kolom)->setWidth($lebar);
                }

                $sheet->getStyle('E3:E' . $barisAkhirData)
                    ->getNumberFormat()
                    ->setFormatCode('#,##0');

                $sheet->getStyle('AB2:AE2')
                    ->getNumberFormat()
                    ->setFormatCode('0.0000');

                $sheet->getStyle('AB4:AE' . $barisAkhirR)
                    ->getNumberFormat()
                    ->setFormatCode('0.0000');

                $sheet->getStyle('AH3:AK' . $barisAkhirY)
                    ->getNumberFormat()
                    ->setFormatCode('0.0000');

                $sheet->getStyle('AN3:AQ4')
                    ->getNumberFormat()
                    ->setFormatCode('0.0000');

                $sheet->getStyle('AT3:AU' . $barisAkhirY)
                    ->getNumberFormat()
                    ->setFormatCode('0.0000');

                $sheet->getStyle('AX3:AZ' . $barisAkhirY)
                    ->getNumberFormat()
                    ->setFormatCode('0.0000');

                $sheet->getStyle('A1:BA' . $maxRow)
                    ->getFont()
                    ->setSize(9);

                $sheet->freezePane('A3');
            },
        ];
    }
}