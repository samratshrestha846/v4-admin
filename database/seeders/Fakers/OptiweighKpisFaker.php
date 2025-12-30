<?php

namespace Database\Seeders\Fakers;

use App\Models\OptiweighKpi;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Modules\Customer\Models\CustomerProperty;
use Random\RandomException;

class OptiweighKpisFaker extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customerPropertyIds = CustomerProperty::pluck('id');

        foreach ($customerPropertyIds as $customerPropertyId) {
            $this->generateOptiweighKpis($customerPropertyId);
        }
    }

    /**
     * @throws RandomException
     */
    private function generateOptiweighKpis(int $customerPropertyId): void
    {
        $startDate = Carbon::now()->subDays(30);
        $endDate = Carbon::now();

        $optiweighKpis = [];

        for ($date = $startDate; $date->lte($endDate); $date->addDay()) {
            $optiweighKpis[] = [
                'customer_property_id' => $customerPropertyId,
                'avg_weight_on_day' => random_int(100, 500),
                'animal_count' => random_int(10, 100),
                'date' => $date->toDateString(),
            ];
        }
        OptiweighKpi::insert($optiweighKpis);
    }
}
