<?php

namespace App\Http\Resources\Referrer;

use App\Models\Concerns\ColumnConstants\ReferrerColumnConstant;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use JsonSerializable;

/**
 * @OA\Schema (
 *      description="Referrer Resource",
 *      title="Referrer Resource",
 *      schema="ReferrerResource",
 *
 *      @OA\Xml(
 *          name="ReferrerResource"
 *      ),
 *
 *      @OA\Property (property="id", type="int", format="int64"),
 *      @OA\Property (property="first_name", type="string"),
 *      @OA\Property (property="last_name", type="string"),
 *      @OA\Property (property="email", type="string"),
 *      @OA\Property (property="phone_number", type="string"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\ReferrerColumnConstant::USER_ID, type="int",  format="int64"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\ReferrerColumnConstant::ADDRESS, type="string"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\ReferrerColumnConstant::CONTRACT_FILE, type="string"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\ReferrerColumnConstant::CONTRACT_EFFECTIVE_DATE, type="string", format="date"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\ReferrerColumnConstant::CONTRACT_EXPIRY_DATE, type="string", format="date"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\ReferrerColumnConstant::TOTAL_PAID_AMOUNT, type="float"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\ReferrerColumnConstant::TOTAL_EARNING, type="float"),
 * )
 */
class ReferrerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     * @return array|Arrayable|JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->resource->getAttribute('id'),
            'first_name' => $this->resource->getAttribute('user')->first_name,
            'last_name' => $this->resource->getAttribute('user')->last_name,
            'email' => $this->resource->getAttribute('user')->email,
            'phone_number' => $this->resource->getAttribute('user')->phone_number,
            ReferrerColumnConstant::USER_ID => $this->resource->getAttribute(ReferrerColumnConstant::USER_ID),
            ReferrerColumnConstant::ADDRESS => $this->resource->getAttribute(ReferrerColumnConstant::ADDRESS),
            ReferrerColumnConstant::CONTRACT_FILE => Storage::disk('s3')->temporaryUrl(
                $this->resource->getAttribute(ReferrerColumnConstant::CONTRACT_FILE),
                now()->addMinutes(5)
            ),
            ReferrerColumnConstant::CONTRACT_EFFECTIVE_DATE => $this->resource->getAttribute(
                ReferrerColumnConstant::CONTRACT_EFFECTIVE_DATE
            ),
            ReferrerColumnConstant::CONTRACT_EXPIRY_DATE => $this->resource->getAttribute(
                ReferrerColumnConstant::CONTRACT_EXPIRY_DATE
            ),
            ReferrerColumnConstant::TOTAL_PAID_AMOUNT => (float) $this->resource->getAttribute(
                ReferrerColumnConstant::TOTAL_PAID_AMOUNT
            ),
            ReferrerColumnConstant::TOTAL_EARNING => (float) $this->resource->getAttribute(
                ReferrerColumnConstant::TOTAL_EARNING
            ),
        ];
    }
}
