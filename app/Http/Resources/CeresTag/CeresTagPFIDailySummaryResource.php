<?php

namespace App\Http\Resources\CeresTag;

use App\Models\Concerns\ColumnConstants\CeresTag\CeresTagPFIDailySummaryColumnConstant;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Annotations as OA;

/**
 * @CeresTagPFIDailySummaryResource
 */

/**
 * @OA\Schema(
 *     description="CeresTagPFIDailySummary Resource",
 *     title="Customer Model",
 *     schema="CeresTagPFIDailySummaryResource",
 *
 *     @OA\Xml(
 *         name="CeresTagPFIDailySummaryResource"
 *     ),
 *
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\CeresTag\CeresTagPFIDailySummaryColumnConstant::ID, type="number", example="1"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\CeresTag\CeresTagPFIDailySummaryColumnConstant::CUSTOMER_PROPERTY_ID, type="number", example="1"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\CeresTag\CeresTagPFIDailySummaryColumnConstant::ESN, type="string",),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\CeresTag\CeresTagPFIDailySummaryColumnConstant::DATA, type="array",items=@OA\Items(type="numver")),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\CeresTag\CeresTagPFIDailySummaryColumnConstant::OBSERVATION_DATE, type="string", format="date"),
 * )
 */
class CeresTagPFIDailySummaryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     */
    public function toArray($request): array
    {
        return [
            CeresTagPFIDailySummaryColumnConstant::ID => $this->resource->getAttribute(CeresTagPFIDailySummaryColumnConstant::ID),
            CeresTagPFIDailySummaryColumnConstant::CUSTOMER_PROPERTY_ID => $this->resource->getAttribute(CeresTagPFIDailySummaryColumnConstant::CUSTOMER_PROPERTY_ID),
            CeresTagPFIDailySummaryColumnConstant::ESN => $this->resource->getAttribute(CeresTagPFIDailySummaryColumnConstant::ESN),
            CeresTagPFIDailySummaryColumnConstant::DATA => $this->resource->getAttribute(CeresTagPFIDailySummaryColumnConstant::DATA),
            CeresTagPFIDailySummaryColumnConstant::OBSERVATION_DATE => $this->resource->getAttribute(CeresTagPFIDailySummaryColumnConstant::OBSERVATION_DATE),
        ];
    }
}
