<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporans';

    protected $fillable = [
        'pelapor_id',
        'target_tipe',
        'target_id',
        'alasan',
        'detail',
        'status',
        'catatan_admin',
        'ditangani_oleh',
    ];

    public function pelapor()
    {
        return $this->belongsTo(User::class, 'pelapor_id', 'id_user');
    }
}
