<?php

namespace App\Http\Requests\Payment;

use App\Models\Concerns\ColumnConstants\PaymentColumnConstant;
use App\Models\Referrer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\App;
use Illuminate\Validation\Validator;

/**
 * @PaymentRequest
 *
 * @OA\Schema (
 *     schema="PaymentRequest",
 *     title="PaymentRequest",
 *     description="PaymentRequest",
 *
 *     @OA\Xml (
 *         name="PaymentRequest"
 *     ),
 *
 *     @OA\Property (
 *     property=App\Models\Concerns\ColumnConstants\PaymentColumnConstant::REFERRER_ID,
 *     type="integer",
 *     example=1
 *     ),
 *     @OA\Property (
 *     property=App\Models\Concerns\ColumnConstants\PaymentColumnConstant::AMOUNT,
 *     type="number",
 *     example=9999.99,
 *     ),
 *     @OA\Property (
 *     property=App\Models\Concerns\ColumnConstants\PaymentColumnConstant::NOTE,
 *     type="string",
 *     example="This is a note",
 *     ),
 *     @OA\Property (
 *     property=App\Models\Concerns\ColumnConstants\PaymentColumnConstant::PAYMENT_DATE,
 *     type="string",
 *     format="date",
 *     example="2021-01-01",
 *     ),
 * )
 */
class PaymentRequest extends FormRequest
{
    private float $dueAmount = 0;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            PaymentColumnConstant::REFERRER_ID => ['required', 'exists:referrers,id'],
            PaymentColumnConstant::AMOUNT => ['required', 'numeric', 'min:0'],
            PaymentColumnConstant::PAYMENT_DATE => ['required', 'date_format:Y-m-d'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($this->input(PaymentColumnConstant::AMOUNT) * 10000 > $this->dueAmount) {
                $validator->errors()->add(
                    PaymentColumnConstant::AMOUNT,
                    'Payment amount must not be greater than outstanding amount'
                );
            }
        });
    }

    protected function prepareForValidation()
    {
        $referrer = Referrer::find($this->input(PaymentColumnConstant::REFERRER_ID));
        if ((bool) $referrer) {
            $this->dueAmount = $referrer->total_earning * 10000 - $referrer->total_paid_amount * 10000;
        }
    }
}
