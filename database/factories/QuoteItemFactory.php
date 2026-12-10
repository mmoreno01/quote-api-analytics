<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Quote;
use App\Models\QuoteItem;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Quotes_items>
 */
class QuoteItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
          $quantity  = fake()->numberBetween(1, 20); // Ej. 2.50 o 5.00 unidades
          $unitPrice = fake()->randomFloat(2, 10, 500); // Ej. 150.00

        return [
           'quote_id'   => Quote::factory(),
            'product_id' => Product::factory(),
            'quantity'   => $quantity,
            'unit_price' => $unitPrice,
            'total'      => round($quantity * $unitPrice, 2), // Cálculo exacto



        ];
    }
}
