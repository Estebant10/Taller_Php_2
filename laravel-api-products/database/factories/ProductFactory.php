<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
                    'product_name' => $this->faker->unique()->words(3, true),
        'product_description' => $this->faker->optional()->paragraph(),
        'product_price' => $this->faker->randomFloat(2, 10, 1000),
        'product_stock' => $this->faker->numberBetween(0, 100),
        'product_status' => $this->faker->boolean(),
        ];
    }
}
