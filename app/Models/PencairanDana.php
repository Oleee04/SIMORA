<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PencairanDana extends Model
{
    use HasFactory;

    protected $table = 'pencairan_danas';

    protected $fillable = [
        'kode_pencairan',
        'id_user',
        'nominal',
        'nama_bank',
        'nomor_rekening',
        'atas_nama_rekening',
        'status',
        'bukti_transfer',
        'catatan_admin',
        'diproses_oleh',
        'diproses_at',
    ];

    protected $casts = [
        'nominal' => 'decimal:2',
        'diproses_at' => 'datetime',
    ];

    public function penjual()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'diproses_oleh', 'id_user');
    }
}
