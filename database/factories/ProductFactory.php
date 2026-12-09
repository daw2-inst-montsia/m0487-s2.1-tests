<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Product> */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'sku' => strtoupper(fake()->unique()->bothify('SKU-####-??')),
            'description' => fake()->optional()->paragraph(),
            'price' => fake()->randomFloat(2, 0.01, 9999.99),
            'stock' => fake()->numberBetween(0, 100),
        ];
    }

    // TODO alumnat: afegeix els estats outOfStock i lowStock.
}
