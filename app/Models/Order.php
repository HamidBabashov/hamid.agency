<?php

namespace App\Models;

use App\Models\Concerns\HasStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasStatus;

    /** details sahəsi => seçim qrupu (lang/quote.php "options") */
    private const OPTION_GROUPS = [
        'web_type' => 'web_type',
        'pages' => 'pages',
        'has_domain' => 'yes_no',
        'app_platform' => 'app_platform',
        'app_type' => 'app_type',
        'has_design' => 'yes_no',
        'budget' => 'budget',
        'deadline' => 'deadline',
        'billing_cycle' => 'billing_cycle',
        'domain_action' => 'domain_action',
        'traffic_source' => 'traffic_source',
        'device' => 'device',
    ];

    public const TRAFFIC = 'traffic';

    /** Bütün sifariş növləri: Service::KEYS + ayrıca bölmələr */
    public const SERVICE_TYPES = [...Service::KEYS, self::TRAFFIC];

    protected $guarded = ['id'];

    protected $casts = ['details' => 'array', 'delivered' => 'integer'];

    protected static function booted(): void
    {
        // Trafik sifarişi üçün müştərinin izləmə linki (təxmin edilə bilməyən açar)
        static::creating(function (Order $order) {
            if ($order->service_type === self::TRAFFIC && ! $order->tracking_token) {
                $order->tracking_token = Str::random(40);
            }
        });
    }

    public function isTraffic(): bool
    {
        return $this->service_type === self::TRAFFIC;
    }

    /** Müştərinin sifarişi izlədiyi ictimai link (hesab tələb olunmur) */
    public function trackingUrl(?string $locale = null): ?string
    {
        return $this->tracking_token
            ? lroute('traffic.track', ['token' => $this->tracking_token], $locale ?? $this->locale)
            : null;
    }

    /**
     * Trafik sifarişinin gedişatı: çatdırılmış / sifariş edilmiş ziyarət.
     *
     * @return array{done: int, total: int, percent: int}|null
     */
    public function progress(): ?array
    {
        if (! $this->isTraffic()) {
            return null;
        }

        $total = (int) ($this->details['visits'] ?? 0);
        $done = (int) $this->delivered;
        $percent = $total > 0 ? (int) min(100, floor($done * 100 / $total)) : 0;

        return compact('done', 'total', 'percent');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Admin panel və email üçün oxunaqlı detallar.
     *
     * @return array<int, array{label: string, value: string}>
     */
    public function detailRows(): array
    {
        $rows = [];

        foreach ((array) $this->details as $key => $value) {
            if ($key === 'hosting_plan_id' || blank($value)) {
                continue;
            }

            $display = match (true) {
                isset(self::OPTION_GROUPS[$key]) => __('quote.options.'.self::OPTION_GROUPS[$key].'.'.$value),
                $key === 'domain_years' => __('quote.years', ['count' => $value]),
                $key === 'countries' => collect((array) $value)->map(fn ($code) => __('traffic.countries.'.$code))->implode(', '),
                $key === 'visits' => number_format((int) $value, 0, '.', ' '),
                $key === 'duration_days' => __('traffic.days', ['count' => $value]),
                default => (string) $value,
            };

            $rows[] = ['label' => __('quote.fields.'.$key), 'value' => $display];
        }

        return $rows;
    }
}
