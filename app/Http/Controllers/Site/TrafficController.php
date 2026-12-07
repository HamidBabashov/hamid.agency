<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\TrafficOrderRequest;
use App\Mail\NewOrder;
use App\Mail\OrderReceived;
use App\Models\Order;
use App\Support\Notifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\App;
use Illuminate\View\View;

class TrafficController extends Controller
{
    public function index(): View
    {
        return view('pages.traffic', ['config' => config('traffic')]);
    }

    public function store(TrafficOrderRequest $request): RedirectResponse
    {
        $order = Order::create([
            'user_id' => $request->user()?->id,
            'service_type' => Order::TRAFFIC,
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'company' => $request->input('company'),
            'message' => $request->input('message'),
            'details' => $request->details(),
            'locale' => App::getLocale(),
            'ip_address' => $request->ip(),
        ]);

        Notifier::send(new NewOrder($order));
        Notifier::customer($order->email, new OrderReceived($order), $order->locale);

        $message = __('traffic.success', ['number' => $order->id]);

        if ($order->user_id) {
            return redirect(lroute('account.orders.show', ['order' => $order->id]))->with('success', $message);
        }

        return redirect(lroute('traffic'))->with('success', $message);
    }
}
