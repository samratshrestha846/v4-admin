<?php

namespace App\Http\Requests\Payment;

use App\Concerns\DTO\RequestDTO;
use App\Models\Concerns\ColumnConstants\PaymentColumnConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class PaymentRequestDTO implements RequestDTO
{
    public int $referrerId;

    public float $amount;

    public ?string $note;

    public string $paymentDate;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->referrerId = (int) $request->input(PaymentColumnConstant::REFERRER_ID);
        $this->amount = (float) $request->input(PaymentColumnConstant::AMOUNT);
        $this->note = $request->input(PaymentColumnConstant::NOTE);
        $this->paymentDate = $request->input(PaymentColumnConstant::PAYMENT_DATE);

        return $this;
    }

    public function toArray(): array
    {
        return [
            PaymentColumnConstant::REFERRER_ID => $this->referrerId,
            PaymentColumnConstant::AMOUNT => $this->amount,
            PaymentColumnConstant::NOTE => $this->note,
            PaymentColumnConstant::PAYMENT_DATE => $this->paymentDate,
        ];
    }
}
