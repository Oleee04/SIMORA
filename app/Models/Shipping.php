<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipping extends Model
{
    protected $table = 'shippings';

    protected $primaryKey = 'id_shippings';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_shippings',
        'id_order',
        'nama_penerima',
        'no_hp',
        'alamat',
        'provinsi',
        'kota',
        'kode_pos',
        'kurir',
        'noresi',
        'layanan',
        'ongkir',
        'estimasi',
        'status',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if ($model->id_order) {
                // Ambil 3 digit terakhir dari id_order
                $baseNumber = substr($model->id_order, -3);
                $number = (int) $baseNumber;

                $candidate = 'TS' . str_pad($number, 3, '0', STR_PAD_LEFT);

                while (static::where('id_shippings', $candidate)->exists()) {
                    $number++;
                    $candidate = 'TS' . str_pad($number, 3, '0', STR_PAD_LEFT);
                }

                $model->id_shippings = $candidate;
            } else {
                $last = static::orderBy('id_shippings', 'desc')->first();
                $number = $last ? ((int) substr($last->id_shippings, 2) + 1) : 1;

                $model->id_shippings = 'TS' . str_pad($number, 3, '0', STR_PAD_LEFT);
            }
        });
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'id_order', 'id_order');
    }

    public function isPickup(): bool
    {
        $shippingDetails = strtolower(trim(($this->kurir ?? '') . ' ' . ($this->layanan ?? '')));

        return str_contains($shippingDetails, 'pickup')
            || str_contains($shippingDetails, 'ambil')
            || str_contains($shippingDetails, 'showroom')
            || trim((string) $this->alamat) === '';
    }
}