<?php

namespace Database\Seeders\Fakers;

use Illuminate\Database\Seeder;
use Modules\Customer\Models\Customer;
use Random\RandomException;

/**
 * @CustomerFaker
 */
class CustomerFaker extends Seeder
{
    /**
     * @throws RandomException
     */
    public function run()
    {
        Customer::factory()->count(random_int(50, 60))->create();
    }
}
