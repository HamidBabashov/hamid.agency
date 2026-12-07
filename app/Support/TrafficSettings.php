<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Trafik qiymətləri: config/traffic.php başlanğıc dəyərlərdir,
 * admin paneldə saxlanılan dəyərlər onların üzərinə yazılır.
 */
class TrafficSettings
{
    public const KEY = 'traffic';

    /** Ölkəni satışdan çıxarmaq üçün xüsusi qrup */
    public const OFF = 'off';

    /** Admin paneldən dəyişdirilə bilən hissələr */
    public const EDITABLE = ['sources', 'devices', 'tiers', 'countries', 'discounts', 'durations', 'default_duration', 'max_countries'];

    /** Ölkələr daxil olmaqla bütün ayarlar (söndürülmüş ölkələr də) */
    public static function raw(): array
    {
        $config = config('traffic');
        $saved = (array) Setting::getValue(self::KEY, []);

        foreach (self::EDITABLE as $key) {
            if (array_key_exists($key, $saved)) {
                // Ölkə siyahısı koddan gəlir (adlar lang faylındadır); admin yalnız qrupu dəyişir
                $config[$key] = $key === 'countries'
                    ? array_merge($config['countries'], array_intersect_key($saved['countries'], $config['countries']))
                    : $saved[$key];
            }
        }

        if (isset($saved['visits'])) {
            $config['visits'] = array_merge($config['visits'], $saved['visits']);
        }

        ksort($config['discounts']);

        return $config;
    }

    /** Saytda istifadə olunan ayarlar: söndürülmüş ölkələr çıxarılır */
    public static function all(): array
    {
        $config = self::raw();
        $config['countries'] = array_filter($config['countries'], fn ($tier) => $tier !== self::OFF);

        return $config;
    }

    public static function save(array $values): void
    {
        Setting::setValue(self::KEY, $values);
    }

    public static function reset(): void
    {
        Setting::forget(self::KEY);
    }
}
