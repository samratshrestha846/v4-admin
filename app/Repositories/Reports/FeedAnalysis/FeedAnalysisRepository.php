<?php

namespace App\Repositories\Reports\FeedAnalysis;

use App\Constants\FeedAnalysisConstants;
use App\Exceptions\BaseException;
use App\Http\Requests\FeedAnalysis\FeedAnalysisRequestDTO;
use App\Models\Supplement;
use DivisionByZeroError;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as IlluminateCollection;
use Modules\Site\Models\Site;
use Modules\Site\Models\SiteSetting;
use Modules\Site\Models\SiteSupplement;
use Modules\Site\Models\UdoseRecordTwentyFourHour;
use stdClass;

class FeedAnalysisRepository implements FeedAnalysisInterface
{
    public function __construct(protected UdoseRecordTwentyFourHour $udoseRecordTwentyFourHour) {}

    public function get(FeedAnalysisRequestDTO $requestDTO): array
    {
        $siteDetails = $this->getSiteDetails($requestDTO->siteId);
        $duration = $requestDTO->duration ?: FeedAnalysisConstants::DURATION_TYPE_LAST_7_DAYS;
        [$startDate, $endDate] = $this->getStartAndEndDate($duration);

        $filters = [
            'breakdown_number' => $requestDTO->breakdownNumber,
            'breakdown_as' => $requestDTO->breakdownAs,
            'duration' => $requestDTO->duration,
        ];

        $udoseRecordTwentyFourHours = $this->getUdoseRecordTwentyFour($requestDTO->siteId, $startDate, $endDate);

        if ($udoseRecordTwentyFourHours->isEmpty()) {
            return [
                'site' => $siteDetails,
                'filters' => $filters,
                'sum_per_head' => new StdClass,
                'avg_per_head' => new StdClass,
                'sum_total' => new StdClass,
                'records' => [],
            ];
        }

        $breakdowns = [];
        /** @var UdoseRecordTwentyFourHour $udoseRecordTwentyFourHour */
        foreach ($udoseRecordTwentyFourHours as $udoseRecordTwentyFourHour) {
            if ($udoseRecordTwentyFourHour->water_flow === 0 || $udoseRecordTwentyFourHour->nutrient_flow === 0) {
                continue;
            }

            $nutrientInMl = $this->getNutrientInMl($udoseRecordTwentyFourHour, $requestDTO);
            $supplements = $this->getSupplements($udoseRecordTwentyFourHour->siteSupplement);
            $waterIntake = $this->getTotalWaterIntake($udoseRecordTwentyFourHour, $requestDTO);

            if (is_null($supplements)) {
                continue;
            }

            foreach ($supplements as $supplement) {
                $nutrientBreakdown = $this->calculateNutrientBreakdowns(supplement: $supplement, perHeadNutrientInMl: $nutrientInMl);

                $supplementSlug = $supplement->slug;

                if (! isset($breakdowns[$supplementSlug])) {
                    $breakdowns[$supplementSlug] = [
                        'supplement_name' => $supplement->name,
                        'breakdowns' => [],
                    ];
                }

                $breakdowns[$supplementSlug]['breakdowns'][] = [
                    'nutrient_breakdown' => $nutrientBreakdown,
                    'water_flow' => $udoseRecordTwentyFourHour->water_flow,
                    'nutrient_flow' => $udoseRecordTwentyFourHour->nutrient_flow,
                    'message_date' => $udoseRecordTwentyFourHour->message_date,
                    'nutrient_in_ml' => $nutrientInMl,
                    'water_intake_in_l' => $waterIntake,
                    'udose_record_setting' => $udoseRecordTwentyFourHour->udoseRecordSetting,
                ];

            }
        }

        $collection = collect($breakdowns)->groupBy('supplement_name');

        $flattenedRecords = $collection->map(function ($items) {
            return collect($items)->map(function ($item) {
                return [
                    'supplement_name' => $item['supplement_name'],
                    'breakdowns' => collect($item['breakdowns'])->map(function ($breakdown) {
                        return $breakdown;
                    }),
                ];
            });
        })->flatten(1);

        $sumPerHead = $this->getSumPerHeadData($flattenedRecords);

        $avgPerHead = $this->getAvgPerHeadData($flattenedRecords);

        $sumTotal = $this->getSumTotal($udoseRecordTwentyFourHours);

        return [
            'site' => $siteDetails,
            'filters' => $filters,
            'sum_per_head' => $sumPerHead,
            'avg_per_head' => $avgPerHead,
            'sum_total' => $sumTotal,
            'records' => $flattenedRecords->toArray(),
        ];
    }

