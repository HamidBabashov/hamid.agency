@extends('layouts.app')

@section('title', __('seo.domains.title'))
@section('description', __('seo.domains.description'))

@section('content')
    <x-page-header :eyebrow="__('domains.eyebrow')" :title="__('domains.title')" :lead="__('domains.lead')">
        <div class="mt-10 max-w-3xl" id="search">
            <x-domain-search :initial="$initialQuery" dark />
        </div>
    </x-page-header>

    <section class="section">
        <div class="container max-w-4xl">
            <x-section-heading :title="__('domains.prices.title')" />
            <div class="mt-10">
                <x-domain-price-table :extensions="$extensions" />
            </div>
        </div>
    </section>

    <section class="section bg-bg">
        <div class="container">
            <x-section-heading :title="__('domains.info.title')" />
            <div class="mt-12 grid gap-6 md:grid-cols-3">
                @foreach (__('domains.info.items') as $item)
                    <div class="card p-6">
                        <span class="grid h-11 w-11 place-items-center rounded bg-red/10 text-red"><x-icon :name="$item['icon']" /></span>
                        <h3 class="mt-4 font-semibold text-fg">{{ $item['title'] }}</h3>
                        <p class="mt-2 text-sm text-muted">{{ $item['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <x-cta service="domain" />
@endsection
