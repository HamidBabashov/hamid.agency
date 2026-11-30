@props(['extensions'])
@if ($extensions->isEmpty())
    <p class="card p-8 text-center text-muted">{{ __('domains.prices.empty') }}</p>
@else
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[480px] text-left text-sm">
                <thead class="bg-bg text-xs uppercase tracking-wider text-muted">
                    <tr>
                        <th scope="col" class="px-5 py-3.5 font-semibold">{{ __('domains.prices.extension') }}</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">{{ __('domains.prices.register') }}</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">{{ __('domains.prices.renew') }}</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">{{ __('domains.prices.transfer') }}</th>
                        <th scope="col" class="px-5 py-3.5"><span class="sr-only">{{ __('domains.order') }}</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ($extensions as $ext)
                        <tr class="hover:bg-bg/60">
                            <th scope="row" class="px-5 py-4 text-base font-bold text-fg">{{ $ext->label() }}</th>
                            <td class="px-5 py-4 font-semibold text-fg">{{ money($ext->register_price) }}</td>
                            <td class="px-5 py-4 text-muted">{{ money($ext->renew_price) }}</td>
                            <td class="px-5 py-4 text-muted">{{ $ext->transfer_price !== null ? money($ext->transfer_price) : '—' }}</td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ lroute('domains') }}#search" class="font-semibold text-blue hover:underline">{{ __('domains.register') }}</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <p class="mt-3 text-sm text-muted">{{ __('domains.prices.lead', ['currency' => config('agency.currency')]) }}</p>
@endif
