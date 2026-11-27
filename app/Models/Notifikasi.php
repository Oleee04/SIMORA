<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $table = 'notifikasis';

    protected $fillable = [
        'id_user',
        'tipe',
        'judul',
        'pesan',
        'tautan',
        'dibaca_at',
    ];

    protected $casts = [
        'dibaca_at' => 'datetime',
    ];

    public static function kirim(string $userId, string $tipe, string $judul, string $pesan, ?string $tautan = null): self
    {
        return self::create([
            'id_user' => $userId,
            'tipe' => $tipe,
            'judul' => $judul,
            'pesan' => $pesan,
            'tautan' => $tautan,
        ]);
    }
}
