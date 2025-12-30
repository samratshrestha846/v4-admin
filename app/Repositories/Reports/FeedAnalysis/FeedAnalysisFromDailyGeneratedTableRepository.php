<?php

namespace App\Repositories\Reports\FeedAnalysis;

use App\Constants\FeedAnalysisConstants;
use App\Exceptions\BaseException;
use App\Models\Supplement;
use Carbon\Carbon;
use DivisionByZeroError;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Modules\Site\Models\Site;
use Modules\Site\Models\SiteSetting;
use Modules\Site\Models\UdoseFeedAnalysis;

/**
 * @FeedAnalysisFromDailyGeneratedTableRepository
 */
class FeedAnalysisFromDailyGeneratedTableRepository
{
    public function __construct(protected UdoseFeedAnalysis $feedAnalysis) {}

    private function getFeedAnalysis(Request $request, $siteId): \Illuminate\Database\Eloquent\Collection
    {
        [$startDate, $endDate] = $this->getStartAndEndDate($request->get(FeedAnalysisConstants::FILTER_DURATION) ?? FeedAnalysisConstants::DURATION_TYPE_LAST_7_DAYS);

        return UdoseFeedAnalysis::query()
            ->leftJoin('udose_record_settings as ts', 'ts.id', '=', 'udose_feed_analysis.udose_record_setting_id')
            ->leftJoin('udose_record_twenty_four_hours as t4', 't4.id', '=', 'udose_feed_analysis.udose_record_twenty_four_hour_id')
            ->leftJoin('supplements', 'supplements.id', '=', 'ts.supplement_id')
            ->select('udose_feed_analysis.id', 'date', 'udose_feed_analysis.nutrient_in_gram', 'breakdowns', 't4.water_flow',
                't4.nutrient_flow', 'ts.livestock_count', 'nutrient_concentration', 'supplements.name as supplement_name', 'supplements.id as supplement_id',
                'ts.target_dose', 'ts.trigger_point', 'supplements.id as supplement_id')
            ->where('udose_feed_analysis.site_id', $siteId)->where('date', '>=',
                $startDate)->where('date', '<=', $endDate)
            ->get();
    }

    private function getBreakdownTypeCalculationNumber(Request $request, $siteId, $latestLivestockCount): int|float
    {
        $breakdownTypeCalculationNumber = 0;
        if ($request->has(FeedAnalysisConstants::FILTER_BREAKDOWN_TYPE)) {
            $breakdownType = $request->get(FeedAnalysisConstants::FILTER_BREAKDOWN_TYPE);

            if ($request->has(FeedAnalysisConstants::FILTER_BREAKDOWN_NUMBER)) {
                $breakdownTypeCalculationNumber = $request->get(FeedAnalysisConstants::FILTER_BREAKDOWN_NUMBER);
            } else {
                if ($breakdownType === FeedAnalysisConstants::BREAKDOWN_TYPE_ANIMAL) {
                    $breakdownTypeCalculationNumber = $latestLivestockCount;
                } elseif ($breakdownType === FeedAnalysisConstants::BREAKDOWN_TYPE_WATER) {
                    $calculationFactor = $this->getFeedAnalysisBreakdownNumber($siteId);
                    if (! $calculationFactor) {
                        $breakdownTypeCalculationNumber = (string) FeedAnalysisConstants::PER_HEAD_WATER_CONSUMPTION_IN_LITRE;
                    } else {
                        $breakdownTypeCalculationNumber = (string) FeedAnalysisConstants::PER_HEAD_WATER_CONSUMPTION_IN_LITRE / $calculationFactor;
                    }
                }
            }
        }

        return $breakdownTypeCalculationNumber;
    }

