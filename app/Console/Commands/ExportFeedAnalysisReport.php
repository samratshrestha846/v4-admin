<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Exports\FeedAnalysisCalculationReport;
use App\Models\Concerns\ColumnConstants\UdoseRecordTwentyFourHourColumnConstant;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Site\Models\Site;
use RuntimeException;
use Symfony\Component\Console\Command\Command as CommandAlias;

class ExportFeedAnalysisReport extends Command
{
    private const PER_HEAD_PER_DAY_WATER_CONSUMPTION_IN_LITRE = 30;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:export-feed-analysis-report {siteId}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Export feed analysis report for specified site';

    /**
     * Execute the console command.
     */
    protected array $totalWaterFlow;

    protected array $totalNutrientFlow;

    private array $breakdownInMl;

    private array $breakdownInGram;

    private array $nutrientInGram;

    public function handle(): int
    {
        try {
            $siteId = $this->argument('siteId');

            /** @var Site $site */
            $site = Site::query()
                ->with([
                    'latestSetting.supplement',
                    'udoseRecordTwentyFourHours' => function (HasMany $builder) {
                        $builder->where(UdoseRecordTwentyFourHourColumnConstant::MESSAGE_DATE, '>=', now()->subDays(6)->toDateString());
                    },
                    'siteSettings',
                ])
                ->findOrFail($siteId);

            if (empty($site->latestSetting)) {
                throw new RuntimeException('The site does not have a setting associated with it.');
            }

            if (empty($site->siteSettings)) {
                throw new RuntimeException('The site does not have a setting associated with it.');
            }

            $aeToDseEquivalent = $this->getAeToDseEquivalent($site->siteSettings);
            $perHeadPerDayWaterConsumptionInLitre = self::PER_HEAD_PER_DAY_WATER_CONSUMPTION_IN_LITRE / $aeToDseEquivalent;

            $concentration = $site->latestSetting->nutrient_concentration;
            $nutritionCombinationInGram = (array) $site->latestSetting->supplement->nutrition;
            $supplementSlug = $site->latestSetting->supplement->slug;

            if ($site->udoseRecordTwentyFourHours->isEmpty()) {
                throw new RuntimeException('The site does not have a daily message associated with it.');
            }

            $nutritionCombinationInMl = $this->getNutritionCombinationInMl(slug: $supplementSlug);

            foreach ($site->udoseRecordTwentyFourHours as $udoseRecordTwentyFourHour) {
                $waterFlow = $udoseRecordTwentyFourHour->water_flow;
                $nutrientFlow = $udoseRecordTwentyFourHour->nutrient_flow;

                $nutrientInML = $this->calculateTotalNutrientInML($waterFlow, $nutrientFlow, $perHeadPerDayWaterConsumptionInLitre);
                $nutrientInGram = $this->calculateTotalNutrientInGram($nutrientInML, $concentration);

                $this->breakdownInGram[] = $this->calculateBreakDown(
                    nutritionCombination: $nutritionCombinationInGram,
                    totalNutrient: $nutrientInGram
                );

                $this->breakdownInMl[] = $this->calculateBreakDown(
                    nutritionCombination: $nutritionCombinationInMl,
                    totalNutrient: $nutrientInML
                );
                $this->nutrientInGram[] = $nutrientInGram;
                $this->totalWaterFlow[] = $waterFlow;
                $this->totalNutrientFlow[] = $nutrientFlow;
            }

            $fileName = 'feed_analysis_report_'.$siteId.'.xlsx';
            $filePath = 'feed-analysis-reports/'.$fileName;

            Excel::store(new FeedAnalysisCalculationReport(
                totalWaterFlow: array_sum($this->totalWaterFlow),
                totalNutrientFlow: array_sum($this->totalNutrientFlow),
                concentration: $concentration,
                supplementName: Str::title(str_replace('-', ' ', $supplementSlug)),
                breakdownPerGram: $this->breakdownAverage($this->breakdownInGram),
                breakdownPerMl: $this->breakdownAverage($this->breakdownInMl)
            ), $filePath, 's3');

            $downloadUrl = Storage::disk('s3')->temporaryUrl($filePath, now()->addHour());

            $this->info('Report generated successfully. Download link:');
            $this->info($downloadUrl);

            return CommandAlias::SUCCESS;

        } catch (Exception $exception) {
            $this->error($exception->getMessage());

            return CommandAlias::FAILURE;
        }

    }

    private function getAeToDseEquivalent(Collection $siteSettings)
    {
        return $siteSettings->where('key', 'ae-to-dse-equivalent')->first()?->value;
    }

    private function getNutritionCombinationInMl(string $slug): array
    {
        $supplements = config('static-data.supplements-gram-per-ml');

        $supplement = $supplements[$slug];

        if (! $supplement) {
            throw new RuntimeException("Supplement not found for slug: $slug");
        }

        return $supplement;
    }

    private function calculateTotalNutrientInML(float $waterFlow, float $nutrientFlow, float $averageWaterConsumption): float
    {
        if ($waterFlow <= 0) {
            return 0;
        }

        return roundTwo(($nutrientFlow / $waterFlow)) * $averageWaterConsumption;
    }

    private function calculateTotalNutrientInGram(float $totalNutrientInMl, float $concentration): float
    {
        return roundTwo($totalNutrientInMl * ($concentration / 100));
    }

    private function calculateBreakDown(array $nutritionCombination, float $totalNutrient): array
    {
        if ($totalNutrient <= 0) {
            return [];
        }
        if (empty($nutritionCombination)) {
            throw new InvalidArgumentException('Nutrition combination array cannot be empty');
        }
        $breakdown = [];
        foreach ($nutritionCombination as $key => $value) {
            if (! is_numeric($value)) {
                throw new RuntimeException("Invalid value for nutrient '{$key}' - must be a number.");
            }
            $breakdown[$key] = roundTwo($totalNutrient * $value);
        }
        ksort($breakdown);

        return $breakdown;
    }

    private function breakdownAverage(array $breakdowns): array
    {
        $filteredArray = array_filter($breakdowns, function ($item) {
            return ! empty($item);
        });

        $breakdownCollection = collect($filteredArray);

        $keys = array_keys((array) $breakdownCollection->first());
        $average = [];
        foreach ($keys as $key) {
            $average[$key] = roundTwo($breakdownCollection->avg($key));
        }

        return $average;
    }
}
