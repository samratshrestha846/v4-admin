<?php

namespace App\Observers\Payment;

use App\Models\Payment;

class PaymentObserver
{
    public function saving(Payment $payment): void
    {
        $payment->referrer->update(
            [
                'total_paid_amount' => Payment::where('referrer_id', $payment->referrer_id)
                    ->where('id', '!=', $payment->id)
                    ->sum('amount') + $payment->amount,
            ]
        );
    }
}