    public function get(Request $request): array
    {
        if (! $siteId = $request->get('site_id')) {
            throw new BaseException('Site Id is required');
        }

        $feedAnalysis = $this->getFeedAnalysis($request, $siteId);

        // @ToDo: This code must remove after full understanding of whole code

        //        $feedAnalysis =
        //            DB::table('udose_feed_analysis')->leftJoin('udose_record_settings as ts', 'ts.id', '=',
        //            'udose_feed_analysis.udose_record_setting_id')->leftJoin('udose_record_twenty_four_hours as t4', 't4.id',
        //                '=', 'udose_feed_analysis.udose_record_twenty_four_hour_id')->leftJoin('supplements', 'supplements.id', '=',
        //                    'ts.supplement_id')->where('udose_feed_analysis.site_id', $siteId)->where('date', '>=',
        //                        $startDate)->where('date', '<=', $endDate)->get([
        //                            'udose_feed_analysis.id', 'date', 'udose_feed_analysis.nutrient_in_gram', 'breakdowns', 't4.water_flow',
        //                            't4.nutrient_flow', 'ts.livestock_count', 'nutrient_concentration', 'supplements.name as supplement_name','supplements.id as supplement_id',
        //                            'ts.target_dose', 'ts.trigger_point', 'supplements.id as supplement_id',
        //                        ]);
        //
        //        $feedAnalysis = collect($feedAnalysis);
        $siteDetails = Site::select('id', 'name', 'site_number')->where('id', $siteId)->with('siteSettings:site_id,key,value')->first();

        if ($feedAnalysis->isEmpty()) {
            return [
                'site' => $siteDetails,
                'filters' => [
                    'breakdown_as' => $request->input('breakdown_as'),
                    'breakdown_number' => $request->input('breakdown_number', 30),
                    'duration' => $request->get(FeedAnalysisConstants::FILTER_DURATION) ?: FeedAnalysisConstants::DURATION_TYPE_LAST_7_DAYS,
                ],
                'data' => [],
            ];
        }
        $latestLivestockCount = 0;
        if (($feedAnalysis->isNotEmpty())) {
            $latestLivestockCount = $feedAnalysis->sortByDesc('date')->first()->livestock_count;
        }

        $filters = [];

        $breakdownTypeCalculationNumber = $this->getBreakdownTypeCalculationNumber($request, $siteId, $latestLivestockCount);

        $filters['breakdown_number'] = $breakdownTypeCalculationNumber;
        $filters['breakdown_as'] = $request->get(FeedAnalysisConstants::FILTER_BREAKDOWN_TYPE);

        $groupedBySupplements = $feedAnalysis->groupBy('supplement_name');
        if ($request->has(FeedAnalysisConstants::FILTER_BREAKDOWN_TYPE)) {
            $groupedBySupplements = $this->breakdownCalculations($request, $groupedBySupplements,
                $breakdownTypeCalculationNumber);
        }

        $parsedItem = [];
        $response = [];

        $filters['duration'] = $request->get(FeedAnalysisConstants::FILTER_DURATION) ?? FeedAnalysisConstants::DURATION_TYPE_LAST_7_DAYS;

        $finalResp['site'] = $siteDetails;
        $finalResp['filters'] = $filters;

        $customerSubscriptions = Site::with([
            'customerProperty.customerSubscription' => function ($query) {
                $query->where('is_active', true)->select('customer_property_id', 'cost_per_ltr', 'supplement_id');
            },
        ])->where('id', $siteId)->get();

        foreach ($groupedBySupplements as $name => $groupedBySupplement) {
            if (! $request->has(FeedAnalysisConstants::FILTER_BREAKDOWN_TYPE)) {
                foreach ($groupedBySupplement as &$item) {
                    //                    $item->breakdowns = json_decode($item->breakdowns);
                    $item->nutrient_in_ml = roundTwo($item->nutrient_flow / ($item->livestock_count ?: 1));

                    $item->nutrient_in_gram = roundTwo($item->nutrient_in_ml * ($item->nutrient_concentration / 100));
                    try {
                        $item->water_intake_in_l = (string) roundTwo(($item->water_flow + ($item->nutrient_flow / 1000)) / $item->livestock_count);
                    } catch (DivisionByZeroError $e) {
                        $item->water_intake_in_l = (string) 0;
                    }
                }
            }

            $breakdowns = [];
            $breakdownsAvg = [];
            $suppNutritions = array_keys((array) $groupedBySupplement->first()->breakdowns);
            foreach ($suppNutritions as $suppNutrition) {
                $breakdowns[$suppNutrition] = roundTwo($groupedBySupplement->sum("breakdowns.$suppNutrition"));
                $breakdownsAvg[$suppNutrition] = roundTwo($groupedBySupplement->avg("breakdowns.$suppNutrition") ?? 0);
            }
            $parsedItem['sum_per_head'] = [
                'nutrient_in_ml' => roundTwo($groupedBySupplement->sum('nutrient_in_ml')),
                'nutrient_in_gram' => roundTwo($groupedBySupplement->sum('nutrient_in_gram')),
                'water_intake_in_l' => roundTwo($groupedBySupplement->sum('water_intake_in_l')),
                'breakdowns' => $breakdowns,
            ];
            $parsedItem['avg_per_head'] = [
                'price_per_head' => $this->calculatePricePerHead(roundTwo($groupedBySupplement->avg('nutrient_in_ml')),
                    $customerSubscriptions, $groupedBySupplement->first()->supplement_id),
                'nutrient_in_ml' => roundTwo($groupedBySupplement->avg('nutrient_in_ml')),
                'nutrient_in_gram' => roundTwo($groupedBySupplement->avg('nutrient_in_gram')),
                'water_intake_in_l' => roundTwo($groupedBySupplement->avg('water_intake_in_l')),
                'breakdowns' => $breakdownsAvg,
            ];
            $parsedItem['sum_total'] = [
                'water_flow' => roundTwo($groupedBySupplement->sum('water_flow')),
                'nutrient_flow' => roundTwo($groupedBySupplement->sum('nutrient_flow')),
            ];
            $response[] = [
                'group_name' => $name, 'total_records' => $groupedBySupplement->count(),
                'sum_per_head' => $parsedItem['sum_per_head'], 'avg_per_head' => $parsedItem['avg_per_head'],
                'sum_total' => $parsedItem['sum_total'], 'records' => $groupedBySupplement,
            ];
        }

        $finalResp['data'] = $response;

        return $finalResp;
    }

