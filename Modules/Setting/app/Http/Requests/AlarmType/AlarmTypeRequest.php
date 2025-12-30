<?php

declare(strict_types=1);

namespace Modules\Setting\Http\Requests\AlarmType;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Setting\Models\AlarmType;
use Modules\Setting\Models\Concerns\ColumnConstants\AlarmTypeColumnConstant;
use OpenApi\Attributes as OAA;

#[
    OAA\Schema(
        title: 'AlarmTypeRequest',
        properties: [
            new OAA\Property(property: AlarmTypeColumnConstant::SEVERITY_LEVEL, type: 'string'),
            new OAA\Property(property: AlarmTypeColumnConstant::ALARM_CODE, type: 'int'),
            new OAA\Property(property: AlarmTypeColumnConstant::DESCRIPTION, type: 'string'),
            new OAA\Property(property: AlarmTypeColumnConstant::ACTUAL_CAUSE, type: 'string'),
            new OAA\Property(property: AlarmTypeColumnConstant::POSSIBLE_CAUSE, type: 'string'),
            new OAA\Property(property: AlarmTypeColumnConstant::POTENTIAL_ACTIONS, type: 'string'),
            new OAA\Property(property: AlarmTypeColumnConstant::CAN_AUTO_RESTART, type: 'bool'),
            new OAA\Property(property: AlarmTypeColumnConstant::STATUS, type: 'bool'),
            new OAA\Property(property: AlarmTypeColumnConstant::IGNORABLE_WEIGHT, type: 'integer'),
            new OAA\Property(property: AlarmTypeColumnConstant::VISIBLE_TO_CUSTOMERS, type: 'bool'),
        ]
    )
]

class AlarmTypeRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            AlarmTypeColumnConstant::SEVERITY_LEVEL => ['max:10', 'required', Rule::in(['Caution', 'Alert', 'Alarm'])],
            AlarmTypeColumnConstant::ALARM_CODE => ['required',
                'gte:1', 'lte:127',
                Rule::unique(AlarmType::class, AlarmTypeColumnConstant::ALARM_CODE)
                    ->where('status', true)->ignore($this->route(AlarmTypeColumnConstant::ID)),
            ],
            AlarmTypeColumnConstant::DESCRIPTION => ['max:1000', 'required'],
            AlarmTypeColumnConstant::POTENTIAL_ACTIONS => ['max:1000'],
            AlarmTypeColumnConstant::STATUS => ['nullable', 'boolean'],
            AlarmTypeColumnConstant::VISIBLE_TO_CUSTOMERS => ['required', 'boolean'],
            AlarmTypeColumnConstant::ACTUAL_CAUSE => ['nullable', 'string'],
            AlarmTypeColumnConstant::POSSIBLE_CAUSE => ['nullable', 'string'],
            AlarmTypeColumnConstant::CAN_AUTO_RESTART => ['nullable', 'boolean'],
            AlarmTypeColumnConstant::IGNORABLE_WEIGHT => ['nullable', 'integer'],
        ];
    }

    public function toDto(): AlarmTypeRequestDTO
    {
        return (new AlarmTypeRequestDTO)->fromRequest($this);
    }
}
