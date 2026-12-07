<x-mail::message>
# {{ __('account.mail.status.heading', ['number' => $order->id]) }}

{{ __('account.mail.status.text', ['status' => __('account.statuses.'.$order->status)]) }}

{{ __('account.status_hints.'.$order->status) }}

@if ($progress = $order->progress())
**{{ __('traffic.track.progress') }}:** {{ number_format($progress['done'], 0, '.', ' ') }} / {{ number_format($progress['total'], 0, '.', ' ') }} {{ __('traffic.visits_unit') }} ({{ $progress['percent'] }}%)
@endif

@if ($order->trackingUrl())
<x-mail::button :url="$order->trackingUrl()">
{{ __('traffic.track.mail_button') }}
</x-mail::button>
@elseif ($order->user_id)
<x-mail::button :url="lroute('account.orders.show', ['order' => $order->id], $order->locale)">
{{ __('account.mail.view_order') }}
</x-mail::button>
@endif

{{ __('account.mail.signature') }}
</x-mail::message>
