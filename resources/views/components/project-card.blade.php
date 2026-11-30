@props(['project'])
<article {{ $attributes->class('card card-hover group overflow-hidden') }}>
    <div class="m-2 aspect-[16/10] overflow-hidden rounded bg-bg">
        @if ($project->image)
            <img src="{{ upload_url($project->image) }}" alt="{{ $project->t('title') }}" loading="lazy" decoding="async"
                 width="1200" height="750" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
        @else
            <div class="grid h-full place-items-center text-white/80"><x-icon name="image" class="h-12 w-12" /></div>
        @endif
    </div>
    <div class="px-5 pb-6 pt-3">
        @if ($project->category)
            <p class="text-xs font-semibold uppercase tracking-wider text-red">{{ $project->category->t('name') }}</p>
        @endif
        <h3 class="mt-1 text-lg font-semibold text-fg">{{ $project->t('title') }}</h3>
        @if ($project->t('summary'))
            <p class="mt-2 text-sm text-muted">{{ $project->t('summary') }}</p>
        @endif
        <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-muted">
            @if ($project->client)
                <span>{{ __('portfolio.client') }}: <strong class="font-medium text-fg">{{ $project->client }}</strong></span>
            @endif
            @if ($project->year)
                <span>{{ __('portfolio.year') }}: {{ $project->year }}</span>
            @endif
            @if ($project->url)
                <a href="{{ $project->url }}" target="_blank" rel="noopener nofollow" class="ml-auto inline-flex items-center gap-1 font-semibold text-blue hover:underline">
                    {{ __('site.actions.visit_site') }} <x-icon name="external-link" class="h-3.5 w-3.5" />
                </a>
            @endif
        </div>
    </div>
</article>
