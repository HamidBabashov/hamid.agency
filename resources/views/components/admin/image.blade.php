@props(['name' => 'image', 'current' => null, 'label' => null])
<div>
    <label for="f-{{ $name }}" class="label">{{ $label ?? __('admin.fields.'.$name) }}</label>
    @if ($current)
        <div class="mb-3 flex items-center gap-4">
            <img src="{{ upload_url($current) }}" alt="{{ __('admin.labels.current_image') }}" class="h-20 w-32 rounded object-cover">
            <label class="inline-flex items-center gap-2 text-sm text-red"><input type="checkbox" name="remove_{{ $name }}" value="1" class="rounded border-line text-red"> {{ __('admin.actions.remove_image') }}</label>
        </div>
    @endif
    <input id="f-{{ $name }}" type="file" name="{{ $name }}" accept="image/jpeg,image/png,image/webp,image/gif"
           class="block w-full text-sm text-muted file:mr-4 file:rounded file:border-0 file:bg-blue-soft file:px-4 file:py-2 file:text-sm file:font-semibold file:text-blue hover:file:bg-blue-soft">
    <p class="mt-1 text-xs text-muted">{{ __('admin.hints.image') }}</p>
    @error($name)<p class="field-error">{{ $message }}</p>@enderror
</div>
