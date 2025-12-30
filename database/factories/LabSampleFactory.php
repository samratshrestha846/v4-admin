<?php

namespace Database\Factories;

use App\Models\LabSample;
use App\Models\LabSampleType;
use App\Models\Site;
use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Auth\Models\User;

/**
 * @extends Factory<LabSample>
 */
class LabSampleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'latitude' => $this->faker->latitude,
            'longitude' => $this->faker->longitude,
            'animal_specs' => $this->faker->text,
            'collected_datetime' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'site_id' => Site::pluck('id')->random(),
            'lab_sample_type_id' => LabSampleType::pluck('id')->random(),
            'sample_taken_by' => User::pluck('id')->random(),
            'paddock' => $this->faker->sentence(rand(2, 5)),
        ];
    }
}
