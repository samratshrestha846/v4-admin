<?php

namespace Database\Factories;

use App\Models\Site;
use App\Models\SkywaveMessage;
use Illuminate\Database\Eloquent\Factories\Factory;

class NutridoseFactory extends Factory
{
    public function definition()
    {
        $tankLevel = rand(500, 990);
        $tankLevelPercent = round(($tankLevel / 1000) * 100);

        return [
            'site_id' => Site::first()->id,
            'skywave_message_id' => SkywaveMessage::first()->id,
            'alarm' => rand(0, 1),
            'status' => rand(0, 1),
            'battery_voltage' => $this->faker->randomFloat(3, 11, 14),
            'last_24h_water' => $this->faker->randomNumber(4),
            'current_24h_water' => $this->faker->randomNumber(4),
            'nutrient_tank_level' => $tankLevel,
            'tank_level_percent' => $tankLevelPercent,
            'nutrient_tank_capacity' => 1000,
            'dosing_mode' => 1,
            'dose' => 1,
            'trigger' => 2,
            'last_alarm' => rand(0, 1),
            'msg_original_date' => $this->faker->dateTimeBetween('-4 months'),
        ];
    }
}