    protected function getSiteDetails(int $siteId)
    {
        return Site::query()
            ->select('id', 'name', 'site_number')
            ->where('id', $siteId)
            ->with('siteSettings:site_id,key,value')
            ->first();
    }

    protected function getStartAndEndDate(string $filterDuration): array
    {
        $endTo = now()->toDateString();

        switch ($filterDuration) {
            case FeedAnalysisConstants::DURATION_TYPE_LAST_7_DAYS:
                $startFrom = now()->subDays(6)->toDateString();
                break;

            case FeedAnalysisConstants::DURATION_TYPE_LAST_MONTH:
                $startFrom = now()->subMonth()->startOfMonth()->toDateString();
                $endTo = now()->subMonth()->endOfMonth()->toDateString();
                break;

            case FeedAnalysisConstants::DURATION_TYPE_LAST_6_MONTHS:
                $startFrom = now()->subMonths(6)->startOfMonth()->toDateString();
                $endTo = now()->subMonth()->endOfMonth()->toDateString();
                break;

            default:
                throw new BaseException('Invalid duration');
        }

        return [$startFrom, $endTo];
    }

    protected function getUdoseRecordTwentyFour(int $siteId, string $startDate, string $endDate): Collection
    {
        return UdoseRecordTwentyFourHour::query()
            ->select(['id', 'site_id', 'water_flow', 'nutrient_flow', 'message_date', 'udose_record_setting_id', 'site_supplement_id'])
            ->where('site_id', $siteId)
            ->where('message_date', '>=', $startDate)
            ->where('message_date', '<=', $endDate)
            ->where('water_flow', '>', 0)
            ->where('nutrient_flow', '>', 0)
            ->with(['siteSupplement.nutrients.supplement', 'udoseRecordSetting:id,target_dose,trigger_point,nutrient_concentration,livestock_count'])
            ->get();
    }

    protected function getNutrientInMl(UdoseRecordTwentyFourHour $udoseRecordTwentyFourHour, FeedAnalysisRequestDTO $requestDTO): float
    {
        return match ($requestDTO->breakdownAs) {
            FeedAnalysisConstants::BREAKDOWN_TYPE_ANIMAL => $this->calculateNutrientForAnimalType($udoseRecordTwentyFourHour, $requestDTO->siteId),
            FeedAnalysisConstants::BREAKDOWN_TYPE_WATER => $this->calculateNutrientForWaterType($udoseRecordTwentyFourHour, $requestDTO),
            default => throw new BaseException('Invalid breakdown type'),
        };
    }

    protected function calculateNutrientForAnimalType(UdoseRecordTwentyFourHour $udoseRecordTwentyFourHour, int $siteId): float|int
    {
        $aeToDseEquivalent = $this->getFeedAnalysisBreakdownNumber($siteId);
        $perHeadPerDayWaterConsumptionInLitre = FeedAnalysisConstants::PER_HEAD_WATER_CONSUMPTION_IN_LITRE / $aeToDseEquivalent;
        $livestockCount = ($udoseRecordTwentyFourHour->water_flow / $perHeadPerDayWaterConsumptionInLitre);

        try {
            return round($udoseRecordTwentyFourHour->nutrient_flow / $livestockCount, 3);
        } catch (DivisionByZeroError $e) {
            return 0;
        }
    }

    protected function getFeedAnalysisBreakdownNumber(int $siteId): ?int
    {
        $siteSetting = SiteSetting::query()
            ->where('site_id', $siteId)
            ->where('key', 'ae-to-dse-equivalent')
            ->first();

        return $siteSetting?->value;
    }

    protected function calculateNutrientForWaterType(UdoseRecordTwentyFourHour $udoseRecordTwentyFourHour, FeedAnalysisRequestDTO $requestDTO): float|int
    {
        return round(($udoseRecordTwentyFourHour->nutrient_flow / $udoseRecordTwentyFourHour->water_flow) * $requestDTO->breakdownNumber, 3);
    }

    protected function getSupplements(?SiteSupplement $siteSupplement): ?IlluminateCollection
    {
        if (is_null($siteSupplement)) {
            return null;
        }
        $primarySupplement = $siteSupplement->supplement;

        $traceSupplements = $siteSupplement->nutrients->map(function ($nutrient) {
            return $nutrient->supplement;
        })->flatten();

        return collect([$primarySupplement])->merge($traceSupplements);
    }

