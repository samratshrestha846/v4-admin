<?php

namespace Database\Seeders\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Http\Request;
use Modules\Customer\Models\Customer;

class CustomerProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(Request $request): void
    {
        $allCustomer = Customer::with('customerProperties', 'customerProperties.sites')->orderBy('business_name')->get();
        foreach ($allCustomer as $customer) {
            $customerSites = [];
            foreach ($customer->customerProperties as $property) {
                $sites = $property->sites;
                foreach ($sites as $site) {
                    $site = $site->installation_type;
                    if (! in_array($site, $customerSites, true)) {
                        $customerSites[] = $site;
                    }
                }
            }
            $customer->update([
                'subscribed_products' => $customerSites,
            ]);
        }
    }
}
