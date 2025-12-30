<?php

namespace Database\Seeders\Fakers;

use App\Models\TransportEmission;
use Illuminate\Database\Seeder;

class TransportEmissionFaker extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TransportEmission::factory(15)->create();
    }
}
