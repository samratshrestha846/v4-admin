<?php

namespace Database\Seeders\Fakers;

use App\Models\LabSample;
use Illuminate\Database\Seeder;

/**
 * @LabSampleFaker
 */
class LabSampleFaker extends Seeder
{
    public function run()
    {
        LabSample::factory()->count(25)->create();
    }
}
