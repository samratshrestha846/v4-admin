<?php

namespace Database\Seeders\Fakers;

use App\Models\CarbonCredit;
use Illuminate\Database\Seeder;

/**
 * @CarbonCreditFaker
 */
class CarbonCreditFaker extends Seeder
{
    public function run()
    {
        CarbonCredit::factory()->count(12)->create();
    }
}
