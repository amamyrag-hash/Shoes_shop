<?php

use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;

test('example', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

uses(RefreshDatabase::class);

it('returns 402 for login' , function(){
    $customer = Customer::factory()->create([
        'password'=>'123456',
    ]);

    $response = $this->postJson('api/login',[
        'email'=>$customer->email,
        'password'=>'1234566'
    ]);

    return $response->assertStatus(401);
});