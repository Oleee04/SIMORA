<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Percakapan extends Model
{
    protected $table = 'percakapans';

    protected $fillable = ['id_produk', 'pembeli_id', 'penjual_id', 'last_message_at', 'harga_kesepakatan'];

    protected $casts = [
        'last_message_at' => 'datetime',
        'harga_kesepakatan' => 'float',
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

    public function pesans()
    {
        return $this->hasMany(Pesan::class, 'percakapan_id')->orderBy('created_at', 'asc');
    }
}
