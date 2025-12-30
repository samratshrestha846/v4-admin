<?php

namespace Database\Seeders\Fakers;

use Database\Factories\HortiCulture\PaddockFactory;
use Illuminate\Database\Seeder;
use Modules\Customer\Models\CustomerProperty;

class PaddockFaker extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customerProperties = CustomerProperty::all();

        foreach ($customerProperties as $customerProperty) {
            PaddockFactory::new()->count(1)->create([
                'customer_property_id' => $customerProperty->id,
                'customer_id' => $customerProperty->customer_id,
            ]);
        }
    }
}
