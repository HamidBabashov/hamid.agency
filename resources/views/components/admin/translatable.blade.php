{{-- AZ və EN sahələri yan-yana --}}
@props(['name', 'item', 'type' => 'text', 'rows' => 4, 'required' => false, 'hint' => null, 'maxlength' => null])
<div class="grid gap-4 md:grid-cols-2">
    @foreach (config('agency.locales') as $locale)
        @php $field = "{$name}_{$locale}"; @endphp
        <div>
            <label for="f-{{ $field }}" class="label flex items-center gap-2">
                <span class="rounded bg-line px-1.5 py-0.5 text-[10px] font-bold uppercase text-fg">{{ $locale }}</span>
                {{ __('admin.fields.'.$name) }}@if ($required)<span class="text-red">*</span>@endif
            </label>
            @if ($type === 'textarea')
                <textarea id="f-{{ $field }}" name="{{ $field }}" rows="{{ $rows }}" @required($required) @if ($maxlength) maxlength="{{ $maxlength }}" @endif
                          @class(['input', 'border-red' => $errors->has($field)])>{{ old($field, $item->{$field}) }}</textarea>
            @else
                <input id="f-{{ $field }}" type="text" name="{{ $field }}" value="{{ old($field, $item->{$field}) }}" @required($required) @if ($maxlength) maxlength="{{ $maxlength }}" @endif
                       @class(['input', 'border-red' => $errors->has($field)])>
            @endif
            @error($field)<p class="field-error">{{ $message }}</p>@enderror
        </div>
    @endforeach
    @if ($hint)
        <p class="-mt-2 text-xs text-muted md:col-span-2">{{ $hint }}</p>
    @endif
</div>
