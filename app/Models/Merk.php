<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Merk extends Model
{
    use HasFactory;

    protected $table = 'merks';

    protected $fillable = [
        'nama',
        'slug',
        'is_utama',
        'urutan',
        'aktif',
    ];

    protected $casts = [
        'is_utama' => 'boolean',
        'aktif' => 'boolean',
        'urutan' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function (Merk $merk) {
            if (empty($merk->slug) && !empty($merk->nama)) {
                $merk->slug = Str::slug($merk->nama);
            }
        });
    }

    public function produks()
    {
        return $this->hasMany(Produk::class, 'merk_id');
    }

    public function scopeAktif($query)
    {
        return $query->where('aktif', true)->orderBy('urutan')->orderBy('nama');
    }

    public function scopeUtama($query)
    {
        return $query->aktif()->where('is_utama', true);
    }

    public function scopeLainnya($query)
    {
        return $query->aktif()->where('is_utama', false);
    }
}
