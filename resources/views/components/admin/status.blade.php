@props(['status'])
@php
    $styles = [
        'new' => 'bg-red/10 text-red',
        'contacted' => 'bg-blue-soft text-blue',
        'completed' => 'bg-blue-soft text-blue',
    ];
@endphp
<span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $styles[$status] ?? 'bg-bg text-fg' }}">{{ __('admin.statuses.'.$status) }}</span>
