<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopsisKriteria extends Model
{
    protected $table = 'topsis_kriterias';

    protected $fillable = [
        'kode',
        'nama',
        'bobot',
        'atribut',
        'deskripsi',
    ];

    protected $casts = [
        'bobot' => 'float',
    ];

    public static function defaultDefinitions(): array
    {
        return [
            'C1' => ['nama' => 'Tahun', 'bobot' => 0.2, 'atribut' => 'benefit'],
            'C2' => ['nama' => 'Kondisi', 'bobot' => 0.3, 'atribut' => 'benefit'],
            'C3' => ['nama' => 'Harga', 'bobot' => 0.4, 'atribut' => 'cost'],
            'C4' => ['nama' => 'Kapasitas', 'bobot' => 0.1, 'atribut' => 'benefit'],
        ];
    }
}
