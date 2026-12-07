{{-- Trafik sifarişinin gedişatı: "900 / 1 000 ziyarət" + zolaq --}}
@props(['order'])
@php
    $progress = $order->progress();
    $num = fn ($n) => number_format((int) $n, 0, '.', ' ');
@endphp
@if ($progress)
    <div {{ $attributes }}>
        <div class="flex flex-wrap items-end justify-between gap-2">
            <p class="text-3xl font-extrabold tracking-tight text-fg">
                {{ $num($progress['done']) }} <span class="text-lg font-semibold text-muted">/ {{ $num($progress['total']) }} {{ __('traffic.visits_unit') }}</span>
            </p>
            <p class="text-lg font-bold text-blue">{{ $progress['percent'] }}%</p>
        </div>
        <div class="mt-3 h-3 overflow-hidden rounded-full bg-line" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $progress['percent'] }}"
             aria-label="{{ __('traffic.track.progress') }}">
            <div class="h-full rounded-full bg-blue transition-all" style="width: {{ $progress['percent'] }}%"></div>
        </div>
        <p class="mt-2 text-xs text-muted">
            @if ($progress['done'] >= $progress['total'] && $progress['total'] > 0)
                {{ __('traffic.track.done') }}
            @else
                {{ __('traffic.track.remaining', ['count' => $num(max(0, $progress['total'] - $progress['done']))]) }}
            @endif
            · {{ __('traffic.track.updated', ['date' => $order->updated_at->translatedFormat('d F Y, H:i')]) }}
        </p>
    </div>
@endif
