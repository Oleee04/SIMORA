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
        'merk_id',
        'tipe',
        'transmisi',
        'tahun',
        'kapasitas_mesin',
        'kondisi',
        'status_pajak',
        'harga',
        'status',
        'status_iklan',
        'alasan_tolak',
        'reviewed_by',
        'reviewed_at',
        'deskripsi',
        'foto',
        'model_3d',
        'id_user',
        'nama_penjual',
        'kota_penjual',
        'latitude',
        'longitude',
        'kontak_penjual',
        'km',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    /**
     * Scope hanya produk yang lolos review dan tayang ke publik.
     */
    public function scopeTayang($query)
    {
        return $query->where('status', 'Tersedia')
            ->where(function ($q) {
                $q->where('status_iklan', 'Tayang')
                    ->orWhereNull('status_iklan');
            });
    }

    /**
     * Deskripsi aman untuk publik: menyensor info kontak penjual jika sempat tersimpan di deskripsi lama.
     */
    public function getDeskripsiPublikAttribute(): string
    {
        $text = (string) ($this->deskripsi ?? '');
        if ($text === '') {
            return '';
        }

        // Hapus baris "Mitra Penjual: ... | Lokasi: ... | Kontak: ..." dari format lama
        $text = preg_replace('/\r?\n*\s*Mitra Penjual:\s*[^\r\n]*/i', '', $text);
        // Hapus pola "| Kontak: ..." jika tersisa
        $text = preg_replace('/\|\s*Kontak:\s*[^\r\n]*/i', '', $text);

        return trim($text);
    }

    public function isVisibleToPublic(): bool
    {
        return in_array($this->status_iklan ?? 'Tayang', ['Tayang', 'Terjual'], true);
    }

    public function user() 
    { 
        return $this->belongsTo(User::class, 'id_user'); 
    }

    public function merkRelasi()
    {
        return $this->belongsTo(Merk::class, 'merk_id');
    }

    public function gambar()
    {
        return $this->hasMany(FotoProduk::class, 'id_produk'); 
    }
}