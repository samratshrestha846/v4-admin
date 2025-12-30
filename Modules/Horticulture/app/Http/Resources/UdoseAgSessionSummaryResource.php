<?php

namespace Modules\Horticulture\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Customer\Http\Responses\CustomerProperty\CustomerPropertyShortResource;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UdoseAgSessionSummaryColumnConstant;
use OpenApi\Annotations as OA;

/**
 * @UdoseAgSessionSummaryResource
 */

/**
 * @OA\Schema(
 *     description="UdoseAg Session Summary Resource",
 *     title="Customer Model",
 *     schema="UdoseAgSessionSummaryResource",
 *
 *     @OA\Xml(
 *         name="UdoseAgSessionSummaryResource"
 *     ),
 *
 *     @OA\Property(property="id", type="number", example=1),
 *     @OA\Property(property="udose_ag_id", type="number", example=1),
 *     @OA\Property(property="session_id", type="number", example=1),
 *     @OA\Property(property="started_at", type="string", example="2024-07-26 04:19:14"),
 *     @OA\Property(property="ended_at", type="string", example="2024-07-26 04:19:14"),
 *     @OA\Property(property="water_flow", type="number", example=100),
 *     @OA\Property(property="fertiliser_flow", type="number", example=100),
 *     @OA\Property(property="status", type="string", example="Completed"),
 *     @OA\Property(property="fertilizer_id", type="int", example="1"),
 *     @OA\Property(property="paddock_id", type="int", example="1"),
 *     @OA\Property(property="block_id", type="int", example="1"),
 *     @OA\Property(property="sub_block_id", type="int", example="1"),
 *     @OA\Property(property="customer_property_id", type="int", example="1"),
 * )
 */
class UdoseAgSessionSummaryResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            UdoseAgSessionSummaryColumnConstant::ID => $this->resource
                ->getAttribute(UdoseAgSessionSummaryColumnConstant::ID),

            UdoseAgSessionSummaryColumnConstant::UDOSE_AG_ID => $this->resource
                ->getAttribute(UdoseAgSessionSummaryColumnConstant::UDOSE_AG_ID),

            UdoseAgSessionSummaryColumnConstant::SESSION_ID => $this->resource
                ->getAttribute(UdoseAgSessionSummaryColumnConstant::SESSION_ID),

            UdoseAgSessionSummaryColumnConstant::STARTED_AT => $this->resource
                ->getAttribute(UdoseAgSessionSummaryColumnConstant::STARTED_AT),

            UdoseAgSessionSummaryColumnConstant::ENDED_AT => $this->resource
                ->getAttribute(UdoseAgSessionSummaryColumnConstant::ENDED_AT),

            UdoseAgSessionSummaryColumnConstant::WATER_FLOW => (int) $this->resource
                ->getAttribute(UdoseAgSessionSummaryColumnConstant::WATER_FLOW),

            UdoseAgSessionSummaryColumnConstant::FERTILISER_FLOW => (int) $this->resource
                ->getAttribute(UdoseAgSessionSummaryColumnConstant::FERTILISER_FLOW),

            UdoseAgSessionSummaryColumnConstant::STATUS => $this->resource
                ->getAttribute(UdoseAgSessionSummaryColumnConstant::STATUS),

            UdoseAgSessionSummaryColumnConstant::FERTILIZER_ID => $this->resource
                ->getAttribute(UdoseAgSessionSummaryColumnConstant::FERTILIZER_ID),

            UdoseAgSessionSummaryColumnConstant::CUSTOMER_PROPERTY_ID => $this->resource
                ->getAttribute(UdoseAgSessionSummaryColumnConstant::CUSTOMER_PROPERTY_ID),

            UdoseAgSessionSummaryColumnConstant::PADDOCK_ID => $this->resource
                ->getAttribute(UdoseAgSessionSummaryColumnConstant::PADDOCK_ID),

            UdoseAgSessionSummaryColumnConstant::BLOCK_ID => $this->resource
                ->getAttribute(UdoseAgSessionSummaryColumnConstant::BLOCK_ID),

            UdoseAgSessionSummaryColumnConstant::SUB_BLOCK_ID => $this->resource
                ->getAttribute(UdoseAgSessionSummaryColumnConstant::SUB_BLOCK_ID),

            'udose_ag' => $this->whenLoaded('udoseAg')
                ? UDoseAgResource::make($this->resource->getAttribute('udoseAg'))
                : null,

            'fertilizer' => $this->whenLoaded('fertilizer')
                ? FertilizerResource::make($this->resource->getAttribute('fertilizer'))
                : null,

            'paddock' => $this->whenLoaded('paddock')
                ? PaddockResource::make($this->resource->getAttribute('paddock'))
                : null,

            'block' => $this->whenLoaded('block')
                ? BlockResource::make($this->resource->getAttribute('block'))
                : null,

            'sub_block' => $this->whenLoaded('subBlock')
                ? SubBlockResource::make($this->resource->getAttribute('subBlock'))
                : null,

            'customer_property' => $this->whenLoaded('customerProperty')
                ? CustomerPropertyShortResource::make($this->resource->getAttribute('customerProperty'))
                : null,

            'armed_message' => $this->whenLoaded('armedMessage')
                ? ArmedMessageResource::make($this->resource->getAttribute('armedMessage'))
                : null,

            'session_start' => $this->whenLoaded('sessionStart')
                ? $this->resource->getAttribute('sessionStart')
                : null,

            'session_end' => $this->whenLoaded('sessionEnd')
                ? $this->resource->getAttribute('sessionEnd')
                : null,

            'running_volumes' => $this->whenLoaded('runningVolumes')
                ? $this->resource->getAttribute('runningVolumes')
                : null,
        ];
    }
}
