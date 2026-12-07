<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Açar => JSON dəyər. Admin paneldən dəyişdirilən ayarlar üçün.
 */
class Setting extends Model
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];

    protected $casts = ['value' => 'array'];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $value = Cache::rememberForever("settings.{$key}", fn () => static::find($key)?->value ?? []);

        return $value === [] ? $default : $value;
    }

    public static function setValue(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget("settings.{$key}");
    }

    public static function forget(string $key): void
    {
        static::whereKey($key)->delete();
        Cache::forget("settings.{$key}");
    }
}
