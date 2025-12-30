<?php

namespace App\Console\Commands;

use App\Constants\SupplementConstants;
use App\Models\Supplement;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as IlluminateCollection;
use Illuminate\Support\Facades\DB;
use Modules\Site\Models\Site;
use Modules\Site\Models\SiteSetting;
use Modules\Site\Models\UdoseFeedAnalysis;
use Modules\Site\Models\UdoseRecordTwentyFourHour;
use Throwable;

class UpdateUdoseFeedAnalysisCommand extends Command
{
    protected const PER_HEAD_WATER_CONSUMPTION_IN_LITRE = 30;

    protected $signature = 'update:feed-analysis {siteId?} {--startDate=}';

    protected $description = "Update Udose's feed analysis records.";

    /**
     * @throws Throwable
     */
    public function handle(): void
    {
        DB::beginTransaction();
        try {
            $siteId = $this->argument('siteId');
            $startDate = $this->option('startDate');

            $this->updateFeedAnalysisRecords($startDate, $siteId);

            DB::commit();
            $this->info('Feed analysis records updated successfully.');
        } catch (Exception $exception) {
            DB::rollBack();
            $this->error('Failed to update feed analysis records: '.$exception->getMessage());
        }
    }

    public function updateFeedAnalysisRecords($startDate, $siteId): void
    {
        $query = UdoseRecordTwentyFourHour::query()
            ->with([
                'siteSupplement.supplement',
                'siteSupplement.nutrients.supplement',
            ]);

        if (! is_null($siteId)) {
            $query->where('site_id', $siteId);
        }

        if (! is_null($startDate)) {
            $query->where('message_date', '>=', $startDate);
        }
        $query->chunk(500, function ($chunk) {
            $this->info('Processing chunk of '.$chunk->count().' records...');
            $this->updateRecords($chunk);
        });
        //        $udoseRecordTwentyFourHours = $udoseRecordTwentyFourHours->get();
        //
        //        $this->updateRecords($udoseRecordTwentyFourHours);
    }

    public function updateRecords(Builder|Collection $udoseRecordTwentyFourHours): void
    {
        foreach ($udoseRecordTwentyFourHours as $udoseRecordTwentyFourHour) {
            $this->info("Updating records for udoseRecordTwentyFourHour id: $udoseRecordTwentyFourHour->id");
            $this->updateOrCreateRecords($udoseRecordTwentyFourHour);
        }
    }

    protected function updateOrCreateRecords(UdoseRecordTwentyFourHour $udoseRecordTwentyFourHour): void
    {
        if ($this->isValueZero($udoseRecordTwentyFourHour->water_flow) || $this->isValueZero($udoseRecordTwentyFourHour->nutrient_flow)) {
            return;
        }

        $supplements = $this->getSupplements($udoseRecordTwentyFourHour);

        if ($supplements->isEmpty()) {
            return;
        }

        $aeToDseEquivalent = $this->getAeToDseEquivalent($udoseRecordTwentyFourHour->site_id);
        $livestockCount = ceil($udoseRecordTwentyFourHour->water_flow / (self::PER_HEAD_WATER_CONSUMPTION_IN_LITRE / $aeToDseEquivalent));

        $nutrientInMl = $this->calculateNutrientInMl($udoseRecordTwentyFourHour, $aeToDseEquivalent);
        $nutrientBreakdown = $this->getNutrientBreakdowns($supplements, $nutrientInMl);
        $costBreakdowns = $this->getCostBreakdowns($udoseRecordTwentyFourHour, $supplements, $nutrientInMl);

        UdoseFeedAnalysis::query()
            ->updateOrCreate(
                [
                    'site_id' => $udoseRecordTwentyFourHour->site_id,
                    'udose_record_setting_id' => $udoseRecordTwentyFourHour->udose_record_setting_id,
                    'udose_record_twenty_four_hour_id' => $udoseRecordTwentyFourHour->id,
                    'site_supplement_id' => $udoseRecordTwentyFourHour->site_supplement_id,
                ], [
                    'date' => $udoseRecordTwentyFourHour->message_date,
                    'nutrient_in_gram' => $nutrientInMl,
                    'breakdowns' => $nutrientBreakdown,
                    'cost_breakdowns' => $costBreakdowns,
                    'livestock_count' => $livestockCount,
                ]);
    }

