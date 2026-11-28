<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShowroomProfile extends Model
{
    use HasFactory;

    protected $table = 'showroom_profiles';

    protected $fillable = [
        'id_user',
        'nama_showroom',
        'slug',
        'deskripsi',
        'alamat',
        'kota',
        'jam_operasional',
        'kontak_wa',
        'logo',
        'nama_bank',
        'nomor_rekening',
        'atas_nama_rekening',
        'saldo_tersedia',
        'saldo_ditahan',
    ];

    protected $casts = [
        'saldo_tersedia' => 'decimal:2',
        'saldo_ditahan' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function hasBankAccount(): bool
    {
        return !empty($this->nama_bank) && !empty($this->nomor_rekening) && !empty($this->atas_nama_rekening);
    }
}
