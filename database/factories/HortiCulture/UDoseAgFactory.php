<?php

namespace Database\Factories\HortiCulture;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant;
use Modules\Horticulture\Models\UDoseAg;

class UDoseAgFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = UDoseAg::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            UDoseAgColumnConstant::NAME => $this->faker->name(),
            UDoseAgColumnConstant::TRAILER_NO => 'TRAILER-'.$this->faker->numberBetween(10000, 1000000),
            UDoseAgColumnConstant::IS_ALARMED => $this->faker->boolean(),
            UDoseAgColumnConstant::IS_RUNNING => $this->faker->boolean(),
            UDoseAgColumnConstant::STATUS => $this->faker->numberBetween(1, 3),
            UDoseAgColumnConstant::INSTALLED_AT => $this->faker->dateTime(),

        ];
    }
}
