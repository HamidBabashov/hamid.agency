<?php

namespace App\Models;

use App\Models\Concerns\HasStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

    protected $casts = ['details' => 'array'];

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
