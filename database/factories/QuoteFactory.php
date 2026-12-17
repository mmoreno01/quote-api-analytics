<?php

namespace Database\Factories;

use App\Models\Quote;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Quotes>
 */
class QuoteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 100, 5000);
        $tax = round($subtotal * 0.16, 2); 

        return [
            'folio' => fake()->unique()->numerify('#######'),
            'client_name' => fake()->name(),
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => round($subtotal + $tax),
            'status' => fake()->randomElement(['pending', 'paid', 'cancelled', 'approved']),            
        ];
    }
}
