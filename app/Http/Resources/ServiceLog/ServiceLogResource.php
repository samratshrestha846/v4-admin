<?php

namespace App\Http\Resources\ServiceLog;

use App\Models\Concerns\ColumnConstants\ServiceLogColumnConstant;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Auth\Http\Resources\User\UserShortResource;

/**
 * @ServiceLogResource
 *
 * @OA\Schema (
 *      description="Service Log Resource",
 *      title="Service Log Resource",
 *
 *      @OA\Xml(name="ServiceLogResource"),
 *
 *      @OA\Property (property="id", type="int",  format="int64"),
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\ServiceLogColumnConstant::SITE_ID, type="int",  format="int64"),
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\ServiceLogColumnConstant::STATUS, type="string"),
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\ServiceLogColumnConstant::USER_ID, type="int",  format="int64"),
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\ServiceLogColumnConstant::FOLLOW_UP_ID,  type="int",  format="int64"),
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\ServiceLogColumnConstant::DATE, type="string", format="date"),
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\ServiceLogColumnConstant::ARRIVAL_TIME, type="string", format="date"),
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\ServiceLogColumnConstant::DEPARTURE_TIME, type="string", format="date"),
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\ServiceLogColumnConstant::NOTES, type="string"),
 *      @OA\Property(property="maintainer", ref="#/components/schemas/UserShortResource")
 * )
 */
class ServiceLogResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->resource->getAttribute('id'),
            ServiceLogColumnConstant::SITE_ID => $this->resource->getAttribute(ServiceLogColumnConstant::SITE_ID),
            ServiceLogColumnConstant::STATUS => $this->resource->getAttribute(ServiceLogColumnConstant::STATUS),
            ServiceLogColumnConstant::USER_ID => $this->resource->getAttribute(ServiceLogColumnConstant::USER_ID),
            ServiceLogColumnConstant::FOLLOW_UP_ID => $this->resource->getAttribute(ServiceLogColumnConstant::FOLLOW_UP_ID),
            ServiceLogColumnConstant::DATE => $this->resource->getAttribute(ServiceLogColumnConstant::DATE),
            ServiceLogColumnConstant::ARRIVAL_TIME => $this->resource->getAttribute(ServiceLogColumnConstant::ARRIVAL_TIME),
            ServiceLogColumnConstant::DEPARTURE_TIME => $this->resource->getAttribute(ServiceLogColumnConstant::DEPARTURE_TIME),
            ServiceLogColumnConstant::NOTES => $this->resource->getAttribute(ServiceLogColumnConstant::NOTES),
            'maintainer' => UserShortResource::make($this->whenLoaded('maintainer')),
        ];
    }
}