    protected function isValueZero(int $value): bool
    {
        return $value === 0;
    }

    public function getSupplements(UdoseRecordTwentyFourHour $udoseRecordTwentyFourHour): IlluminateCollection
    {
        $supplements = $udoseRecordTwentyFourHour->siteSupplement;

        if (is_null($supplements)) {
            return collect();
        }

        $primarySupplement = $supplements->supplement;

        $traceSupplements = $supplements->nutrients->map(function ($nutrient) {
            return $nutrient->supplement;
        })->flatten();

        $allSupplements = collect([$primarySupplement])->merge($traceSupplements);

        return $allSupplements->filter(fn ($supplement) => ! $this->isSupplementDefaultWater($supplement));
    }

    protected function isSupplementDefaultWater($supplement): bool
    {
        return $supplement->name === SupplementConstants::DEFAULT_WATER;
    }

    protected function getAeToDseEquivalent(int $site_id): float|int
    {
        $siteSetting = SiteSetting::query()->where('site_id', $site_id)->where('key', 'ae-to-dse-equivalent')->first();

        return $siteSetting ? $siteSetting->value : 1;
    }

    protected function calculateNutrientInMl(
        UdoseRecordTwentyFourHour $udoseRecordTwentyFourHour,
        float $aeToDseEquivalent
    ): float {
        return round(($udoseRecordTwentyFourHour->nutrient_flow / $udoseRecordTwentyFourHour->water_flow) * (self::PER_HEAD_WATER_CONSUMPTION_IN_LITRE / $aeToDseEquivalent),
            3);
    }

    protected function getNutrientBreakdowns(IlluminateCollection $supplements, float $nutrientInMl): ?array
    {
        $breakdowns = [];
        foreach ($supplements as $supplement) {
            $breakdowns[$supplement->slug] = $this->calculateNutrientBreakdowns(supplement: $supplement,
                perHeadNutrientInMl: $nutrientInMl);
        }

        return $breakdowns;
    }

    protected function calculateNutrientBreakdowns(Supplement $supplement, float $perHeadNutrientInMl): array
    {
        return array_map(function ($nutrition) use ($perHeadNutrientInMl) {
            return round($perHeadNutrientInMl * (float) $nutrition, 3);
        }, (array) $supplement->nutrition);
    }

    protected function getCostBreakdowns(
        UdoseRecordTwentyFourHour $udoseRecordTwentyFourHour,
        IlluminateCollection $supplements,
        float $nutrientInMl
    ): array {
        $costBreakdowns = [];
        foreach ($supplements as $supplement) {
            $costPerLtr = $this->getSupplementCostPerLtr(siteId: $udoseRecordTwentyFourHour->site_id,
                supplement: $supplement);
            $costBreakdowns[$supplement->slug] = $this->calculateCostBreakdowns(
                udoseRecordTwentyFourHour: $udoseRecordTwentyFourHour,
                costPerLtr: $costPerLtr,
                nutrientInMl: $nutrientInMl);
        }

        return $costBreakdowns;
    }

    protected function getSupplementCostPerLtr(int $siteId, $supplement): ?float
    {
        $site = Site::query()
            ->where('id', $siteId)
            ->with([
                'customerProperty.customerSubscription' => function ($query) use ($supplement) {
                    $query->where('supplement_id', $supplement->id);
                },
            ])->first();

        $customerSubscription = $site?->customerProperty?->customerSubscription->first();

        return optional($customerSubscription)->cost_per_ltr;

    }

    protected function calculateCostBreakdowns(
        UdoseRecordTwentyFourHour $udoseRecordTwentyFourHour,
        ?float $costPerLtr,
        float $nutrientInMl
    ): array {
        $costBreakdowns = [];
        $costBreakdowns['total_cost'] = round($costPerLtr * $udoseRecordTwentyFourHour->nutrient_flow / 1000, 3);
        $costBreakdowns['cost_per_head'] = round($costPerLtr * $nutrientInMl / 1000, 3);

        return $costBreakdowns;
    }
}
