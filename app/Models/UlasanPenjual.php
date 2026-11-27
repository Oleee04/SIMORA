<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UlasanPenjual extends Model
{
    protected $table = 'ulasan_penjuals';

    protected $fillable = ['penjual_id', 'pembeli_id', 'id_produk', 'rating', 'komentar'];

    public function pembeli()
    {
        return $this->belongsTo(User::class, 'pembeli_id', 'id_user');
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }
}
