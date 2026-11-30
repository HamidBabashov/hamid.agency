@props(['type' => 'success'])
@php
    $styles = [
        'success' => 'border-blue/30 bg-blue-soft text-blue',
        'error' => 'border-red/30 bg-red/10 text-red',
    ];
@endphp
<div role="{{ $type === 'error' ? 'alert' : 'status' }}" {{ $attributes->class(['flex gap-3 rounded border p-4 text-sm', $styles[$type]]) }}>
    <x-icon :name="$type === 'error' ? 'x-circle' : 'check-circle'" class="h-5 w-5 shrink-0" />
    <div>{{ $slot }}</div>
</div>
