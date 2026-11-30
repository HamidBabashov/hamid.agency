@props(['value'])
<span @class(['inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold', 'bg-blue-soft text-blue' => $value, 'bg-line text-muted' => ! $value])>
    {{ $value ? __('admin.labels.active') : __('admin.labels.inactive') }}
</span>
