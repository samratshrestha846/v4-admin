<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\DB;
use Modules\Site\Http\Controllers\TransportEmissionTracker;

/**
 * @extends Factory<TransportEmissionTracker>
 */
class TransportEmissionTrackerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $supplement = DB::table('supplements')->inRandomOrder()->first();
        $randomNumber = $this->faker->numberBetween(1, 10);
        $date = $this->faker->dateTimeThisYear()->format('d-m-Y');

        return [
            'supplement_id' => $supplement->id,
            'date_refilled' => $this->faker->dateTimeThisYear()->format('Y-m-d'),
            'batch_number' => $supplement->name."($randomNumber)".$date,
            'amount_refilled' => $this->faker->randomNumber(3, false, true),
            'associated_transport' => json_encode([]),
        ];
    }
}
