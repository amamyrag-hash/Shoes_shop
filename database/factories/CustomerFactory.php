<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'=>fake()->words(3,true),
            'email'=>fake()->unique()->safeEmail(),
            'password'=>fake()->password(),
            'address'=>fake()->address(),
            'phone' => fake()->unique()->phoneNumber()
        ];
    }
     public function whitoutContact()
    {
        return $this->state(fn () => [
            'phone' => null,
            'address' => null,
        ]);
    }
}