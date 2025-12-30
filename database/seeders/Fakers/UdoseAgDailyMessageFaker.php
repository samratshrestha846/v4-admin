<?php

namespace Database\Seeders\Fakers;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Modules\Horticulture\Models\DailyMessage;
use Modules\Horticulture\Models\UDoseAg;
use Random\RandomException;

class UdoseAgDailyMessageFaker extends Seeder
{
    /**
     * @throws RandomException
     */
    public function run(): void
    {
        $udoseAgs = UDoseAg::query()->orderByDesc('id')->limit(3)->get();
        $yesterday = Carbon::today();
        foreach ($udoseAgs as $udoseAg) {
            $noOfRecords = random_int(20, 25);

            for ($i = 0; $i < $noOfRecords; $i++) {
                $yesterday = $yesterday->subDay();

                DailyMessage::create([
                    'udose_ag_id' => $udoseAg->id,
                    'message_date' => $yesterday->toDateTimeString(),
                ]);
            }
        }
    }
}
