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

    public const STATUS_IKLAN_LIST = [
        'Draft',
        'Menunggu Review',
        'Tayang',
        'Dipesan',
        'Terjual',
        'Ditolak',
        'Kedaluwarsa',
    ];

    public const JENIS_IKLAN_LIST = [
        'Jual Sendiri',
        'Showroom',
    ];

    protected $hidden = [
        'nomor_rangka',
        'dokumen_surat',
        'kontak_penjual',
    ];

    protected $fillable = [
        'id_produk',
        'kode',
        'nama_motor',
        'merk',
        'merk_id',
        'model_motor',
        'tipe',
        'transmisi',
        'warna',
        'warna_hex',
        'tahun',
        'kapasitas_mesin',
        'kondisi',
        'status_pajak',
        'ada_stnk',
        'ada_bpkb',
        'ada_faktur',
        'nomor_rangka',
        'dokumen_surat',
        'harga',
        'stok',
        'harga_nego',
        'status',
        'status_iklan',
        'is_unggulan',
        'unggulan_sampai',
        'terakhir_disundul_at',
        'alasan_tolak',
        'reviewed_by',
        'reviewed_at',
        'kedaluwarsa_at',
        'deskripsi',
        'foto',
        'model_3d',
        'id_user',
        'jenis_iklan',
        'nama_penjual',
        'kota_penjual',
        'latitude',
        'longitude',
        'kontak_penjual',
        'km',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
        'kedaluwarsa_at' => 'datetime',
        'unggulan_sampai' => 'datetime',
        'terakhir_disundul_at' => 'datetime',
        'is_unggulan' => 'boolean',
        'harga_nego' => 'boolean',
        'stok' => 'integer',
        'ada_stnk' => 'boolean',
        'ada_bpkb' => 'boolean',
        'ada_faktur' => 'boolean',
    ];

    public function isUnggulanAktif(): bool
    {
        if (!$this->is_unggulan) {
            return false;
        }

        return $this->unggulan_sampai === null || $this->unggulan_sampai->isFuture();
    }

    /**
     * Urutan default marketplace: Iklan Unggulan aktif paling atas, lalu terbaru disundul/diperbarui.
     */
    public function scopeUrutanMarketplace($query)
    {
        return $query
            ->orderByRaw('CASE WHEN is_unggulan = 1 AND (unggulan_sampai IS NULL OR unggulan_sampai > ?) THEN 0 ELSE 1 END ASC', [now()])
            ->orderByRaw('COALESCE(terakhir_disundul_at, updated_at) DESC');
    }

    /**
     * Apakah unit ini memakai keranjang & kasir (Showroom) atau langsung ke penjual (Jual Sendiri).
     */
    public function usesCart(): bool
    {
        return ($this->jenis_iklan ?? 'Showroom') !== 'Jual Sendiri';
    }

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
        return $this->hasMany(FotoProduk::class, 'id_produk', 'id_produk'); 
    }

    public function fotoProduk()
    {
        return $this->hasMany(FotoProduk::class, 'id_produk', 'id_produk');
    }
}