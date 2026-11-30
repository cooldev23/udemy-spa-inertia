<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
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
            'name' => ucwords(fake()->unique()->words(rand(1, 2), true)),
            'brand' => ucwords(fake()->colorName() . ' ' . fake()->words(2, true)),
            'price' => fake()->randomDigitNot(0) * 100,
            'weight' => fake()->randomDigitNot(0),
            'description' => fake()->text()
        ];
    }
}
