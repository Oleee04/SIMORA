<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatAccessLog extends Model
{
    use HasFactory;

    protected $table = 'chat_access_logs';
    public $timestamps = false;

    protected $fillable = [
        'admin_id',
        'percakapan_id',
        'laporan_id',
        'alasan',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id', 'id_user');
    }

    public function percakapan()
    {
        return $this->belongsTo(Percakapan::class, 'percakapan_id', 'id');
    }

    public function laporan()
    {
        return $this->belongsTo(Laporan::class, 'laporan_id', 'id');
    }
}
