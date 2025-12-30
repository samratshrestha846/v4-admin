<?php

namespace App\Repositories\Optiweigh;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Modules\Customer\Models\CustomerProperty;

class OptiweighRepository implements OptiweighInterface
{
    protected const DEFAULT_DAYS = 14;

    protected const DEFAULT_WEIGHT_RANGE = 50;

    public function __construct(
        protected CustomerProperty $customerProperty,
    ) {}

    public function getWeightChartKpis(Request $request, $customerPropertyId): Collection
    {
        [$dateTo, $dateFrom] = get_date_from_request($request, self::DEFAULT_DAYS);

        return $this->customerProperty
            ->findOrFail($customerPropertyId)
            ->optiweighKpis()
            ->whereBetween('date', [$dateFrom, $dateTo])
            ->orderBy('date')
            ->get();
    }

    public function getWeightDistributionKpis(Request $request, int $customerPropertyId): Collection
    {
        $data = $this->getWeightDistributionData($request, $customerPropertyId);
        if ($data->isEmpty()) {
            return collect([]);
        }
        $weightValues = $this->calculateWeightValues($data);

        return $this->generateResult($weightValues, $data);
    }

    public function getWeightDistributionData(Request $request, int $customerPropertyId): Collection
    {
        [$endDate, $startDate] = get_date_from_request($request, self::DEFAULT_DAYS);

        return $this->customerProperty
            ->findOrFail($customerPropertyId)
            ->customerOptiweighRecords()
            ->whereBetween('date', [$startDate, $endDate])
            ->whereIn('date', function ($query) use ($startDate, $endDate) {
                $query->select(DB::raw('MAX(date)'))
                    ->from('customer_optiweigh_records as t2')
                    ->whereColumn('customer_optiweigh_records.eid', 't2.eid')
                    ->whereBetween('t2.date', [$startDate, $endDate]);
            })->orderBy('average_weight')
            ->get();
    }

    public function calculateWeightValues(Collection $data): array
    {
        $minWeight = $data->min('average_weight');
        $maxWeight = $data->max('average_weight');

        $minWeight = floor($minWeight / self::DEFAULT_WEIGHT_RANGE) * self::DEFAULT_WEIGHT_RANGE;
        $maxWeight = ceil($maxWeight / self::DEFAULT_WEIGHT_RANGE) * self::DEFAULT_WEIGHT_RANGE;

        return range($minWeight, $maxWeight, self::DEFAULT_WEIGHT_RANGE);
    }

    public function generateResult(array $weightValues, Collection $data): Collection
    {
        $result = [];
        foreach ($weightValues as $weight) {
            $count = $data->where('average_weight', '>=', $weight)
                ->where('average_weight', '<', $weight + self::DEFAULT_WEIGHT_RANGE)
                ->count();
            $result[] = ['weight_range' => "$weight - ".($weight + self::DEFAULT_WEIGHT_RANGE), 'frequency' => $count];
        }

        return collect($result);
    }
}
