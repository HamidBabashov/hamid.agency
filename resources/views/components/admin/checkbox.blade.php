@props(['name', 'label', 'checked' => false, 'hint' => null])
<div>
    <input type="hidden" name="{{ $name }}" value="0">
    <label class="inline-flex items-center gap-2.5 text-sm font-medium text-fg">
        <input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $checked)) class="h-4 w-4 rounded border-line text-blue focus:ring-blue-600">
        {{ $label }}
    </label>
    @if ($hint)<p class="mt-1 text-xs text-muted">{{ $hint }}</p>@endif
</div>
