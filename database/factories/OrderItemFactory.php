<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderItem>
 */
class OrderItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id'=>Order::inRandomOrder()->value('id'),
            'product_id'=>Product::inRandomOrder()->value('id'),
            'quantity'=>fake()->numberBetween(1,100),
            'unit_price'=>0
        ];
    }
    public function quantity(int $quantity): static
    {
        return $this->state(fn () => ['quantity' => $quantity]);
    }

    public function forProduct(Product $product): static
    {
        return $this->state(fn () => [
            'product_id' => $product->id,
            'unit_price' => $product->price,
        ]);
    }
}

