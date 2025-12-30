<?php

namespace App\Observers\Referrer;

use App\Models\Concerns\ColumnConstants\ReferrerContractColumnConstants;
use App\Models\Referrer;
use App\Models\ReferrerContract;

class ReferrerContractObserver
{
    public function created(Referrer $referrer): void
    {
        $this->createContractRowInHistoryTable($referrer);
    }

    private function createContractRowInHistoryTable(Referrer $referrer): void
    {
        ReferrerContract::create([
            ReferrerContractColumnConstants::REFERRER_ID => $referrer->id,
            ReferrerContractColumnConstants::CONTRACT_FILE => $referrer->contract_file,
            ReferrerContractColumnConstants::CONTRACT_EFFECTIVE_DATE => $referrer->contract_effective_date,
            ReferrerContractColumnConstants::CONTRACT_EXPIRY_DATE => $referrer->contract_expiry_date,

        ]);
    }

    public function updated(Referrer $referrer): void
    {
        if ($referrer->wasChanged(ReferrerContractColumnConstants::CONTRACT_FILE)) {
            $this->createContractRowInHistoryTable($referrer);
        }
    }
}
