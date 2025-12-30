<?php

namespace Database\Factories\HortiCulture;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Horticulture\Models\Block;
use Modules\Horticulture\Models\Concerns\ColumnConstants\BlockColumnConstant;

class BlockFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Block::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            BlockColumnConstant::NAME => $this->faker->name(),
            BlockColumnConstant::AREA_IN_HECTARES => $this->faker->numberBetween(100, 1000),
        ];
    }
}
