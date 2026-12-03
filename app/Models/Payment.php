<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'payments';

    protected $primaryKey = 'id_payments';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_payments',
        'id_order',
        'metode',
        'status',
        'no_invoice',
        'midtrans_transaction_id',
        'snap_token',
        'paid_at',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if ($model->id_order) {
                // Ambil 3 digit terakhir dari id_order
                // Contoh: OTH005 -> 005
                $numeric = (int) substr($model->id_order, -3);

                $candidate = 'TP' . str_pad($numeric, 3, '0', STR_PAD_LEFT);

                while (static::where('id_payments', $candidate)->exists()) {
                    $numeric++;
                    $candidate = 'TP' . str_pad($numeric, 3, '0', STR_PAD_LEFT);
                }

                $model->id_payments = $candidate;
            } else {
                $last = static::orderBy('id_payments', 'desc')->first();
                $number = $last ? ((int) substr($last->id_payments, 2) + 1) : 1;

                $model->id_payments = 'TP' . str_pad($number, 3, '0', STR_PAD_LEFT);
            }
        });
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'id_order', 'id_order');
    }
}