<?php

namespace App\Http\Requests;

use App\Services\TrafficPricing;
use App\Support\TrafficSettings;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Veb sayt trafiki sifarişi.
 */
class TrafficOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $c = TrafficSettings::all();

        return [
            'website_url' => ['required', 'string', 'max:255', 'url:http,https'],
            'traffic_source' => ['required', Rule::in(array_keys($c['sources']))],
            'device' => ['required', Rule::in(array_keys($c['devices']))],
            'countries' => ['required', 'array', 'min:1', 'max:'.$c['max_countries']],
            'countries.*' => ['distinct', Rule::in(array_keys($c['countries']))],
            'visits' => ['required', 'integer', 'min:'.$c['visits']['min'], 'max:'.$c['visits']['max'], 'multiple_of:'.$c['visits']['step']],
            'duration_days' => ['required', 'integer', Rule::in($c['durations'])],
            'start_date' => ['nullable', 'date', 'after_or_equal:today', 'before:+1 year'],
            'keywords' => ['nullable', 'string', 'max:500'],

            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:150'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9 +()\-]{7,30}$/'],
            'company' => ['nullable', 'string', 'max:150'],
            'message' => ['nullable', 'string', 'max:3000'],
            'accept_terms' => ['accepted'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $url = trim((string) $this->input('website_url'));
        if ($url !== '' && ! preg_match('#^https?://#i', $url)) {
            $url = 'https://'.$url;
        }

        $countries = array_values(array_unique(array_map('strval', (array) $this->input('countries', []))));
        // "Bütün dünya" seçilibsə, digər ölkələr lazımsızdır
        if (in_array('WW', $countries, true)) {
            $countries = ['WW'];
        }

        $this->merge(['website_url' => $url, 'countries' => $countries]);
    }

    public function attributes(): array
    {
        return __('site.attributes') + __('traffic.attributes');
    }

    /** Bazadakı "details" JSON-u: seçimlər + sifariş anındakı qiymət */
    public function details(): array
    {
        $data = $this->validated();
        $price = app(TrafficPricing::class)->quote($data['traffic_source'], $data['device'], $data['countries'], (int) $data['visits']);

        return array_filter([
            'website_url' => $data['website_url'],
            'traffic_source' => $data['traffic_source'],
            'countries' => $data['countries'],
            'device' => $data['device'],
            'visits' => (int) $data['visits'],
            'duration_days' => (int) $data['duration_days'],
            'start_date' => $data['start_date'] ?? null,
            'keywords' => $data['keywords'] ?? null,
            'discount' => $price['discount'] ? $price['discount'].'%' : null,
            'price' => money($price['total']),
        ], fn ($value) => filled($value));
    }
}
