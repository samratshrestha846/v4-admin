<?php

namespace Database\Seeders\Fakers;

use App\Models\Region;
use Illuminate\Database\Seeder;
use Modules\Customer\Models\Customer;
use Modules\Customer\Models\CustomerProperty;
use Random\RandomException;

/**
 * @CustomerFaker
 */
class CustomerPropertyFaker extends Seeder
{
    /**
     * @throws RandomException
     */
    public function run()
    {
        $regions = Region::query()->select('id')->get();
        $customers = Customer::query()->select('id')->get();

        foreach ($customers as $customer) {
            CustomerProperty::factory(random_int(1, 5))->create([
                'customer_id' => $customer->id,
                'region_id' => $regions->random(),
            ]);
        }
    }
}
