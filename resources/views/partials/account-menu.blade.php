@auth
    <div x-data="{ open: false }" class="relative" @click.outside="open = false" @keydown.escape="open = false">
        <button type="button" @click="open = !open" :aria-expanded="open" aria-haspopup="true" aria-label="{{ __('account.nav.menu') }}"
                class="flex items-center gap-2 rounded-full p-1 pr-1 text-sm font-medium text-fg transition hover:bg-black-2/5 sm:pr-3">
            <span class="grid h-8 w-8 place-items-center rounded-full bg-red text-sm font-bold text-white">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
            <span class="hidden max-w-[8rem] truncate sm:block">{{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</span>
        </button>
        <div x-cloak x-show="open" x-transition.opacity class="absolute right-0 mt-3 w-60 rounded border border-line/80 bg-surface p-1.5 shadow-hover" role="menu">
            <div class="px-3 py-2.5">
                <p class="truncate text-sm font-semibold text-fg">{{ auth()->user()->name }}</p>
                <p class="truncate text-xs text-muted">{{ auth()->user()->email }}</p>
            </div>
            <div class="my-1 border-t border-line"></div>
            <a href="{{ lroute('account') }}" role="menuitem" class="flex items-center gap-2.5 rounded px-3 py-2 text-sm text-fg hover:bg-bg"><x-icon name="cart" class="h-4 w-4" />{{ __('account.nav.orders') }}</a>
            <a href="{{ lroute('account.profile') }}" role="menuitem" class="flex items-center gap-2.5 rounded px-3 py-2 text-sm text-fg hover:bg-bg"><x-icon name="user" class="h-4 w-4" />{{ __('account.nav.profile') }}</a>
            @if (auth()->user()->is_admin)
                <a href="{{ route('admin.dashboard') }}" role="menuitem" class="flex items-center gap-2.5 rounded px-3 py-2 text-sm text-fg hover:bg-bg"><x-icon name="shield" class="h-4 w-4" />{{ __('account.nav.admin') }}</a>
            @endif
            <div class="my-1 border-t border-line"></div>
            <form method="POST" action="{{ lroute('logout') }}">
                @csrf
                <button type="submit" role="menuitem" class="flex w-full items-center gap-2.5 rounded px-3 py-2 text-sm text-red hover:bg-red/10"><x-icon name="logout" class="h-4 w-4" />{{ __('account.nav.logout') }}</button>
            </form>
        </div>
    </div>
@else
    <a href="{{ lroute('login') }}" class="hidden items-center gap-1.5 rounded-full px-3.5 py-2 text-sm font-medium text-fg transition hover:bg-black-2/5 sm:inline-flex">
        <x-icon name="user" class="h-4 w-4" />{{ __('account.nav.login') }}
    </a>
@endauth
