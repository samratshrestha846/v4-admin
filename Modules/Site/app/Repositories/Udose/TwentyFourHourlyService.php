<?php

namespace Modules\Site\Repositories\Udose;

use App\Http\Resources\TwentyFourHour\RainFallGeoJsonResource;
use App\Models\Concerns\ColumnConstants\UdoseRecordTwentyFourHourColumnConstant;
use Carbon\Carbon;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Modules\Site\Repositories\Udose\UDoseRecord\UDoseTwentyFourHourlyRepositoryInterface;

/**
 * @TwentyFourHourlyService
 */
class TwentyFourHourlyService
{
    public function __construct(
        protected TwentyFourHourlyRepository $repository,
        protected UDoseTwentyFourHourlyRepositoryInterface $UDoseTwentyFourHourlyRepository
    ) {}

    public function getDailySummary(Request $request, $udoseId): Collection
    {
        $request->query->add([
            'start_date' => Carbon::now()->subDays(30)->format('Y-m-d'),
            'end_date' => Carbon::now()->format('Y-m-d'),
        ]);
        $dailyRecords = $this->repository->get($request, $udoseId);
        $dailyRecords->load('udoseRecordSetting');

        $dailyRecords->each(function ($dailyRecord, $key) {
            $dailyRecord->expected_nutrient_flow = $this->calculateExpectedNutrientFlow(
                $dailyRecord->water_flow,
                $dailyRecord->udoseRecordSetting->target_dose ?? 0,
                $dailyRecord->udoseRecordSetting->trigger_point ?? 0
            );
            $dailyRecord->on_target = $this->calculateOnTarget(
                $dailyRecord->nutrient_flow,
                $dailyRecord->expected_nutrient_flow
            );
            $dailyRecord->pump_speed = $this->calculatePumpSpeed(
                $dailyRecord->nutrient_flow,
                $dailyRecord->pump_runtime
            );
            $dailyRecord->no_of_livestock = (int) (($dailyRecord->water_flow + ($dailyRecord->nutrient_flow / 1000)) / 30);
        });

        return $dailyRecords->sortByDesc('message_date');
    }

    public function calculatePumpSpeed(int $nutrientFlow, float|int $pumpRuntime): float
    {
        if ($pumpRuntime === 0) {
            return 0;
        }

        return round($nutrientFlow / $pumpRuntime, 1);
    }

    public function calculateOnTarget(int $nutrientFlow, int $expectedNutrientFlow): float|int
    {
        if ($expectedNutrientFlow === 0) {
            return 0;
        }

        return round(($nutrientFlow / $expectedNutrientFlow) * 100, 1);
    }

    public function calculateExpectedNutrientFlow(int $waterFlow, int $targetDose, int $triggerPoint): int
    {
        if ($triggerPoint === 0) {
            return 0;
        }

        return (int) ($waterFlow * ($targetDose / $triggerPoint));
    }

    public function getAllBySiteId(int $siteId, $dateFrom, $dateTo): Collection|array
    {
        return $this->UDoseTwentyFourHourlyRepository->getBySiteId(
            $siteId,
            function (Builder $builder) use ($dateFrom, $dateTo) {
                $builder->whereDate('message_date', '>=', $dateFrom)
                    ->whereDate('message_date', '<=', $dateTo);
            }
        );
    }

    public function getRainFallBySiteId(int $siteId, string $dateFrom, string $dateTo): array
    {
        return $this->UDoseTwentyFourHourlyRepository->getRainFallBySiteId(
            $siteId,
            function (Builder $builder) use ($dateFrom, $dateTo) {
                $builder
                    ->select('id', 'rainfall', 'message_date')
                    ->whereBetween('message_date', [$dateFrom, $dateTo]);
            }
        );
    }

    public function getRainFallByCustomerId($customerPropertyId, $dateFrom, $dateTo)
    {
        return RainFallGeoJsonResource::collection(
            $this->UDoseTwentyFourHourlyRepository->getRainFallByCustomerId(
                $customerPropertyId,
                function (Builder $builder) use ($dateFrom, $dateTo) {
                    $builder->where(UdoseRecordTwentyFourHourColumnConstant::MESSAGE_DATE, '>=', $dateFrom)
                        ->where(UdoseRecordTwentyFourHourColumnConstant::MESSAGE_DATE, '<=', $dateTo);
                }
            )
        );
    }
}
