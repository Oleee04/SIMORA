<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use LogicException;

class SaldoLedger extends Model
{
    protected $table = 'saldo_ledgers';
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'id_order',
        'pencairan_id',
        'tipe',
        'nominal',
        'saldo_tersedia_sebelum',
        'saldo_tersedia_sesudah',
        'saldo_ditahan_sebelum',
        'saldo_ditahan_sesudah',
        'keterangan',
        'idempotency_key',
        'created_by',
        'created_at',
    ];

    protected $casts = [
        'nominal' => 'decimal:2',
        'saldo_tersedia_sebelum' => 'decimal:2',
        'saldo_tersedia_sesudah' => 'decimal:2',
        'saldo_ditahan_sebelum' => 'decimal:2',
        'saldo_ditahan_sesudah' => 'decimal:2',
        'created_at' => 'datetime',
    ];

    /**
     * Riwayat saldo bersifat immutable (append-only) dan tidak boleh diubah atau dihapus.
     */
    protected static function booted(): void
    {
        static::updating(function () {
            throw new LogicException('Riwayat saldo showroom tidak dapat diubah.');
        });

        static::deleting(function () {
            throw new LogicException('Riwayat saldo showroom tidak dapat dihapus.');
        });
    }

    public function showroom()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
