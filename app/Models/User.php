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
        'is_verified',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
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
            2 => 'C', // Customer
            4 => 'M', // Penjual (Showroom)
        ];

        return $map[(int) $role] ?? 'X';
    }

    public static function generateUserId($roleCode)
    {
        // Terima baik angka role ('0','2','4') maupun kode huruf ('A','C','M')
        if (is_numeric($roleCode)) {
            $roleCode = self::getRoleCode($roleCode);
        }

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

    public function produk()
    {
        return $this->hasMany(Produk::class, 'id_user', 'id_user');
    }

    public function showroomProfile()
    {
        return $this->hasOne(ShowroomProfile::class, 'id_user', 'id_user');
    }

    public function isAdmin(): bool
    {
        return (string) $this->role === '0';
    }

    /**
     * Alias kompatibilitas: Super Admin sudah disatukan ke Admin (0).
     */
    public function isSuperAdmin(): bool
    {
        return $this->isAdmin();
    }

    public function isCustomer(): bool
    {
        return (string) $this->role === '2';
    }

    public function isKasir(): bool
    {
        return false;
    }

    public function isPenjual(): bool
    {
        return (string) $this->role === '4';
    }

    public function isMitra(): bool
    {
        return $this->isPenjual();
    }

    public function isVerifiedPenjual(): bool
    {
        return $this->isPenjual() && (bool) $this->is_verified;
    }

    public function isPembeliPenjual(): bool
    {
        return in_array((string) $this->role, ['2', '4'], true);
    }

    public function canAccessKasir(): bool
    {
        return false;
    }

    public static function activeAdminCount(?string $excludeIdUser = null): int
    {
        $q = self::where('role', '0')->where('status', 1);
        if ($excludeIdUser !== null) {
            $q->where('id_user', '!=', $excludeIdUser);
        }
        return $q->count();
    }

    public function roleLabel(): string
    {
        return [
            '0' => 'Admin',
            '2' => 'Customer',
            '4' => 'Penjual (Showroom)',
        ][(string) $this->role] ?? 'Tidak diketahui';
    }

    public function ulasan()
    {
        return $this->hasMany(Ulasan::class, 'id_user', 'id_user');
    }

}
