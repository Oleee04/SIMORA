<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // kalau customer login langsung
use Illuminate\Notifications\Notifiable;

class Customer extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'customer';

    // Primary key yang bukan auto increment, pakai id_customer
    protected $primaryKey = 'id_customer';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_customer',
        'id_user',
        'nama',
        'email',
        'status',
        'role',
        'password',
        'hp',
        'alamat',
        'kode_pos',
        'foto',
        'google_id',
        'google_token',
    ];

    public static function generateCustomerId(string $name)
    {
        $prefix = strtoupper(substr($name, 0, 2));

        // Panggil query dari model Customer
        $lastCustomer = Customer::orderBy('id_customer', 'desc')->first();

        if (!$lastCustomer) {
            $number = 1;
        } else {
            $lastNumber = (int) substr($lastCustomer->id_customer, -3);
            $number = $lastNumber + 1;
        }

        return $prefix . str_pad($number, 3, '0', STR_PAD_LEFT);
    }

    public function index()
    {
        return view('backend.customer.index'); // Pastikan ini bukan dashboard
    }

    // Relasi ke User, sesuaikan 'id_user' kalau primary key user beda
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user'); // pastikan di User primaryKey = 'id'
    }

    // Hapus user terkait saat customer dihapus
    public static function boot()
    {
        parent::boot();

        static::deleting(function ($customer) {
            if ($customer->user) {
                $customer->user->delete();
            }
        });
    }

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class, 'id_customer');
    }
}
