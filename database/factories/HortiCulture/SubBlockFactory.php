<?php

namespace Database\Factories\HortiCulture;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Horticulture\Models\Concerns\ColumnConstants\SubBlockColumnConstant;
use Modules\Horticulture\Models\SubBlock;

class SubBlockFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = SubBlock::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            SubBlockColumnConstant::NAME => $this->faker->name(),
            SubBlockColumnConstant::AREA_IN_HECTARES => $this->faker->numberBetween(100, 1000),
        ];
    }
}
