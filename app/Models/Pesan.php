<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesan extends Model
{
    protected $table = 'pesans';

    protected $fillable = [
        'percakapan_id',
        'pengirim_id',
        'isi',
        'harga_tawaran',
        'status_tawaran',
        'dibaca_at',
    ];

    protected $casts = [
        'harga_tawaran' => 'float',
        'dibaca_at' => 'datetime',
    ];

    public function percakapan()
    {
        return $this->belongsTo(Percakapan::class, 'percakapan_id');
    }

    public function pengirim()
    {
        return $this->belongsTo(User::class, 'pengirim_id', 'id_user');
    }
}
