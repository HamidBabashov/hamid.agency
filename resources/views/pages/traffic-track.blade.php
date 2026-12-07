@extends('layouts.app')

@section('title', __('traffic.track.title', ['number' => $order->id]))
@section('robots', 'noindex, nofollow')

@push('head')
    {{-- Link gizli açar daşıyır: kənar saytlara ötürülməsin --}}
    <meta name="referrer" content="no-referrer">
@endpush

@section('content')
    <x-page-header compact :eyebrow="__('site.service_types.traffic')" :title="__('traffic.track.title', ['number' => $order->id])"
                   :lead="$order->created_at->translatedFormat('d F Y, H:i')" />

    <section class="section">
        <div class="container max-w-4xl space-y-6">
            @if (session('success'))
                <x-alert class="text-base">{{ session('success') }}</x-alert>
            @endif

            <div class="card p-6 sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-lg font-semibold text-fg">{{ __('traffic.track.progress') }}</h2>
                    <x-order-status :status="$order->status" />
                </div>
                <x-traffic-progress :order="$order" class="mt-6" />
                <p class="mt-6 rounded bg-bg p-4 text-sm text-muted">{{ __('account.status_hints.'.$order->status) }}</p>
            </div>

            <div class="card p-6 sm:p-8" x-data="{ copied: false }">
                <h2 class="text-lg font-semibold text-fg">{{ __('traffic.track.link_title') }}</h2>
                <p class="mt-1 text-sm text-muted">{{ __('traffic.track.link_text') }}</p>
                <div class="mt-4 flex flex-col gap-2 sm:flex-row">
                    <input type="text" readonly value="{{ $order->trackingUrl() }}" class="input font-mono text-xs" aria-label="{{ __('traffic.track.link_title') }}" @focus="$el.select()">
                    <button type="button" class="btn-outline shrink-0"
                            @click="navigator.clipboard.writeText(@js($order->trackingUrl())).then(() => { copied = true; setTimeout(() => copied = false, 2000) })">
                        <span x-text="copied ? @js(__('traffic.track.copied')) : @js(__('traffic.track.copy'))">{{ __('traffic.track.copy') }}</span>
                    </button>
                </div>
            </div>

            <div class="card p-6 sm:p-8">
                <h2 class="text-lg font-semibold text-fg">{{ __('account.orders.details') }}</h2>
                <dl class="mt-6 grid gap-x-8 gap-y-5 sm:grid-cols-2">
                    @foreach ($order->detailRows() as $row)
                        <div><dt class="text-xs font-medium uppercase tracking-wider text-muted">{{ $row['label'] }}</dt><dd class="mt-1 break-words font-semibold text-fg">{{ $row['value'] }}</dd></div>
                    @endforeach
                </dl>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-muted">{{ __('account.orders.help') }}</p>
                <a href="{{ lroute('contact') }}" class="btn-outline">{{ __('site.actions.contact_us') }}</a>
            </div>
        </div>
    </section>
@endsection
