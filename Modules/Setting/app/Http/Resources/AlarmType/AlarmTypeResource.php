<?php

declare(strict_types=1);

namespace Modules\Setting\Http\Resources\AlarmType;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Setting\Models\Concerns\ColumnConstants\AlarmTypeColumnConstant;
use OpenApi\Attributes as OAA;

#[
    OAA\Schema(
        title: 'AlarmTypeResource',
        properties: [
            new OAA\Property(property: AlarmTypeColumnConstant::ID, type: 'int'),
            new OAA\Property(property: AlarmTypeColumnConstant::SEVERITY_LEVEL, type: 'string'),
            new OAA\Property(property: AlarmTypeColumnConstant::ALARM_CODE, type: 'int'),
            new OAA\Property(property: AlarmTypeColumnConstant::DESCRIPTION, type: 'string'),
            new OAA\Property(property: AlarmTypeColumnConstant::ACTUAL_CAUSE, type: 'string'),
            new OAA\Property(property: AlarmTypeColumnConstant::POSSIBLE_CAUSE, type: 'string'),
            new OAA\Property(property: AlarmTypeColumnConstant::POTENTIAL_ACTIONS, type: 'string'),
            new OAA\Property(property: AlarmTypeColumnConstant::CAN_AUTO_RESTART, type: 'string'),
            new OAA\Property(property: AlarmTypeColumnConstant::STATUS, type: 'bool'),
            new OAA\Property(property: AlarmTypeColumnConstant::IGNORABLE_WEIGHT, type: 'int'),
            new OAA\Property(property: AlarmTypeColumnConstant::VISIBLE_TO_CUSTOMERS, type: 'bool'),
        ]
    )
]
class AlarmTypeResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            AlarmTypeColumnConstant::ID => $this->resource->getAttribute(AlarmTypeColumnConstant::ID),
            AlarmTypeColumnConstant::SEVERITY_LEVEL => $this->resource->getAttribute(AlarmTypeColumnConstant::SEVERITY_LEVEL),
            AlarmTypeColumnConstant::ALARM_CODE => $this->resource->getAttribute(AlarmTypeColumnConstant::ALARM_CODE),
            AlarmTypeColumnConstant::DESCRIPTION => $this->resource->getAttribute(AlarmTypeColumnConstant::DESCRIPTION),
            AlarmTypeColumnConstant::ACTUAL_CAUSE => $this->resource->getAttribute(AlarmTypeColumnConstant::ACTUAL_CAUSE),
            AlarmTypeColumnConstant::POSSIBLE_CAUSE => $this->resource->getAttribute(AlarmTypeColumnConstant::POSSIBLE_CAUSE),
            AlarmTypeColumnConstant::POTENTIAL_ACTIONS => $this->resource->getAttribute(AlarmTypeColumnConstant::POTENTIAL_ACTIONS),
            AlarmTypeColumnConstant::CAN_AUTO_RESTART => $this->resource->getAttribute(AlarmTypeColumnConstant::CAN_AUTO_RESTART),
            AlarmTypeColumnConstant::STATUS => $this->resource->getAttribute(AlarmTypeColumnConstant::STATUS),
            AlarmTypeColumnConstant::IGNORABLE_WEIGHT => $this->resource->getAttribute(AlarmTypeColumnConstant::IGNORABLE_WEIGHT),
            AlarmTypeColumnConstant::VISIBLE_TO_CUSTOMERS => $this->resource->getAttribute(AlarmTypeColumnConstant::VISIBLE_TO_CUSTOMERS),
        ];
    }
}
