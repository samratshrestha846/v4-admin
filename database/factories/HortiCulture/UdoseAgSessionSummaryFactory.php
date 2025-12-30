<?php

namespace Database\Factories\HortiCulture;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UdoseAgSessionSummaryColumnConstant;
use Modules\Horticulture\Models\UdoseAgSessionSummary;
use Random\RandomException;

class UdoseAgSessionSummaryFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = UdoseAgSessionSummary::class;

    /**
     * Define the model's default state.
     *
     * @throws RandomException
     */
    public function definition(): array
    {
        return [
            UdoseAgSessionSummaryColumnConstant::WATER_FLOW => $this->faker->randomNumber(random_int(3, 4)),
            UdoseAgSessionSummaryColumnConstant::FERTILISER_FLOW => $this->faker->randomNumber(random_int(3, 4)),
            UdoseAgSessionSummaryColumnConstant::STATUS => 'Completed',
        ];
    }
}
