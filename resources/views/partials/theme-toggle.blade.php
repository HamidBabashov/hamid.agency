<button type="button" x-data @click="$store.theme.toggle()" title="{{ __('site.theme.toggle') }}"
        class="rounded-full p-2 text-fg transition hover:bg-black-2/5">
    <span class="sr-only">{{ __('site.theme.toggle') }}</span>
    <x-icon name="moon" class="h-5 w-5" />
    <x-icon name="sun" class="hidden h-5 w-5" />
</button>
