<?php

namespace Database\Seeders\Fakers;

use Illuminate\Database\Seeder;
use Modules\Horticulture\Models\UDoseAg;
use Modules\Horticulture\Models\UdoseAgSessionSummary;
use Random\RandomException;

class UdoseAgSessionSummaryFaker extends Seeder
{
    /**
     * @throws RandomException
     */
    public function run()
    {
        $udoseAgs = UDoseAg::query()->orderByDesc('id')->limit(5)->get();

        $today = now();

        foreach ($udoseAgs as $udoseAg) {
            $noOfSessions = random_int(10, 30);

            for ($i = 0; $i < $noOfSessions; $i++) {
                $today = $today->subDay();
                UdoseAgSessionSummary::factory()->create([
                    'udose_ag_id' => $udoseAg->id,
                    'session_id' => $i + 1,
                    'started_at' => $today->toDateTimeString(),
                    'ended_at' => $today->addHours(random_int(1, 5))->toDateTimeString(),
                ]);
            }
        }
    }
}
