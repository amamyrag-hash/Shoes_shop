<?php

use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

test('example', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});
uses(RefreshDatabase::class);

it('return 200 for index order', function(){
    $customer = Customer::factory()->create();

    Sanctum::actingAs($customer);

    $response = $this->getJson('api/orders');

    $response->assertStatus(200);
});
