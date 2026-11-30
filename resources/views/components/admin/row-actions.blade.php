@props(['edit' => null, 'show' => null, 'destroy' => null])
<div class="flex items-center justify-end gap-1">
    @if ($show)
        <a href="{{ $show }}" class="rounded p-2 text-muted hover:bg-bg hover:text-blue" title="{{ __('admin.actions.view') }}"><x-icon name="arrow-right" class="h-4 w-4" /></a>
    @endif
    @if ($edit)
        <a href="{{ $edit }}" class="rounded p-2 text-muted hover:bg-bg hover:text-blue" title="{{ __('admin.actions.edit') }}"><x-icon name="pencil" class="h-4 w-4" /></a>
    @endif
    @if ($destroy)
        <form method="POST" action="{{ $destroy }}" onsubmit="return confirm(@js(__('admin.actions.confirm_delete')))">
            @csrf @method('DELETE')
            <button class="rounded p-2 text-muted hover:bg-red/10 hover:text-red" title="{{ __('admin.actions.delete') }}"><x-icon name="trash" class="h-4 w-4" /></button>
        </form>
    @endif
</div>
