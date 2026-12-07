<?php

namespace Tests\Feature;

use App\Mail\NewOrder;
use App\Models\Order;
use App\Models\User;
use App\Services\TrafficPricing;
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
        $this->post('/az/sayt-trafiki', $this->payload(['price' => '0.01']))
            ->assertRedirect(lroute('traffic', [], 'az'))
            ->assertSessionHas('success');

        $order = Order::sole();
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
}
