<?php

namespace Database\Factories\HortiCulture;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Horticulture\Models\Concerns\ColumnConstants\DailyMessageColumnConstant;
use Modules\Horticulture\Models\DailyMessage;

class DailyMessageFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = DailyMessage::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            DailyMessageColumnConstant::LATITUDE => $this->faker->latitude(),
            DailyMessageColumnConstant::LONGITUDE => $this->faker->longitude(),
            DailyMessageColumnConstant::LOWEST_BATTERY_VOLTAGE => $this->faker->randomFloat(2, 10, 16),
            DailyMessageColumnConstant::HIGHEST_BATTERY_VOLTAGE => $this->faker->randomFloat(2, 10, 16),
            DailyMessageColumnConstant::HIGHEST_SOLAR_VOLTAGE => $this->faker->randomFloat(2, 10, 16),
            DailyMessageColumnConstant::UPTIME_TODAY => $this->faker->randomFloat(2, 10, 90),
            DailyMessageColumnConstant::TELEMETRY_MAJOR_VERSION => '1',
            DailyMessageColumnConstant::TELEMETRY_MINOR_VERSION => '1',
            DailyMessageColumnConstant::BOARD_FIRMWARE_MAJOR_VERSION => '1',
            DailyMessageColumnConstant::BOARD_FIRMWARE_MINOR_VERSION => '1',
        ];
    }
}
