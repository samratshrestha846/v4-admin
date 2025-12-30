<?php

namespace App\Http\Resources\Referrer;

use App\Models\Concerns\ColumnConstants\ReferrerContractColumnConstants;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use JsonSerializable;

/**
 * @OA\Schema (
 *      description="Referrer Contract Resource",
 *      title="Referrer Contract Resource",
 *      schema="ReferrerContractResource",
 *
 *      @OA\Xml(
 *          name="ReferrerContractResource"
 *      ),
 *
 *      @OA\Property (property="id", type="int", format="int64"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\ReferrerContractColumnConstants::CONTRACT_FILE, type="string"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\ReferrerContractColumnConstants::CONTRACT_EFFECTIVE_DATE, type="string", format="date"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\ReferrerContractColumnConstants::CONTRACT_EXPIRY_DATE, type="string", format="date"),
 * )
 */
class ReferrerContractResource extends JsonResource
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
            ReferrerContractColumnConstants::CONTRACT_FILE => Storage::disk('s3')->temporaryUrl($this->resource->getAttribute(ReferrerContractColumnConstants::CONTRACT_FILE), now()->addMinutes(5)),
            ReferrerContractColumnConstants::CONTRACT_EFFECTIVE_DATE => $this->resource->getAttribute(ReferrerContractColumnConstants::CONTRACT_EFFECTIVE_DATE),
            ReferrerContractColumnConstants::CONTRACT_EXPIRY_DATE => $this->resource->getAttribute(ReferrerContractColumnConstants::CONTRACT_EXPIRY_DATE),
        ];
    }
}
