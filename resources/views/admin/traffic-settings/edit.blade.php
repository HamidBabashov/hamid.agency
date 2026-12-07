@extends('layouts.admin')
@section('title', __('admin.nav.traffic_settings'))

@section('content')
    @php
        $cur = config('agency.currency');
        $tierOptions = collect(array_keys($settings['tiers']))->mapWithKeys(fn ($t) => [$t => __('admin.traffic.tiers.'.$t)])->all()
            + [\App\Support\TrafficSettings::OFF => __('admin.traffic.off')];
        $discountRows = collect($settings['discounts'])->map(fn ($p, $v) => ['visits' => $v, 'percent' => $p])->values()
            ->pad(\App\Http\Controllers\Admin\TrafficSettingsController::DISCOUNT_ROWS, ['visits' => null, 'percent' => null]);
    @endphp

    <p class="mb-6 max-w-3xl text-sm text-muted">{{ __('admin.traffic.intro') }}</p>

    <form method="POST" action="{{ route('admin.traffic-settings.update') }}" class="space-y-6">
        @csrf @method('PUT')

        <div class="grid gap-6 xl:grid-cols-2">
            <x-admin.panel :title="__('admin.traffic.sources_title')">
                <p class="text-xs text-muted">{{ __('admin.traffic.sources_hint', ['currency' => $cur]) }}</p>
                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach ($settings['sources'] as $key => $price)
                        <x-field name="sources[{{ $key }}]" type="number" step="0.01" min="0.01" required
                                 :label="__('quote.options.traffic_source.'.$key).' ('.$cur.')'" :value="old('sources.'.$key, $price)" />
                    @endforeach
                </div>
            </x-admin.panel>

            <x-admin.panel :title="__('admin.traffic.factors_title')">
                <p class="text-xs text-muted">{{ __('admin.traffic.factors_hint') }}</p>
                <div class="grid gap-4 sm:grid-cols-3">
                    @foreach ($settings['devices'] as $key => $factor)
                        <x-field name="devices[{{ $key }}]" type="number" step="0.01" min="0.1" required
                                 :label="__('quote.options.device.'.$key).' (×)'" :value="old('devices.'.$key, $factor)" />
                    @endforeach
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach ($settings['tiers'] as $key => $factor)
                        <x-field name="tiers[{{ $key }}]" type="number" step="0.01" min="0.1" required
                                 :label="__('admin.traffic.tiers.'.$key).' (×)'" :value="old('tiers.'.$key, $factor)" />
                    @endforeach
                </div>
            </x-admin.panel>
        </div>

        <x-admin.panel :title="__('admin.traffic.countries_title')">
            <p class="text-xs text-muted">{{ __('admin.traffic.countries_hint') }}</p>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($settings['countries'] as $code => $tier)
                    <x-field name="countries[{{ $code }}]" type="select" required :options="$tierOptions"
                             :label="__('traffic.countries.'.$code).($code !== 'WW' ? ' ('.$code.')' : '')" :value="old('countries.'.$code, $tier)" />
                @endforeach
            </div>
            <div class="max-w-xs">
                <x-field name="max_countries" type="number" min="1" required :label="__('admin.traffic.attributes.max_countries')" :value="old('max_countries', $settings['max_countries'])" />
            </div>
        </x-admin.panel>

        <div class="grid gap-6 xl:grid-cols-2">
            <x-admin.panel :title="__('admin.traffic.volume_title')">
                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach (['min', 'max', 'step', 'default'] as $key)
                        <x-field name="visits[{{ $key }}]" type="number" min="1" required
                                 :label="__('admin.traffic.visit_labels.'.$key)" :value="old('visits.'.$key, $settings['visits'][$key])" />
                    @endforeach
                </div>
                <x-field name="packages" :label="__('admin.traffic.attributes.packages')" required
                         :value="is_array(old('packages')) ? implode(', ', old('packages')) : old('packages', implode(', ', $settings['visits']['packages']))"
                         :hint="__('admin.traffic.list_hint')" />
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-field name="durations" :label="__('admin.traffic.attributes.durations')" required
                             :value="is_array(old('durations')) ? implode(', ', old('durations')) : old('durations', implode(', ', $settings['durations']))"
                             :hint="__('admin.traffic.durations_hint')" />
                    <x-field name="default_duration" type="number" min="1" required :label="__('admin.traffic.attributes.default_duration')" :value="old('default_duration', $settings['default_duration'])" />
                </div>
            </x-admin.panel>

            <x-admin.panel :title="__('admin.traffic.discounts_title')">
                <p class="text-xs text-muted">{{ __('admin.traffic.discounts_hint') }}</p>
                <div class="space-y-3">
                    @foreach ($discountRows as $i => $row)
                        <div class="grid grid-cols-2 gap-3">
                            <x-field name="discounts[{{ $i }}][visits]" type="number" min="1" :label="__('admin.traffic.attributes.discount_visits')"
                                     :value="old('discounts.'.$i.'.visits', $row['visits'])" />
                            <x-field name="discounts[{{ $i }}][percent]" type="number" min="1" max="90" :label="__('admin.traffic.attributes.discount_percent')"
                                     :value="old('discounts.'.$i.'.percent', $row['percent'])" />
                        </div>
                    @endforeach
                </div>
            </x-admin.panel>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ lroute('traffic', [], config('agency.default_locale')) }}" target="_blank" class="btn-outline">{{ __('admin.nav.view_site') }} <x-icon name="external-link" class="h-4 w-4" /></a>
            <button type="submit" class="btn-primary px-8">{{ __('admin.actions.save') }}</button>
        </div>
    </form>

    <form method="POST" action="{{ route('admin.traffic-settings.reset') }}" class="mt-10 border-t border-line pt-6"
          onsubmit="return confirm(@js(__('admin.traffic.reset_confirm')))">
        @csrf @method('DELETE')
        <button class="text-sm font-medium text-red hover:underline">{{ __('admin.traffic.reset') }}</button>
        <p class="mt-1 text-xs text-muted">{{ __('admin.traffic.reset_hint') }}</p>
    </form>
@endsection