    protected function getTotalWaterIntake(UdoseRecordTwentyFourHour $udoseRecordTwentyFourHour, FeedAnalysisRequestDTO $requestDTO): float|int
    {
        return match ($requestDTO->breakdownAs) {
            FeedAnalysisConstants::BREAKDOWN_TYPE_ANIMAL => $this->calculateWaterIntakeForAnimalType($udoseRecordTwentyFourHour, $requestDTO->breakdownNumber),
            FeedAnalysisConstants::BREAKDOWN_TYPE_WATER => (int) $requestDTO->breakdownNumber,
            default => throw new BaseException('Invalid breakdown type'),
        };
    }

    protected function calculateWaterIntakeForAnimalType(UdoseRecordTwentyFourHour $udoseRecordTwentyFourHour, ?int $breakdownNumber): float
    {
        $livestockCount = $breakdownNumber;

        return round(($udoseRecordTwentyFourHour->water_flow + ($udoseRecordTwentyFourHour->nutrient_flow / 1000)) / $livestockCount, 3);

    }

    protected function calculateNutrientBreakdowns(Supplement $supplement, float $perHeadNutrientInMl): array
    {
        return array_map(function ($nutrition) use ($perHeadNutrientInMl) {
            return round($perHeadNutrientInMl * (float) $nutrition, 3);
        }, (array) $supplement->nutrition);
    }

    protected function getSumPerHeadData(IlluminateCollection $collection): array|stdClass
    {
        if ($collection->isEmpty()) {
            return new stdClass;
        }

        $totalWaterIntake = collect($collection->first()['breakdowns'])->sum('water_intake_in_l');
        $totalNutrientInMl = collect($collection->first()['breakdowns'])->sum('nutrient_in_ml');

        $supplementData = $collection->map(function ($item) {
            $breakdowns = collect($item['breakdowns']);

            $totalNutrients = $breakdowns->reduce(function ($carry, $breakdown) {
                foreach ($breakdown['nutrient_breakdown'] as $nutrient => $value) {
                    $carry[$nutrient] = round(($carry[$nutrient] ?? 0) + $value, 3);
                }

                return $carry;
            }, []);

            return [
                'supplement_name' => $item['supplement_name'],
                'breakdowns' => $totalNutrients,
            ];
        })->values()->toArray();

        return
             [
                 'water_intake_in_l' => round($totalWaterIntake, 3),
                 'nutrient_in_ml' => round($totalNutrientInMl, 3),
                 'supplement_breakdowns' => $supplementData,

             ];
    }

    protected function getAvgPerHeadData(IlluminateCollection $collection): array|stdClass
    {
        if ($collection->isEmpty()) {
            return new stdClass;
        }
        $totalWaterIntake = collect($collection->first()['breakdowns'])->avg('water_intake_in_l');
        $totalNutrientInMl = collect($collection->first()['breakdowns'])->avg('nutrient_in_ml');

        $supplementData = $collection->map(function ($item) {
            $breakdowns = collect($item['breakdowns']);

            $totalNutrients = $breakdowns->reduce(function ($carry, $breakdown) {
                foreach ($breakdown['nutrient_breakdown'] as $nutrient => $value) {
                    $carry[$nutrient] = ($carry[$nutrient] ?? 0) + $value;
                }

                return $carry;
            }, []);

            $numberOfBreakdowns = $breakdowns->count();

            $averageNutrients = array_map(function ($value) use ($numberOfBreakdowns) {
                return round($value / $numberOfBreakdowns, 3);
            }, $totalNutrients);

            return [
                'supplement_name' => $item['supplement_name'],
                'breakdowns' => $averageNutrients,
            ];
        })->values()->toArray();

        return [
            'water_intake_in_l' => round($totalWaterIntake, 3),
            'nutrient_in_ml' => round($totalNutrientInMl, 3),
            'supplement_breakdowns' => $supplementData,
        ];
    }

    protected function getSumTotal(Collection $udoseRecordTwentyFourHours): array
    {
        $totalWaterFlow = 0;
        $totalNutrientFlow = 0;
        $count = 0;
        $records = [];

        /** @var UdoseRecordTwentyFourHour $record */
        foreach ($udoseRecordTwentyFourHours as $record) {
            if ($record->water_flow > 0 || $record->nutrient_flow > 0) {
                $totalWaterFlow += $record->water_flow;
                $totalNutrientFlow += $record->nutrient_flow;
                $records[] = $record;
                $count++;
            }
        }

        return [
            'water_flow' => $totalWaterFlow,
            'nutrient_flow' => $totalNutrientFlow,
            'total_records' => $count,
            'records' => $records,
        ];
    }
}
