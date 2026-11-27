<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = "user";
    protected $primaryKey = 'id_user';   // ganti ke id_user
    public $incrementing = false;        // karena bukan auto increment
    protected $keyType = 'string';       // string karena ada prefix

    protected $fillable = [ 
        'id_user',    // tambahkan id_user supaya bisa di fill
        'nama', 
        'email', 
        'role', 
        'status', 
        'password', 
        'hp', 
        'foto', 
        'remember_token',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id_user)) {
                $roleCode = self::getRoleCode($model->role);
                $model->id_user = self::generateUserId($roleCode);
            }
        });
    }

    public static function getRoleCode($role)
    {
        $map = [
            0 => 'A', // Admin
            1 => 'S', // SuperAdmin
            2 => 'C', // Customer
        ];

        return $map[$role] ?? 'X'; // 'X' sebagai default jika role tidak ditemukan
    }

    public static function generateUserId($roleCode)
    {
        $roleCode = strtoupper($roleCode);
        $prefix = 'U' . $roleCode;

        // Cari semua ID, ambil angka paling belakangnya
        $lastUser = self::selectRaw('MAX(CAST(SUBSTRING(id_user, 3) AS UNSIGNED)) AS max_number')
            ->first();

        $lastNumber = $lastUser->max_number ?? 0;
        $number = $lastNumber + 1;

        return $prefix . str_pad($number, 3, '0', STR_PAD_LEFT);
    }

    public function customer()
    {
        return $this->hasOne(Customer::class, 'id_user', 'id_user');
    }

    public function isAdmin(): bool
    {
        return in_array((string) $this->role, ['0', '1'], true);
    }

    public function isSuperAdmin(): bool
    {
        return (string) $this->role === '1';
    }

    public function isCustomer(): bool
    {
        return (string) $this->role === '2';
    }

    public function ulasan()
    {
        return $this->hasMany(Ulasan::class, 'id_user', 'id_user');
    }

}
