<?php

namespace Tests\Feature;

use App\Mail\NewOrder;
use App\Models\Order;
use App\Models\User;
use App\Services\TrafficPricing;
use App\Support\TrafficSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class TrafficOrderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedContent();
        Mail::fake();
        config(['agency.notify_email' => 'owner@example.com']);
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'website_url' => 'example.az',
            'traffic_source' => 'meta',
            'device' => 'mobile',
            'countries' => ['AZ', 'TR'],
            'visits' => 10000,
            'duration_days' => 30,
            'keywords' => 'geyim, 18-35',
            'name' => 'Müştəri',
            'email' => 'client@example.com',
            'phone' => '+994501234567',
            'accept_terms' => '1',
        ], $overrides) + $this->spamFields();
    }

    public function test_page_is_available_in_both_languages(): void
    {
        $this->get('/az/sayt-trafiki')->assertOk()->assertSee(__('traffic.title', [], 'az'))->assertSee('trafficOrder', false);
        $this->get('/en/website-traffic')->assertOk()->assertSee(__('traffic.title', [], 'en'));
    }

    public function test_pricing_uses_most_expensive_country_device_and_volume_discount(): void
    {
        $pricing = app(TrafficPricing::class);

        // meta 7.00 × mobil 1.00 × Türkiyə (tier2) 1.30 = 9.10 / 1 000
        $this->assertSame(['rate' => 9.1, 'subtotal' => 91.0, 'discount' => 0, 'total' => 91.0], $pricing->quote('meta', 'mobile', ['AZ', 'TR'], 10000));

        // google 9.00 × desktop 1.20 × ABŞ 2.00 = 21.60; 50 000 ziyarət → 10% endirim
        $this->assertSame(['rate' => 21.6, 'subtotal' => 1080.0, 'discount' => 10, 'total' => 972.0], $pricing->quote('google_ads', 'desktop', ['US'], 50000));
    }

    public function test_order_is_saved_with_server_side_price(): void
    {
        $response = $this->post('/az/sayt-trafiki', $this->payload(['price' => '0.01']));

        $order = Order::sole();
        // Qonaq müştəri sifariş linkinə yönləndirilir
        $this->assertSame(40, strlen($order->tracking_token));
        $response->assertRedirect($order->trackingUrl())->assertSessionHas('success');

        $this->assertSame(Order::TRAFFIC, $order->service_type);
        $this->assertSame('https://example.az', $order->details['website_url']);
        $this->assertSame(['AZ', 'TR'], $order->details['countries']);
        $this->assertSame(money(91), $order->details['price']);

        $rows = collect($order->detailRows())->pluck('value', 'label');
        $this->assertSame('Azərbaycan, Türkiyə', $rows[__('quote.fields.countries')]);
        $this->assertSame(__('quote.options.device.mobile'), $rows[__('quote.fields.device')]);

        Mail::assertSent(NewOrder::class, fn ($mail) => $mail->hasTo('owner@example.com'));
    }

    public function test_worldwide_replaces_other_countries(): void
    {
        $this->post('/en/website-traffic', $this->payload(['countries' => ['AZ', 'WW']]))->assertSessionHas('success');

        $this->assertSame(['WW'], Order::sole()->details['countries']);
        $this->assertSame('en', Order::sole()->locale);
    }

    public function test_invalid_options_are_rejected(): void
    {
        $this->post('/az/sayt-trafiki', $this->payload([
            'website_url' => 'not a url',
            'traffic_source' => 'bots',
            'device' => 'tv',
            'countries' => ['XX'],
            'visits' => 1500,
            'duration_days' => 3,
            'accept_terms' => null,
        ]))->assertSessionHasErrors(['website_url', 'traffic_source', 'device', 'countries.0', 'visits', 'duration_days', 'accept_terms']);

        $this->post('/az/sayt-trafiki', $this->payload(['countries' => []]))->assertSessionHasErrors('countries');

        $this->assertSame(0, Order::count());
    }

    public function test_logged_in_customer_is_redirected_to_order(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/az/sayt-trafiki', $this->payload())
            ->assertRedirect(lroute('account.orders.show', ['order' => Order::sole()->id], 'az'));

        $this->assertSame($user->id, Order::sole()->user_id);
    }

    public function test_tracking_page_shows_progress_and_unknown_token_is_404(): void
    {
        $this->post('/az/sayt-trafiki', $this->payload(['visits' => 1000]));
        $order = Order::sole();
        $order->update(['delivered' => 900]);

        $this->get($order->trackingUrl())
            ->assertOk()
            ->assertSee('900')
            ->assertSee('/ 1 000', false)
            ->assertSee('90%')
            ->assertSee('noindex', false)
            ->assertDontSee('client@example.com');

        $this->get('/en/website-traffic/order/'.$order->tracking_token)->assertOk()->assertSee(__('traffic.track.progress', [], 'en'));
        $this->get('/az/sayt-trafiki/sifaris/'.str_repeat('a', 40))->assertNotFound();
    }

    public function test_admin_updates_progress_and_order_completes(): void
    {
        $this->post('/az/sayt-trafiki', $this->payload(['visits' => 1000]));
        $order = Order::sole();
        Mail::fake();

        $admin = $this->admin();
        $this->actingAs($admin)->get(route('admin.orders.show', $order))->assertOk()->assertSee($order->trackingUrl(), false);

        $this->actingAs($admin)->put(route('admin.orders.progress', $order), ['delivered' => 400])->assertSessionHas('success');
        $this->assertSame(400, $order->fresh()->delivered);
        $this->assertSame('new', $order->fresh()->status);

        $this->actingAs($admin)->put(route('admin.orders.progress', $order), ['delivered' => 1000, 'notify_customer' => '1']);
        $this->assertSame('completed', $order->fresh()->status);
        Mail::assertSent(\App\Mail\OrderStatusChanged::class, fn ($mail) => $mail->hasTo('client@example.com'));

        $this->actingAs($admin)->put(route('admin.orders.progress', $order), ['delivered' => -5])->assertSessionHasErrors('delivered');
    }

    public function test_progress_is_only_for_traffic_orders_and_admins(): void
    {
        $other = Order::create(['service_type' => 'hosting', 'name' => 'A', 'email' => 'a@example.com']);
        $this->assertNull($other->tracking_token);
        $this->actingAs($this->admin())->put(route('admin.orders.progress', $other), ['delivered' => 5])->assertNotFound();

        $this->post('/az/sayt-trafiki', $this->payload());
        $traffic = Order::where('service_type', Order::TRAFFIC)->sole();
        $this->actingAs(User::factory()->create())->put(route('admin.orders.progress', $traffic), ['delivered' => 5])->assertForbidden();
    }

    public function test_admin_changes_prices_and_site_uses_them(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->get(route('admin.traffic-settings.edit'))->assertOk()->assertSee(__('admin.traffic.sources_title'));

        $settings = TrafficSettings::raw();
        $settings['countries']['TR'] = TrafficSettings::OFF;

        $this->actingAs($admin)->put(route('admin.traffic-settings.update'), [
            'sources' => ['meta' => 10] + $settings['sources'],
            'devices' => $settings['devices'],
            'tiers' => $settings['tiers'],
            'countries' => $settings['countries'],
            'discounts' => [['visits' => 2000, 'percent' => 20], ['visits' => null, 'percent' => null]],
            'visits' => ['min' => 1000, 'max' => 50000, 'step' => 1000, 'default' => 5000],
            'packages' => '2000, 5 000, 10000',
            'durations' => '10, 20',
            'default_duration' => 10,
            'max_countries' => 3,
        ])->assertSessionHasNoErrors()->assertSessionHas('success');

        // meta 10 × mobil 1 × AZ 1 = 10 / 1 000; 10 000 ziyarət → 100, 20% endirim → 80
        $this->assertSame(80.0, app(TrafficPricing::class)->quote('meta', 'mobile', ['AZ'], 10000)['total']);

        $this->get('/az/sayt-trafiki')->assertOk()->assertDontSee('Türkiyə')->assertSee('2 000');

        // Söndürülmüş ölkə və köhnə müddət artıq qəbul edilmir
        $this->post('/az/sayt-trafiki', $this->payload(['countries' => ['TR'], 'duration_days' => 30]))
            ->assertSessionHasErrors(['countries.0', 'duration_days']);

        $this->post('/az/sayt-trafiki', $this->payload(['countries' => ['AZ'], 'duration_days' => 10]))->assertSessionHas('success');
        $this->assertSame(money(80), Order::sole()->details['price']);

        $this->actingAs($admin)->delete(route('admin.traffic-settings.reset'))->assertSessionHas('success');
        $this->assertSame(config('traffic.sources'), TrafficSettings::all()['sources']);
    }

    public function test_invalid_price_settings_are_rejected(): void
    {
        $settings = TrafficSettings::raw();

        $this->actingAs($this->admin())->put(route('admin.traffic-settings.update'), [
            'sources' => ['meta' => 0] + $settings['sources'],
            'devices' => $settings['devices'],
            'tiers' => $settings['tiers'],
            'countries' => array_map(fn () => TrafficSettings::OFF, $settings['countries']),
            'visits' => ['min' => 1000, 'max' => 500, 'step' => 1000, 'default' => 1500],
            'packages' => '1500',
            'durations' => '7',
            'default_duration' => 30,
            'max_countries' => 3,
        ])->assertSessionHasErrors(['sources.meta', 'countries', 'visits.max', 'default_duration', 'visits.step']);

        $this->assertNull(\App\Models\Setting::find(TrafficSettings::KEY));
    }

    public function test_guest_cannot_open_price_settings(): void
    {
        $this->get(route('admin.traffic-settings.edit'))->assertRedirect();
        $this->put(route('admin.traffic-settings.update'), [])->assertRedirect(route('admin.login'));
    }
}
