<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model
{
    use HasFactory;

    protected $table = 'ulasan';
    protected $primaryKey = 'id_ulasan';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_ulasan',
        'id_orderItem',
        'id_user',
        'rating',
        'komentar',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id_ulasan)) {
                $last = static::orderBy('id_ulasan', 'desc')->first();

                $number = $last
                    ? ((int) substr($last->id_ulasan, 2)) + 1
                    : 1;

                $model->id_ulasan = 'UL' . str_pad($number, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class, 'id_orderItem', 'id_orderItem');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}