<?php

declare(strict_types=1);

namespace Modules\Setting\Http\Resources\AlarmType;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Setting\Models\Concerns\ColumnConstants\AlarmTypeColumnConstant;
use OpenApi\Attributes as OAA;

#[
    OAA\Schema(
        title: 'AlarmTypeShortResource',
        properties: [
            new OAA\Property(property: AlarmTypeColumnConstant::ID, type: 'int'),
            new OAA\Property(property: AlarmTypeColumnConstant::ALARM_CODE, type: 'int'),
            new OAA\Property(property: AlarmTypeColumnConstant::DESCRIPTION, type: 'string'),
        ]
    )
]
class AlarmTypeShortResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            AlarmTypeColumnConstant::ID => $this->resource->getAttribute(AlarmTypeColumnConstant::ID),
            AlarmTypeColumnConstant::ALARM_CODE => $this->resource->getAttribute(AlarmTypeColumnConstant::ALARM_CODE),
            AlarmTypeColumnConstant::DESCRIPTION => $this->resource->getAttribute(AlarmTypeColumnConstant::DESCRIPTION),
        ];
    }
}
