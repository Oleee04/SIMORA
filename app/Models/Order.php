<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $table = "order";

    protected $primaryKey = 'id_order';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = true;

    public const STATUS_TRANSAKSI_LIST = [
        'Menunggu Pembayaran',
        'Dibayar',
        'Dikirim',
        'Serah Terima',
        'Selesai',
        'Dibatalkan',
        'Kedaluwarsa',
        'Sengketa',
        'Refund',
    ];

    protected $fillable = [
        'id_order',
        'id_customer',
        'id_user',
        'penjual_id',
        'id_produk',
        'subtotal',
        'total',
        'komisi_persen',
        'komisi_nominal',
        'dana_bersih_penjual',
        'status',
        'status_transaksi',
        'expired_at',
        'dibayar_at',
        'escrow_held_at',
        'serah_terima_at',
        'bukti_serah_terima',
        'catatan_serah_terima',
        'dikonfirmasi_at',
        'escrow_released_at',
        'sengketa_alasan',
        'sengketa_bukti',
        'sengketa_dibuka_oleh',
        'sengketa_dibuka_at',
        'keputusan_admin',
        'diputuskan_oleh',
        'diputuskan_at',
        'refund_alasan',
        'refund_bukti',
        'refund_at',
    ];

    protected $casts = [
        'expired_at' => 'datetime',
        'dibayar_at' => 'datetime',
        'escrow_held_at' => 'datetime',
        'serah_terima_at' => 'datetime',
        'dikonfirmasi_at' => 'datetime',
        'escrow_released_at' => 'datetime',
        'sengketa_dibuka_at' => 'datetime',
        'diputuskan_at' => 'datetime',
        'refund_at' => 'datetime',
    ];

    public function penjual()
    {
        return $this->belongsTo(User::class, 'penjual_id', 'id_user');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'id_customer', 'id_customer');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class, 'id_order', 'id_order');
    }

    public function shipping()
    {
        return $this->hasOne(Shipping::class, 'id_order', 'id_order');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'id_order', 'id_order');
    }
}