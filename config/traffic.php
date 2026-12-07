<?php

/*
|--------------------------------------------------------------------------
| Veb sayt trafiki satışı
|--------------------------------------------------------------------------
| Trafik reklam kampaniyaları (Google Ads, Meta, TikTok, native şəbəkələr)
| vasitəsilə real istifadəçilərdən gəlir. Qiymətlər 1 000 ziyarət üçündür
| (AZN). Qiymət serverdə yenidən hesablanır — brauzerdən gələn məbləğə
| etibar edilmir. Qiymətləri dəyişmək üçün bu faylı redaktə edin və
| serverdə "php artisan config:cache" icra edin.
*/

return [
    // Ziyarət sayı: minimum, maksimum, addım və hazır paketlər
    'visits' => [
        'min' => 1000,
        'max' => 1000000,
        'step' => 1000,
        'packages' => [5000, 10000, 25000, 50000, 100000],
        'default' => 10000,
    ],

    // Trafik mənbəyi => 1 000 ziyarətin baza qiyməti (AZN)
    'sources' => [
        'google_ads' => 9.00,
        'meta' => 7.00,
        'tiktok' => 6.00,
        'native' => 4.00,
        'mixed' => 5.00,
    ],

    // Cihaz => qiymət əmsalı
    'devices' => [
        'all' => 1.00,
        'mobile' => 1.00,
        'desktop' => 1.20,
    ],

    // Ölkə qrupları => əmsal. Bir neçə ölkə seçildikdə ən yüksək əmsal tətbiq olunur.
    'tiers' => [
        'tier1' => 2.00,
        'tier2' => 1.30,
        'tier3' => 1.00,
        'worldwide' => 0.80,
    ],

    // Ölkə kodu (ISO 3166-1 alpha-2) => qrup. "WW" — bütün dünya.
    'countries' => [
        'AZ' => 'tier3',
        'TR' => 'tier2',
        'GE' => 'tier3',
        'RU' => 'tier2',
        'KZ' => 'tier3',
        'UZ' => 'tier3',
        'UA' => 'tier3',
        'AE' => 'tier2',
        'SA' => 'tier2',
        'PL' => 'tier2',
        'DE' => 'tier1',
        'GB' => 'tier1',
        'FR' => 'tier1',
        'IT' => 'tier1',
        'NL' => 'tier1',
        'US' => 'tier1',
        'CA' => 'tier1',
        'WW' => 'worldwide',
    ],
    'max_countries' => 10,

    // Kampaniyanın müddəti (gün): ziyarətlər bu günlərə bərabər paylanır
    'durations' => [7, 14, 30, 60],
    'default_duration' => 30,

    // Həcm endirimi: ziyarət sayı >= açar olduqda faiz
    'discounts' => [
        25000 => 5,
        50000 => 10,
        100000 => 15,
    ],
];
