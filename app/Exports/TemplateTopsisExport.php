<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class TemplateTopsisExport implements FromArray, WithHeadings, ShouldAutoSize
{
    public function headings(): array
    {
        return [
            'NAMA MOTOR',
            'TAHUN',
            'KONDISI',
            'HARGA',
            'KAPASITAS MESIN',
        ];
    }

    public function array(): array
    {
        return [
            ['ALL NEW BEAT BIRU HITAM', 2023, 'Sangat Baik', 16000000, 110],
            ['NMAX CONN HITAM', 2022, 'Baik', 21500000, 155],
            ['VARIO 125 BIRU', 2019, 'Cukup', 7000000, 125],
        ];
    }
}
