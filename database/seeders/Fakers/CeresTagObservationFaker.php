<?php

namespace Database\Seeders\Fakers;

use App\Models\CeresTag\CeresTagObservation;
use Carbon\Carbon;
use Faker\Factory;
use Illuminate\Database\Seeder;

/**
 * @UsersFaker
 */
class CeresTagObservationFaker extends Seeder
{
    public function run(): void
    {
        $faker = Factory::create();

        $ceresTagObservations = [
            '0-9878876' => [
                [
                    'Location_Accuracy' => '1',
                    'Grazing_Minutes' => '435',
                    'Temperature' => '69.9',
                    'Null' => null,
                    'Latitude' => '13.0986886',
                    'Longitude' => '89.0897867',
                    'Resting/Ruminating_Minutes' => '897',
                    'Walking_Minutes' => '50',
                    'Other_Minutes' => '90',
                ],

                [
                    'Location_Accuracy' => '1',
                    'Grazing_Minutes' => '435',
                    'Temperature' => '69.9',
                    'Null' => null,
                    'Latitude' => '13.0986886',
                    'Longitude' => '89.0897867',
                    'Resting/Ruminating_Minutes' => '897',
                    'Walking_Minutes' => '50',
                    'Other_Minutes' => '90',
                ],
            ],
            '0-9878878' => [
                [
                    'Location_Accuracy' => '6',
                    'Grazing_Minutes' => '435',
                    'Temperature' => '95.9',
                    'Null' => null,
                    'Latitude' => '13.0986886',
                    'Longitude' => '89.0897867',
                    'Resting/Ruminating_Minutes' => '897',
                    'Walking_Minutes' => '50',
                    'Other_Minutes' => '90',
                ],
                [
                    'Location_Accuracy' => '6',
                    'Grazing_Minutes' => '435',
                    'Temperature' => '95.9',
                    'Null' => null,
                    'Latitude' => '13.0986886',
                    'Longitude' => '89.0897867',
                    'Resting/Ruminating_Minutes' => '897',
                    'Walking_Minutes' => '50',
                    'Other_Minutes' => '90',
                ],
            ],
        ];
        foreach ($ceresTagObservations as $key => $tasWiseObservations) {
            foreach ($tasWiseObservations as $ceresTagObservation) {
                CeresTagObservation::create([
                    'customer_property_id' => 1,
                    'esn' => $key,
                    'observation_date' => Carbon::parse($faker->dateTimeThisYear())->toIso8601String(),
                    'data' => $ceresTagObservation,
                ]);
            }
        }
    }
}
