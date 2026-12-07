@extends('layouts.app')

@section('title', __('seo.traffic.title'))
@section('description', __('seo.traffic.description'))

@push('head')
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => __('seo.traffic.title'),
        'serviceType' => 'Website traffic',
        'provider' => ['@type' => 'Organization', 'name' => __('site.brand'), 'url' => url('/')],
        'offers' => ['@type' => 'Offer', 'priceCurrency' => config('agency.currency'), 'price' => (string) min($config['sources'])],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')
    @php
        $visits = $config['visits'];
        $initial = [
            'source' => old('traffic_source', 'google_ads'),
            'device' => old('device', 'all'),
            'countries' => array_values(array_intersect((array) old('countries', ['AZ']), array_keys($config['countries']))),
            'visits' => (int) old('visits', $visits['default']),
            'duration' => (int) old('duration_days', $config['default_duration']),
        ];
        $jsConfig = [
            'sources' => $config['sources'],
            'devices' => $config['devices'],
            'tiers' => $config['tiers'],
            'countries' => $config['countries'],
            'discounts' => $config['discounts'],
            'maxCountries' => $config['max_countries'],
            'visits' => $visits,
            'currency' => config('agency.currency_symbol'),
        ];
        $countryNames = __('traffic.countries');
        $labels = [
            'sources' => __('quote.options.traffic_source'),
            'devices' => __('quote.options.device'),
            'countries' => $countryNames,
            'days' => __('traffic.days'),
        ];
        $num = fn ($n) => number_format((int) $n, 0, '.', ' ');
        $step = fn (int $n, string $title) => '<span class="grid h-8 w-8 place-items-center rounded-full bg-black text-sm text-white">'.$n.'</span>'.e($title);
    @endphp

    <x-page-header :eyebrow="__('traffic.eyebrow')" :title="__('traffic.title')" :lead="__('traffic.lead')" />

    <section class="section">
        <div class="container">
            @if (session('success'))
                <x-alert class="mb-8 text-base">{{ session('success') }}</x-alert>
            @endif
            <x-form-errors />

            <form method="POST" action="{{ lroute('traffic.store') }}" class="relative grid gap-8 lg:grid-cols-12"
                  x-data="trafficOrder(@js($jsConfig), @js($initial), @js($labels))" @submit="sending = true">
                @csrf
                <x-spam-protection />

                <div class="space-y-8 lg:col-span-8">
                    {{-- 1. Sayt və mənbə --}}
                    <fieldset class="card p-6 sm:p-8">
                        <legend class="sr-only">{{ __('traffic.steps.website') }}</legend>
                        <h2 class="flex items-center gap-3 text-lg font-bold text-fg">{!! $step(1, __('traffic.steps.website')) !!}</h2>

                        <x-field name="website_url" type="url" class="mt-6" :label="__('quote.fields.website_url')" required maxlength="255"
                                 placeholder="https://example.az" :hint="__('traffic.hints.website_url')" autocapitalize="none" spellcheck="false" />

                        <p class="label mt-6">{{ __('quote.fields.traffic_source') }}<span class="text-red"> *</span></p>
                        <div class="grid gap-3 sm:grid-cols-2">
                            @foreach (array_keys($config['sources']) as $source)
                                <label class="relative flex cursor-pointer items-start gap-3 rounded border-2 p-4 transition"
                                       :class="source === @js($source) ? 'border-blue bg-blue-soft/60' : 'border-line'">
                                    <input type="radio" name="traffic_source" value="{{ $source }}" x-model="source" class="sr-only" required @checked($initial['source'] === $source)>
                                    <span>
                                        <span class="block font-semibold text-fg">{{ __('quote.options.traffic_source.'.$source) }}</span>
                                        <span class="mt-0.5 block text-sm text-muted">{{ __('traffic.source_hints.'.$source) }}</span>
                                    </span>
                                    <x-icon name="check-circle" class="absolute right-3 top-3 h-5 w-5 text-blue" x-show="source === {{ \Illuminate\Support\Js::from($source) }}" x-cloak />
                                </label>
                            @endforeach
                        </div>
                        @error('traffic_source')<p class="field-error">{{ $message }}</p>@enderror
                    </fieldset>

                    {{-- 2. Hədəfləmə: ölkə və cihaz --}}
                    <fieldset class="card p-6 sm:p-8">
                        <legend class="sr-only">{{ __('traffic.steps.targeting') }}</legend>
                        <h2 class="flex items-center gap-3 text-lg font-bold text-fg">{!! $step(2, __('traffic.steps.targeting')) !!}</h2>

                        <p class="label mt-6">{{ __('quote.fields.device') }}<span class="text-red"> *</span></p>
                        <div class="grid gap-3 sm:grid-cols-3">
                            @foreach (['all' => 'layers', 'mobile' => 'smartphone', 'desktop' => 'monitor'] as $device => $icon)
                                <label class="flex cursor-pointer items-center gap-3 rounded border-2 px-4 py-3 transition"
                                       :class="device === @js($device) ? 'border-blue bg-blue-soft/60' : 'border-line'">
                                    <input type="radio" name="device" value="{{ $device }}" x-model="device" class="sr-only" required @checked($initial['device'] === $device)>
                                    <x-icon :name="$icon" class="h-5 w-5 text-blue" />
                                    <span class="text-sm font-semibold text-fg">{{ __('quote.options.device.'.$device) }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('device')<p class="field-error">{{ $message }}</p>@enderror

                        <div class="mt-6 flex flex-wrap items-end justify-between gap-3">
                            <p class="label mb-0">{{ __('quote.fields.countries') }}<span class="text-red"> *</span>
                                <span class="ml-1 text-xs font-normal text-muted" x-text="'(' + countries.length + '/' + cfg.maxCountries + ')'"></span>
                            </p>
                            <input type="search" x-model="countryQuery" class="input w-full py-2 text-sm sm:w-56" placeholder="{{ __('traffic.hints.country_search') }}" aria-label="{{ __('traffic.hints.country_search') }}">
                        </div>
                        <div class="mt-3 grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($config['countries'] as $code => $tier)
                                <label class="flex cursor-pointer items-center gap-2.5 rounded border px-3 py-2 text-sm transition"
                                       x-show="matchesCountry(@js($code), @js($countryNames[$code]))"
                                       :class="countries.includes(@js($code)) ? 'border-blue bg-blue-soft/60 text-fg' : 'border-line text-muted'">
                                    <input type="checkbox" name="countries[]" value="{{ $code }}" x-model="countries" @change="normalizeCountries(@js($code))"
                                           :disabled="!countries.includes(@js($code)) && countries.length >= cfg.maxCountries"
                                           class="rounded border-line text-blue focus:ring-blue" @checked(in_array($code, $initial['countries'], true))>
                                    <span class="font-medium">{{ $countryNames[$code] }}</span>
                                    @if ($code !== 'WW')<span class="ml-auto text-xs text-muted">{{ $code }}</span>@endif
                                </label>
                            @endforeach
                        </div>
                        <p class="mt-2 text-xs text-muted">{{ __('traffic.hints.countries', ['max' => $config['max_countries']]) }}</p>
                        @error('countries')<p class="field-error">{{ $message }}</p>@enderror
                        @error('countries.*')<p class="field-error">{{ $message }}</p>@enderror

                        <x-field name="keywords" class="mt-6" :label="__('quote.fields.keywords')" maxlength="500" :placeholder="__('traffic.hints.keywords')" />
                    </fieldset>

                    {{-- 3. Həcm və müddət --}}
                    <fieldset class="card p-6 sm:p-8">
                        <legend class="sr-only">{{ __('traffic.steps.volume') }}</legend>
                        <h2 class="flex items-center gap-3 text-lg font-bold text-fg">{!! $step(3, __('traffic.steps.volume')) !!}</h2>

                        <p class="label mt-6">{{ __('quote.fields.visits') }}<span class="text-red"> *</span></p>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($visits['packages'] as $package)
                                <button type="button" @click="visits = {{ $package }}"
                                        class="rounded-full border px-4 py-2 text-sm font-semibold transition"
                                        :class="Number(visits) === {{ $package }} ? 'border-blue bg-blue text-white' : 'border-line text-fg hover:border-blue'">
                                    {{ $num($package) }}
                                </button>
                            @endforeach
                        </div>
                        <div class="mt-4 grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="f-visits" class="label">{{ __('traffic.custom') }}</label>
                                <input id="f-visits" type="number" name="visits" x-model.number="visits" @blur="clampVisits()"
                                       min="{{ $visits['min'] }}" max="{{ $visits['max'] }}" step="{{ $visits['step'] }}" required
                                       value="{{ $initial['visits'] }}" class="input @error('visits') border-red @enderror">
                                <p class="mt-1 text-xs text-muted">{{ __('traffic.hints.visits', ['min' => $num($visits['min']), 'max' => $num($visits['max']), 'step' => $num($visits['step'])]) }}</p>
                                @error('visits')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="f-duration_days" class="label">{{ __('quote.fields.duration_days') }}<span class="text-red"> *</span></label>
                                <select id="f-duration_days" name="duration_days" x-model.number="duration" required class="input @error('duration_days') border-red @enderror">
                                    @foreach ($config['durations'] as $days)
                                        <option value="{{ $days }}" @selected($initial['duration'] === $days)>{{ __('traffic.days', ['count' => $days]) }}</option>
                                    @endforeach
                                </select>
                                <p class="mt-1 text-xs text-muted">{{ __('traffic.per_day') }} <span class="font-semibold text-fg" x-text="fmt(perDay)"></span> {{ __('traffic.visits_unit') }}</p>
                                @error('duration_days')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                            <x-field name="start_date" type="date" :label="__('quote.fields.start_date')" :hint="__('traffic.hints.start_date')" :min="now()->toDateString()" />
                        </div>
                    </fieldset>

                    {{-- 4. Əlaqə --}}
                    <fieldset class="card p-6 sm:p-8">
                        <legend class="sr-only">{{ __('traffic.steps.contact') }}</legend>
                        <h2 class="flex items-center gap-3 text-lg font-bold text-fg">{!! $step(4, __('traffic.steps.contact')) !!}</h2>
                        <p class="mt-1 text-sm text-muted">{{ __('site.form.required_hint') }}</p>
                        <div class="mt-6 grid gap-5 sm:grid-cols-2">
                            <x-field name="name" :value="auth()->user()?->name" :label="__('site.form.name')" required maxlength="100" autocomplete="name" :placeholder="__('site.form.placeholders.name')" />
                            <x-field name="company" :value="auth()->user()?->company" :label="__('site.form.company')" maxlength="150" autocomplete="organization" :placeholder="__('site.form.placeholders.company')" />
                            <x-field name="email" :value="auth()->user()?->email" type="email" :label="__('site.form.email')" required maxlength="150" autocomplete="email" :placeholder="__('site.form.placeholders.email')" />
                            <x-field name="phone" :value="auth()->user()?->phone" type="tel" :label="__('site.form.phone')" required maxlength="30" autocomplete="tel" :placeholder="__('site.form.placeholders.phone')" />
                        </div>
                        <x-field name="message" type="textarea" rows="3" class="mt-5" :label="__('quote.fields.message')" maxlength="3000" />

                        <label class="mt-5 flex items-start gap-3 text-sm text-muted">
                            <input type="checkbox" name="accept_terms" value="1" required class="mt-0.5 rounded border-line text-blue focus:ring-blue" @checked(old('accept_terms'))>
                            <span>{{ __('traffic.accept_terms') }}</span>
                        </label>
                        @error('accept_terms')<p class="field-error">{{ $message }}</p>@enderror
                    </fieldset>
                </div>

                {{-- Xülasə və qiymət (canlı hesablanır, server yenidən yoxlayır) --}}
                <aside class="lg:col-span-4">
                    <div class="card p-6 lg:sticky lg:top-28" aria-live="polite">
                        <h2 class="text-lg font-bold text-fg">{{ __('traffic.summary.title') }}</h2>
                        <dl class="mt-5 space-y-3 text-sm">
                            <div class="flex justify-between gap-4"><dt class="text-muted">{{ __('quote.fields.traffic_source') }}</dt><dd class="text-right font-medium text-fg" x-text="labels.sources[source]"></dd></div>
                            <div class="flex justify-between gap-4"><dt class="text-muted">{{ __('quote.fields.device') }}</dt><dd class="text-right font-medium text-fg" x-text="labels.devices[device]"></dd></div>
                            <div class="flex justify-between gap-4"><dt class="text-muted">{{ __('quote.fields.countries') }}</dt><dd class="text-right font-medium text-fg" x-text="countries.map(c => labels.countries[c]).join(', ') || '—'"></dd></div>
                            <div class="flex justify-between gap-4"><dt class="text-muted">{{ __('quote.fields.visits') }}</dt><dd class="font-medium text-fg" x-text="fmt(visits)"></dd></div>
                            <div class="flex justify-between gap-4"><dt class="text-muted">{{ __('quote.fields.duration_days') }}</dt><dd class="font-medium text-fg" x-text="labels.days.replace(':count', duration)"></dd></div>
                        </dl>
                        <dl class="mt-5 space-y-2 border-t border-line pt-5 text-sm">
                            <div class="flex justify-between"><dt class="text-muted">{{ __('traffic.summary.rate') }}</dt><dd class="text-fg" x-text="money(price.rate)"></dd></div>
                            <div class="flex justify-between"><dt class="text-muted">{{ __('traffic.summary.subtotal') }}</dt><dd class="text-fg" x-text="money(price.subtotal)"></dd></div>
                            <div class="flex justify-between text-blue" x-show="price.discount > 0" x-cloak><dt>{{ __('traffic.summary.discount') }} (<span x-text="price.discount"></span>%)</dt><dd x-text="'−' + money(price.subtotal - price.total)"></dd></div>
                            <div class="flex items-baseline justify-between border-t border-line pt-3"><dt class="font-semibold text-fg">{{ __('traffic.summary.total') }}</dt><dd class="text-2xl font-extrabold text-fg" x-text="money(price.total)"></dd></div>
                        </dl>

                        <button type="submit" class="btn-accent mt-6 w-full py-3.5 text-base" :disabled="sending || countries.length === 0">
                            <span x-text="sending ? @js(__('site.form.sending')) : @js(__('traffic.submit'))">{{ __('traffic.submit') }}</span>
                        </button>
                        <p class="mt-4 text-xs text-muted">
                            {{ __('traffic.summary.note') }}
                            {!! __('site.form.privacy_note', ['link' => '<a href="'.e(lroute('privacy')).'" class="underline hover:text-blue">'.e(__('site.form.privacy_link')).'</a>']) !!}
                        </p>

                        <div class="mt-5 rounded bg-bg p-4 text-xs text-muted">
                            <p class="font-semibold text-fg">{{ __('traffic.summary.discounts') }}</p>
                            <ul class="mt-2 space-y-1">
                                @foreach ($config['discounts'] as $threshold => $percent)
                                    <li>{{ __('traffic.summary.discount_row', ['visits' => $num($threshold), 'percent' => $percent]) }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </aside>

            </form>
        </div>
    </section>

    <section class="section bg-bg">
        <div class="container">
            <x-section-heading :title="__('traffic.features.title')" />
            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (__('traffic.features.items') as $item)
                    <div class="card p-6">
                        <span class="grid h-11 w-11 place-items-center rounded bg-blue-soft text-blue"><x-icon :name="$item['icon']" /></span>
                        <h3 class="mt-4 font-semibold text-fg">{{ $item['title'] }}</h3>
                        <p class="mt-2 text-sm text-muted">{{ $item['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @include('partials.faq', ['title' => __('traffic.faq.title'), 'items' => __('traffic.faq.items')])
@endsection
