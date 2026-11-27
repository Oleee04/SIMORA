<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SimpanPencarian extends Model
{
    protected $table = 'simpan_pencarians';

    protected $fillable = [
        'id_user',
        'nama',
        'query_params',
    ];

    protected $casts = [
        'query_params' => 'array',
    ];

    public function buildUrl(): string
    {
        $params = array_filter((array) $this->query_params, fn ($v) => $v !== null && $v !== '');

        return route('produk.all', $params);
    }
}
