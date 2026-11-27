<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    public $timestamps = true;

    protected $table = 'order_item';

    protected $primaryKey = 'id_orderItem';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_orderItem',
        'id_order',
        'id_produk',
        'quantity',
        'harga',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->id_orderItem) {
                $last = static::orderBy('id_orderItem', 'desc')->first();

                $number = $last
                    ? ((int) substr($last->id_orderItem, 1)) + 1
                    : 1;

                $model->id_orderItem = 'I' . str_pad($number, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'id_order', 'id_order');
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }

    public function ulasan()
    {
        return $this->hasOne(Ulasan::class, 'id_orderItem', 'id_orderItem');
    }
}