<?php

namespace App\Http\Resources\Sale;

use App\Models\Concerns\ColumnConstants\SaleColumnConstant;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use JsonSerializable;

/**
 * @SaleResource
 */

/**
 * @OA\Schema (
 *     title="SaleResource",
 *     description="Sale resource",
 *     schema="SaleResource",
 *
 *     @OA\Xml (
 *     name="SaleResource"
 *    ),
 *
 *      @OA\Property (property="id", type="integer", format="int64", example="1"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\SaleColumnConstant::CUSTOMER_ID, type="int", format="int64", example="1"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\SaleColumnConstant::PRODUCT_DETAIL, type="string", example="Product detail", example="Product detail"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\SaleColumnConstant::TOTAL_BILLED_AMOUNT, type="number", format="double", example="99.99"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\SaleColumnConstant::TOTAL_RECEIVED_AMOUNT, type="number", format="double", example="99.99"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\SaleColumnConstant::REFERRER_ID, type="int", format="int64", example="1"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\SaleColumnConstant::IS_FIRST_SALE, type="boolean", example="true"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\SaleColumnConstant::COMMISSION_AMOUNT, type="number", format="double", example="99.9999"),
 *     @OA\Property (property=App\Models\Concerns\ColumnConstants\SaleColumnConstant::PURCHASE_DATE, type="string", format="date"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\SaleColumnConstant::BILL_CLEARED_DATE, type="number", format="date"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\SaleColumnConstant::EXTERNAL_INVOICE_NUMBER, type="string"),
 * )
 */
class SaleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     * @return array|Arrayable|JsonSerializable
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            SaleColumnConstant::CUSTOMER_ID => $this->customer_id,
            SaleColumnConstant::PRODUCT_DETAIL => $this->product_detail,
            SaleColumnConstant::TOTAL_BILLED_AMOUNT => (float) $this->total_billed_amount,
            SaleColumnConstant::TOTAL_RECEIVED_AMOUNT => (float) $this->total_received_amount,
            SaleColumnConstant::REFERRER_ID => (int) $this->referrer_id,
            SaleColumnConstant::IS_FIRST_SALE => (bool) $this->is_first_sale,
            SaleColumnConstant::COMMISSION_AMOUNT => (float) $this->commission_amount,
            SaleColumnConstant::PURCHASE_DATE => $this->purchase_date,
            SaleColumnConstant::BILL_CLEARED_DATE => $this->bill_cleared_date,
            SaleColumnConstant::EXTERNAL_INVOICE_NUMBER => $this->external_invoice_number,
        ];
    }
}
