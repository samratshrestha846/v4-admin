<?php

namespace App\Observers;

use App\Models\Concerns\ColumnConstants\SaleColumnConstant;
use App\Models\Sale;
use Modules\Customer\Models\Customer;

class SaleObserver
{
    public function creating(Sale $sale): void
    {
        $existingRecord = Sale::where(SaleColumnConstant::CUSTOMER_ID, $sale->customer_id)->exists();
        $sale->is_first_sale = ! $existingRecord;
    }

    public function saving(Sale $sale): void
    {
        $referrerId = Customer::find($sale->customer_id)->referrer_id;
        $sale->referrer_id = $referrerId;
        $this->calculateCommission($sale);
    }

    public function calculateCommission(Sale $sale): void
    {
        if ($sale->total_billed_amount !== $sale->total_received_amount) {
            return;
        }

        $commissionPercent = config('referrerPortal.REGULAR_SALE_COMMISSION_PERCENTAGE');
        if ($sale->is_first_sale) {
            $commissionPercent = config('referrerPortal.FIRST_SALE_COMMISSION_PERCENTAGE');
        }
        $sale->commission_amount = $sale->total_received_amount * $commissionPercent / 100;
        $this->updateReferrerTotalEarning($sale);
    }

    private function updateReferrerTotalEarning(Sale $sale): void
    {
        $referrer = $sale->referrer;
        if (is_null($referrer)) {
            return;
        }

        $referrer->update(
            [
                'total_earning' => Sale::where('referrer_id', $sale->referrer_id)
                    ->where('id', '!=', $sale->id)
                    ->sum('commission_amount') + $sale->commission_amount,
            ]
        );
    }
}
