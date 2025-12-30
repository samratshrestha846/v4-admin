<?php

namespace Database\Factories\HortiCulture;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Horticulture\Models\Concerns\ColumnConstants\PaddockColumnConstant;
use Modules\Horticulture\Models\Paddock;

/**
 * @extends Factory<Paddock>
 */
class PaddockFactory extends Factory
{
    protected $model = Paddock::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            PaddockColumnConstant::NAME => $this->faker->name,
            PaddockColumnConstant::AREA_IN_HECTARE => $this->faker->numberBetween(100, 1000),
        ];
    }
}
