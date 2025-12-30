<?php

namespace App\Http\Resources\Payment;

use App\Http\Resources\Referrer\ReferrerShortResource;
use App\Models\Concerns\ColumnConstants\PaymentColumnConstant;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use JsonSerializable;

/**
 * @OA\Schema (
 *     schema="PaymentResource",
 *     title="PaymentResource",
 *     description="PaymentResource",
 *
 *     @OA\Xml (
 *     name="PaymentResource"
 *    ),
 *
 *     @OA\Property (
 *     property="id",
 *     type="integer",
 *     example=1
 *     ),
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
class PaymentResource extends JsonResource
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
            PaymentColumnConstant::REFERRER_ID => $this->referrer_id,
            PaymentColumnConstant::AMOUNT => (float) $this->amount,
            PaymentColumnConstant::NOTE => $this->note,
            PaymentColumnConstant::PAYMENT_DATE => $this->payment_date,
            'referrer' => new ReferrerShortResource($this->whenLoaded('referrer')),
        ];
    }
}
