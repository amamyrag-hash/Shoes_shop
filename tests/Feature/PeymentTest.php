<?php

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

beforeEach(function () {
    config([
        'services.zarinpal.merchant_id' => 'test-merchant',
        'services.zarinpal.url' => 'https://sandbox.zarinpal.com/pg',
        'services.zarinpal.frontend' => 'http://localhost:5173',
    ]);

    $this->customer = Customer::factory()->create();
    $this->order = Order::factory()->create([
        'customer_id' => $this->customer->id,
        'total_amount' => 100000,
    ]);
});

it('returns 401 for guest', function () {
    $this->postJson("/api/orders/{$this->order->id}/pay")
        ->assertUnauthorized();
});

it('returns 403 for another customer', function () {
    Sanctum::actingAs(Customer::factory()->create());

    $this->postJson("/api/orders/{$this->order->id}/pay")
        ->assertForbidden();
});

it('returns the gateway url for the owner', function () {
    Http::fake([
        '*/request.json' => Http::response([
            'data' => ['code' => 100, 'authority' => 'A123'],
        ]),
    ]);
    Sanctum::actingAs($this->customer);

    $this->postJson("/api/orders/{$this->order->id}/pay")
        ->assertOk()
        ->assertJson(['url' => 'https://sandbox.zarinpal.com/pg/StartPay/A123']);

    expect($this->order->fresh()->authority)->toBe('A123');
});

it('marks the order as paid after verify', function () {
    $this->order->forceFill(['authority' => 'A123'])->save();
    Http::fake([
        '*/verify.json' => Http::response([
            'data' => ['code' => 100, 'ref_id' => 555],
        ]),
    ]);

    $this->get('/api/payment/callback?Authority=A123&Status=OK')
        ->assertRedirect('http://localhost:5173/payment/success?ref_id=555');

    expect($this->order->fresh()->paid_at)->not->toBeNull();
});

it('does not mark a cancelled payment as paid', function () {
    $this->order->forceFill(['authority' => 'A123'])->save();
    Http::fake();

    $this->get('/api/payment/callback?Authority=A123&Status=NOK')
        ->assertRedirect('http://localhost:5173/payment/failed');

    expect($this->order->fresh()->paid_at)->toBeNull();
    Http::assertNothingSent();
});
