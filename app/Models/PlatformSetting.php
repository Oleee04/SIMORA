<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class PlatformSetting extends Model
{
    protected $table = 'platform_settings';
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['key', 'value', 'updated_by', 'updated_at'];

    public static function getValue(string $key, string $default = '0'): string
    {
        if (!Schema::hasTable('platform_settings')) {
            return $default;
        }
        $row = self::find($key);
        return $row ? (string) $row->value : $default;
    }

    public static function getKomisiPersen(): float
    {
        return max(0.0, min(50.0, (float) self::getValue('komisi_persen', '0')));
    }

    public static function setValue(string $key, string $value, ?string $updatedBy = null): void
    {
        self::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'updated_by' => $updatedBy,
                'updated_at' => now(),
            ]
        );
    }
}
