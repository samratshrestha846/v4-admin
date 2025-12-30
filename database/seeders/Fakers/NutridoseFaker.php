<?php

namespace Database\Seeders\Fakers;

use App\Models\Nutridose;
use Illuminate\Database\Seeder;
use Random\RandomException;

class NutridoseFaker extends Seeder
{
    /**
     * @throws RandomException
     */
    public function run()
    {
        Nutridose::factory()->count(random_int(50, 60))->create();
    }
}
