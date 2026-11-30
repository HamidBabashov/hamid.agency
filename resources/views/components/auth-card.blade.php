{{-- Giriş/qeydiyyat səhifələri üçün iki sütunlu kart --}}
@props(['title', 'lead' => null])
<section class="relative overflow-hidden bg-bg pb-20 pt-28 sm:pt-36">
    <div class="container relative">
        <div class="mx-auto grid max-w-5xl overflow-hidden rounded border border-line/80 bg-surface shadow-hover lg:grid-cols-5" data-reveal>
            <div class="relative hidden overflow-hidden bg-black p-10 text-white lg:col-span-2 lg:flex lg:flex-col">
                <x-aurora />
                <a href="{{ lroute('home') }}" class="relative flex items-center gap-2.5 text-lg font-extrabold tracking-tight">
                    <span class="grid h-9 w-9 place-items-center rounded bg-blue text-sm text-white">H</span>
                    <span>Hamid<span class="text-red">Agency</span></span>
                </a>
                <ul class="relative mt-auto space-y-4">
                    @foreach (__('account.register.benefits') as $benefit)
                        <li class="flex items-start gap-3 text-sm text-white/80">
                            <span class="mt-0.5 grid h-6 w-6 shrink-0 place-items-center rounded-full bg-red/20 text-red"><x-icon name="check" class="h-3.5 w-3.5" /></span>{{ $benefit }}
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="p-7 sm:p-10 lg:col-span-3 lg:p-12">
                <h1 class="text-2xl font-bold text-fg sm:text-3xl">{{ $title }}</h1>
                @if ($lead)
                    <p class="mt-2 text-muted">{{ $lead }}</p>
                @endif
                <div class="mt-8">
                    @if (session('success'))
                        <x-alert class="mb-6">{{ session('success') }}</x-alert>
                    @endif
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</section>
