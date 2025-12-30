<?php

namespace App\Repositories\CarbonCredit;

use App\Models\CarbonCredit;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * @CarbonCreditRepository
 */
class CarbonCreditRepository implements CarbonCreditInterface
{
    public function __construct(protected CarbonCredit $carbonCredit) {}

    public function getCarbonCreditDetail(Request $request, $id): array
    {
        $total = $this->carbonCredit->newQuery()->where('site_id', $id)->sum('actual_emission');
        $lastSixMonths = $this->sumActualEmissionByDate($id, Carbon::now()->subDays(181)->toDateString());
        $lastThreeMonths = $this->sumActualEmissionByDate($id, Carbon::now()->subDays(91)->toDateString());
        $lastMonth = $this->sumActualEmissionByDate($id, Carbon::now()->subDays(31)->toDateString());

        $lastSevenDays = $this->sumActualEmissionByDate($id, Carbon::now()->subDays(8)->toDateString());
        $baselineEmissionInLastSevenDays = $this->carbonCredit->newQuery()->where('site_id', $id)
            ->where('date_calculated', '>', Carbon::now()->subDays(8)->toDateString())
            ->sum('baseline_em_calc->result');
        $projectEmissionInLastSevenDays = $this->carbonCredit->newQuery()->where('site_id', $id)
            ->where('date_calculated', '>', Carbon::now()->subDays(8)->toDateString())
            ->sum('project_emissions->result');

        return [
            'total' => roundTwo($total),
            'last_six_months' => roundTwo($lastSixMonths),
            'last_three_months' => roundTwo($lastThreeMonths),
            'last_month' => roundTwo($lastMonth),
            'last_seven_days' => roundTwo($lastSevenDays),
            'baseline_emission_in_last_seven_days' => roundTwo($baselineEmissionInLastSevenDays),
            'project_emission_in_last_seven_days' => roundTwo($projectEmissionInLastSevenDays),
        ];
    }

    public function sumActualEmissionByDate(int $id, string $date): float|int
    {
        return $this->carbonCredit->newQuery()->where('site_id', $id)
            ->where('date_calculated', '>', $date)
            ->sum('actual_emission');
    }
}
