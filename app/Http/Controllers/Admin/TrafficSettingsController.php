<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\TrafficSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Trafik qiymətləri: mənbə qiymətləri, cihaz və ölkə əmsalları,
 * ölkələrin qrupları, endirimlər, paketlər və müddətlər.
 */
class TrafficSettingsController extends Controller
{
    /** Formada göstərilən endirim sətirlərinin sayı */
    public const DISCOUNT_ROWS = 5;

    public function edit(): View
    {
        return view('admin.traffic-settings.edit', [
            'settings' => TrafficSettings::raw(),
            'defaults' => config('traffic'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $defaults = config('traffic');
        $tierKeys = array_keys($defaults['tiers']);

        $request->merge([
            'packages' => $this->intList($request->input('packages')),
            'durations' => $this->intList($request->input('durations')),
        ]);

        $validator = Validator::make($request->all(), [
            'sources' => ['required', 'array'],
            'sources.*' => ['required', 'numeric', 'min:0.01', 'max:100000'],
            'devices' => ['required', 'array'],
            'devices.*' => ['required', 'numeric', 'min:0.1', 'max:10'],
            'tiers' => ['required', 'array'],
            'tiers.*' => ['required', 'numeric', 'min:0.1', 'max:10'],
            'countries' => ['required', 'array'],
            'countries.*' => ['required', Rule::in([...$tierKeys, TrafficSettings::OFF])],
            'discounts' => ['nullable', 'array', 'max:'.self::DISCOUNT_ROWS],
            'discounts.*.visits' => ['nullable', 'integer', 'min:1', 'required_with:discounts.*.percent'],
            'discounts.*.percent' => ['nullable', 'integer', 'min:1', 'max:90', 'required_with:discounts.*.visits'],
            'visits.min' => ['required', 'integer', 'min:1'],
            'visits.max' => ['required', 'integer', 'gte:visits.min', 'max:100000000'],
            'visits.step' => ['required', 'integer', 'min:1'],
            'visits.default' => ['required', 'integer', 'gte:visits.min', 'lte:visits.max'],
            'packages' => ['required', 'array', 'min:1', 'max:8'],
            'packages.*' => ['integer', 'distinct', 'gte:visits.min', 'lte:visits.max'],
            'durations' => ['required', 'array', 'min:1', 'max:8'],
            'durations.*' => ['integer', 'distinct', 'min:1', 'max:365'],
            'default_duration' => ['required', 'integer', Rule::in($request->input('durations', []))],
            'max_countries' => ['required', 'integer', 'min:1', 'max:'.count($defaults['countries'])],
        ], [], __('admin.traffic.attributes'));

        $validator->after(function ($validator) use ($request) {
            $step = (int) $request->input('visits.step') ?: 1;
            foreach ([...$request->input('packages', []), (int) $request->input('visits.min'), (int) $request->input('visits.default')] as $n) {
                if ($n % $step !== 0) {
                    $validator->errors()->add('visits.step', __('admin.traffic.errors.step', ['step' => $step]));
                    break;
                }
            }
            if (! collect($request->input('countries', []))->contains(fn ($tier) => $tier !== TrafficSettings::OFF)) {
                $validator->errors()->add('countries', __('admin.traffic.errors.no_countries'));
            }
        });

        $data = $validator->validate();

        $discounts = collect($data['discounts'] ?? [])
            ->filter(fn ($row) => filled($row['visits'] ?? null) && filled($row['percent'] ?? null))
            ->mapWithKeys(fn ($row) => [(int) $row['visits'] => (int) $row['percent']])
            ->sortKeys()
            ->all();

        $packages = collect($data['packages'])->sort()->values()->all();
        $durations = collect($data['durations'])->sort()->values()->all();

        TrafficSettings::save([
            // Yalnız məlum açarlar saxlanılır: formaya əlavə sahə yazmaq mümkün deyil
            'sources' => $this->floats($data['sources'], $defaults['sources']),
            'devices' => $this->floats($data['devices'], $defaults['devices']),
            'tiers' => $this->floats($data['tiers'], $defaults['tiers']),
            'countries' => array_intersect_key($data['countries'], $defaults['countries']) + $defaults['countries'],
            'discounts' => $discounts,
            'visits' => [
                'min' => (int) $data['visits']['min'],
                'max' => (int) $data['visits']['max'],
                'step' => (int) $data['visits']['step'],
                'default' => (int) $data['visits']['default'],
                'packages' => $packages,
            ],
            'durations' => $durations,
            'default_duration' => (int) $data['default_duration'],
            'max_countries' => (int) $data['max_countries'],
        ]);

        return back()->with('success', __('admin.flash.updated'));
    }

    public function reset(): RedirectResponse
    {
        TrafficSettings::reset();

        return back()->with('success', __('admin.traffic.reset_done'));
    }

    /** "5000, 10 000; 25000" → [5000, 10000, 25000] */
    private function intList(mixed $value): array
    {
        if (is_array($value)) {
            return array_values($value);
        }

        return collect(preg_split('/[,;\n]+/', (string) $value))
            ->map(fn ($v) => preg_replace('/\s+/', '', $v))
            ->filter(fn ($v) => $v !== '')
            ->map(fn ($v) => ctype_digit($v) ? (int) $v : $v)
            ->values()
            ->all();
    }

    /** Yalnız konfiqurasiyada olan açarlar, float kimi */
    private function floats(array $values, array $defaults): array
    {
        return collect($defaults)->mapWithKeys(fn ($default, $key) => [$key => round((float) ($values[$key] ?? $default), 2)])->all();
    }
}
