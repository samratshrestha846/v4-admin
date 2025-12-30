<?php

namespace App\Http\Resources\Log;

use App\Models\Concerns\ColumnConstants\LogColumnConstant;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @LogResource
 *
 * @OA\Schema (
 *     title="Log Resource",
 *     description="Log Resource",
 *     schema="LogResource",
 *
 *     @OA\Property (property="id", type="integer", example="1"),
 *     @OA\Property (property=\App\Models\Concerns\ColumnConstants\LogColumnConstant::MODEL_TYPE, type="string", example="site"),
 *     @OA\Property (property=\App\Models\Concerns\ColumnConstants\LogColumnConstant::MODEL_ID, type="integer", example="1"),
 *     @OA\Property (property=\App\Models\Concerns\ColumnConstants\LogColumnConstant::TYPE, type="string", example="create"),
 *     @OA\Property (property=\App\Models\Concerns\ColumnConstants\LogColumnConstant::DESCRIPTION, type="string", example="Site created"),
 *     @OA\Property (property=\App\Models\Concerns\ColumnConstants\LogColumnConstant::USER_ID, type="integer", example="1"),
 *     @OA\Property (property=\App\Models\Concerns\ColumnConstants\LogColumnConstant::OLD_VALUE, type="string", example="old value"),
 *     @OA\Property (property=\App\Models\Concerns\ColumnConstants\LogColumnConstant::NEW_VALUE, type="string", example="new value"),
 *     @OA\Property (property="created_at, ", type="string", format="date-time"),
 *     @OA\Property (property="updated_at", type="string", format="date-time")
 * ),
 */
class LogResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->resource->getAttribute('id'),
            LogColumnConstant::MODEL_TYPE => $this->resource->getAttribute('model_type'),
            LogColumnConstant::MODEL_ID => $this->resource->getAttribute('model_id'),
            LogColumnConstant::OLD_VALUE => $this->resource->getAttribute('old_value'),
            LogColumnConstant::NEW_VALUE => $this->resource->getAttribute('new_value'),
            LogColumnConstant::DESCRIPTION => $this->resource->getAttribute('description'),
            LogColumnConstant::TYPE => $this->resource->getAttribute('type'),
            LogColumnConstant::USER_ID => $this->resource->getAttribute('user_id'),
            'message' => $this->resource->getAttribute('message'),
            'model' => $this->whenLoaded('model'),
            'user' => $this->whenLoaded('user'),
            'created_at' => $this->resource->getAttribute('created_at'),
            'updated_at' => $this->resource->getAttribute('updated_at'),

        ];
    }
}
