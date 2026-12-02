<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JanjiCek extends Model
{
    protected $table = 'janji_ceks';

    protected $fillable = [
        'id_produk',
        'pembeli_id',
        'penjual_id',
        'tanggal_cek',
        'jam_cek',
        'lokasi_cek',
        'catatan',
        'harga_tawaran',
        'status',
    ];

    protected $casts = [
        'tanggal_cek' => 'date',
        'harga_tawaran' => 'float',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }

    public function pembeli()
    {
        return $this->belongsTo(User::class, 'pembeli_id', 'id_user');
    }

    public function penjual()
    {
        return $this->belongsTo(User::class, 'penjual_id', 'id_user');
    }
}
