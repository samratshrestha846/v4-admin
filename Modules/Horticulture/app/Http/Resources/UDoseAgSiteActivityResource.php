<?php

namespace Modules\Horticulture\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     description="UDoseAg Site Activity Resource",
 *     title="UDoseAg SiteActivity Resource Model",
 *     schema="UDoseAgSiteActivityResource",
 *
 *     @OA\Xml(
 *         name="UDoseAgSiteActivityResource"
 *     ),
 *
 *     @OA\Property(property="id", type="number", example=1),
 *     @OA\Property(property="udose_ag_id", type="number", example=1),
 *     @OA\Property(property="forward_message_id", type="number", example=1),
 *     @OA\Property(property="type", type="string"),
 *     @OA\Property(property="detail", type="string"),
 *     @OA\Property(property="status", type="string"),
 *     @OA\Property(property="created_at", type="string", example="2021-09-01 00:00:00"),
 *     @OA\Property(property="user", type="object"),
 *     @OA\Property(property="udose_ag", type="object"),
 *
 *
 * )
 */
class UDoseAgSiteActivityResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->getAttribute('id'),
            'user_id' => $this->resource->getAttribute('user_id'),
            'udose_ag_id' => $this->resource->getAttribute('udose_ag_id'),
            'forward_message_id' => $this->resource->getAttribute('forward_message_id'),
            'type' => $this->resource->getAttribute('type'),
            'detail' => $this->resource->getAttribute('detail'),
            'status' => $this->resource->getAttribute('status'),
            'created_at' => $this->resource->getAttribute('created_at'),
            'user' => $this->whenLoaded('user'),
            'udose_ag' => $this->whenLoaded('udoseAg'),
        ];
    }
}
