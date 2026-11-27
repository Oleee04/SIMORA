<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    public $timestamps = true; 
    protected $table = "produk"; 
    protected $primaryKey = 'id_produk';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_produk', 
        'nama_motor',  
        'merk',
        'tipe',
        'tahun',
        'kapasitas_mesin',
        'kondisi',
        'harga',
        'status',
        'deskripsi',
        'foto',
        'id_user',
        'km',  
    ];

    public function user() 
    { 
        return $this->belongsTo(User::class, 'id_user'); 
    }

    public function gambar()
    {
        return $this->hasMany(FotoProduk::class, 'id_produk'); 
    }
}