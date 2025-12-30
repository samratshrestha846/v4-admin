<?php

namespace Database\Factories;

use App\Models\TransportEmission;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TransportEmission>
 */
class TransportEmissionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'origin' => $this->faker->city,
            'destination' => $this->faker->city,
            'distance' => $this->faker->randomFloat(2, 50, 500),
            'vehicle' => $this->faker->randomElement(['Car', 'Bus', 'Truck']),
            'emission_per_kg' => $this->faker->randomFloat(4, 0.01, 2.0),
        ];
    }
}
