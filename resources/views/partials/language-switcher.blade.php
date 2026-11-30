@php
    $alternates = \App\Support\LocaleUrls::all();
    $locale = app()->getLocale();
@endphp
<div x-data="{ open: false }" class="relative" @click.outside="open = false">
    <button type="button" @click="open = !open" :aria-expanded="open" aria-haspopup="true"
            class="flex items-center gap-1 rounded-full px-2.5 py-2 text-sm font-semibold text-fg transition hover:bg-black-2/5">
        <x-icon name="globe" class="h-4 w-4" />
        <span>{{ __('site.language.short.'.$locale) }}</span>
        <span class="sr-only">{{ __('site.language.switch') }}</span>
    </button>
    <div x-cloak x-show="open" x-transition.opacity class="absolute right-0 mt-3 w-44 rounded border border-line/80 bg-surface p-1.5 shadow-hover" role="menu">
        @foreach ($alternates as $altLocale => $url)
            <a href="{{ $url }}" hreflang="{{ $altLocale }}" lang="{{ $altLocale }}" role="menuitem"
               class="flex items-center justify-between rounded px-3 py-2 text-sm hover:bg-bg {{ $altLocale === $locale ? 'font-semibold text-blue' : 'text-muted' }}">
                {{ __('site.language.names.'.$altLocale) }}
                @if ($altLocale === $locale)
                    <x-icon name="check" class="h-4 w-4" />
                @endif
            </a>
        @endforeach
    </div>
</div>
