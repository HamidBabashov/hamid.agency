@props(['status'])
@php
    $styles = [
        'new' => 'bg-red/10 text-red ring-red',
        'contacted' => 'bg-blue-soft text-blue ring-blue/30',
        'completed' => 'bg-blue-soft text-blue ring-blue/30',
    ];
@endphp
<span {{ $attributes->class(['inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset', $styles[$status] ?? '']) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>{{ __('account.statuses.'.$status) }}
</span>
