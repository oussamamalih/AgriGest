<?php

namespace Database\Factories;

use App\Models\Parcelle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Parcelle>
 */
class ParcelleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => fake()->unique()->city().' Sud',
            'culture' => fake()->randomElement(['Maïs', 'Blé', 'Tournesol', 'Vigne', 'Pomme de terre', 'Luzerne']),
            'superficie' => fake()->randomFloat(2, 1, 25),
            'date_plantation' => fake()->dateTimeBetween('-2 years', 'now'),
            'statut' => fake()->randomElement(Parcelle::STATUTS),
        ];
    }
}