    protected function getStartAndEndDate(string $filterDuration): array
    {
        $endTo = Carbon::now()->toDateString();
        if ($filterDuration === FeedAnalysisConstants::DURATION_TYPE_LAST_MONTH) {
            $startFrom = Carbon::now()->subMonth()->startOfMonth()->toDateString();
            $endTo = Carbon::now()->subMonth()->endOfMonth()->toDateString();
        } elseif ($filterDuration === FeedAnalysisConstants::DURATION_TYPE_LAST_6_MONTHS) {
            $startFrom = Carbon::now()->subMonths(6)->startOfMonth()->toDateString();
            $endTo = Carbon::now()->subMonth()->endOfMonth()->toDateString();
        } else {
            $startFrom = Carbon::now()->subDays(6)->toDateString();
        }

        return [$startFrom, $endTo];
    }

    public function getFeedAnalysisBreakdownNumber(int $siteId): ?int
    {
        $siteSetting = SiteSetting::where('site_id', $siteId)->where('key', 'ae-to-dse-equivalent')->first();

        return $siteSetting?->value;
    }

    protected function breakdownCalculations(
        Request $request,
        Collection $groupedFeedAnalysis,
        ?int $breakdownTypeCalculationNumber
    ): Collection {
        $breakdownType = $request->input(FeedAnalysisConstants::FILTER_BREAKDOWN_TYPE,
            FeedAnalysisConstants::BREAKDOWN_TYPE_ANIMAL);

        foreach ($groupedFeedAnalysis as $groupedBySupplement) {
            foreach ($groupedBySupplement as $item) {
                $supplement = $this->findSupplementById($item->supplement_id);
                if (! $supplement) {
                    continue;
                }

                $nutritions = collect($supplement->nutrition);

                if ($breakdownType === FeedAnalysisConstants::BREAKDOWN_TYPE_ANIMAL) {
                    $this->calculateAnimalBreakdowns($item, $nutritions, $breakdownTypeCalculationNumber);
                } elseif ($breakdownType === FeedAnalysisConstants::BREAKDOWN_TYPE_WATER) {
                    $this->calculateWaterBreakdowns($item, $nutritions, $breakdownTypeCalculationNumber);
                }
            }
        }

        return $groupedFeedAnalysis;
    }

    /**
     * @return mixed
     */
    protected function findSupplementById($supplement_id)
    {
        return Supplement::find($supplement_id);
    }

    protected function calculateAnimalBreakdowns(
        $item,
        Collection $nutritions,
        mixed $breakdownTypeCalculationNumber
    ): void {
        $item->livestock_count = $breakdownTypeCalculationNumber ?: $item->livestock_count;
        //        $item->breakdowns = [];

        try {
            $item->nutrient_in_ml = roundTwo($item->nutrient_flow / $item->livestock_count);
        } catch (DivisionByZeroError $e) {
            $item->nutrient_in_ml = 0;
        }

        $item->nutrient_in_gram = roundTwo($item->nutrient_in_ml * ($item->nutrient_concentration / 100));

        $this->calculateWaterIntake($item);

        $this->calculateBreakdownValues($item, $nutritions);
    }

    protected function calculateWaterIntake($item): void
    {
        try {
            $item->water_intake_in_l = roundTwo(($item->water_flow + ($item->nutrient_flow / 1000)) / $item->livestock_count);
        } catch (DivisionByZeroError $e) {
            $item->water_intake_in_l = 0;
        }
    }

    protected function calculateBreakdownValues($item, Collection $nutritions): void
    {
        foreach ($nutritions as $key => $nutrition) {
            $item->breakdowns->{$key} = roundTwo($nutrition * $item->nutrient_in_gram);
        }
    }

    protected function calculateWaterBreakdowns(
        $item,
        Collection $nutritions,
        mixed $breakdownTypeCalculationNumber
    ): void {
        $item->nutrient_in_ml = roundTwo(($item->nutrient_flow / $item->water_flow) * $breakdownTypeCalculationNumber);
        $item->nutrient_in_gram = roundTwo($item->nutrient_in_ml * ($item->nutrient_concentration / 100));
        $item->water_intake_in_l = (string) $breakdownTypeCalculationNumber;

        $this->calculateBreakdownValues($item, $nutritions);
    }

    protected function calculatePricePerHead(
        float $totalNutrientInMl,
        Collection|array $customerSubscriptions,
        int $supplement_id
    ): float {
        $costPerLtr = $customerSubscriptions->pluck('customerProperty.customerSubscription')->flatten()->where('supplement_id',
            $supplement_id)->first()?->cost_per_ltr ?? 0;

        return ($totalNutrientInMl * $costPerLtr) / 1000;
    }
}
