<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vendas>
 */
class VendasFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome_produto' => fake()->words(2, true), 
            
            'valor_produto' => fake()->randomFloat(2, 10, 1000),
            
            'id_produto' => fake()->numberBetween(1, 50),
        ];
    }
}
