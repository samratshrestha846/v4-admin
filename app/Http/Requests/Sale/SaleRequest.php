<?php

namespace App\Http\Requests\Sale;

use App\Models\Concerns\ColumnConstants\SaleColumnConstant;
use App\Models\Sale;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Customer\Models\Customer;

/**
 * @SaleRequest
 *
 * @OA\Schema (
 *     description="Sale Create Request",
 *     title="Sale Create Request",
 *     schema="SaleRequest",
 *
 *     @OA\Xml(
 *     name="SaleRequest"
 *    ),
 *
 *     required={
 *     App\Models\Concerns\ColumnConstants\SaleColumnConstant::CUSTOMER_ID,
 *     App\Models\Concerns\ColumnConstants\SaleColumnConstant::TOTAL_BILLED_AMOUNT,
 *     App\Models\Concerns\ColumnConstants\SaleColumnConstant::TOTAL_RECEIVED_AMOUNT,
 *     },
 *
 *     @OA\Property (property=App\Models\Concerns\ColumnConstants\SaleColumnConstant::CUSTOMER_ID, type="int", format="int64", example="1"),
 *     @OA\Property (property=App\Models\Concerns\ColumnConstants\SaleColumnConstant::PRODUCT_DETAIL, type="string", example="Product detail", example="Please enter product detail"),
 *     @OA\Property (property=App\Models\Concerns\ColumnConstants\SaleColumnConstant::TOTAL_BILLED_AMOUNT, type="number", format="float", example="99.99"),
 *     @OA\Property (property=App\Models\Concerns\ColumnConstants\SaleColumnConstant::TOTAL_RECEIVED_AMOUNT, type="number", format="float", example="99.99"),
 *     @OA\Property (property=App\Models\Concerns\ColumnConstants\SaleColumnConstant::PURCHASE_DATE, type="string", format="date"),
 *     @OA\Property (property=App\Models\Concerns\ColumnConstants\SaleColumnConstant::BILL_CLEARED_DATE, type="number", format="date"),
 *     @OA\Property (property=App\Models\Concerns\ColumnConstants\SaleColumnConstant::EXTERNAL_INVOICE_NUMBER, type="string"),
 * )
 */
class SaleRequest extends FormRequest
{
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
            SaleColumnConstant::CUSTOMER_ID => [
                'required',
                'integer',
                Rule::exists(Customer::class, 'id')->whereNotNull('referrer_id'),
            ],
            SaleColumnConstant::PRODUCT_DETAIL => ['nullable', 'string'],
            SaleColumnConstant::TOTAL_BILLED_AMOUNT => ['required', 'numeric', 'min:0'],
            SaleColumnConstant::TOTAL_RECEIVED_AMOUNT => [
                'required',
                'numeric',
                'lte:'.SaleColumnConstant::TOTAL_BILLED_AMOUNT,
            ],
            SaleColumnConstant::PURCHASE_DATE => ['nullable', 'date_format:Y-m-d'],
            SaleColumnConstant::BILL_CLEARED_DATE => ['nullable', 'date_format:Y-m-d'],
            SaleColumnConstant::EXTERNAL_INVOICE_NUMBER => [
                'nullable',
                Rule::unique(Sale::class, 'id')->ignore($this->route('id')),
            ],
        ];
    }
}
