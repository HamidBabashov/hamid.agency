<?php

namespace App\Services;

use App\Support\TrafficSettings;

/**
 * Trafik sifarişinin qiymətini hesablayır (TrafficSettings: config/traffic.php + admin panel).
 * Eyni düstur resources/js/app.js-dəki "trafficOrder" komponentində də var.
 */
class TrafficPricing
{
    /**
     * @param  array<int, string>  $countries
     * @return array{rate: float, subtotal: float, discount: int, total: float}
     */
    public function quote(string $source, string $device, array $countries, int $visits): array
    {
        $config = TrafficSettings::all();

        $base = (float) ($config['sources'][$source] ?? 0);
        $deviceFactor = (float) ($config['devices'][$device] ?? 1);
        $tierFactor = collect($countries)
            ->map(fn ($code) => (float) ($config['tiers'][$config['countries'][$code] ?? 'worldwide'] ?? 1))
            ->max() ?? 1.0;

        $rate = round($base * $deviceFactor * $tierFactor, 2);
        $subtotal = round($rate * $visits / 1000, 2);
        $discount = $this->discountFor($visits);
        $total = round($subtotal * (100 - $discount) / 100, 2);

        return compact('rate', 'subtotal', 'discount', 'total');
    }

    public function discountFor(int $visits): int
    {
        $discount = 0;
        foreach (TrafficSettings::all()['discounts'] as $threshold => $percent) {
            if ($visits >= (int) $threshold) {
                $discount = max($discount, (int) $percent);
            }
        }

        return $discount;
    }
}
