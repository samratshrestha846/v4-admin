<?php

namespace Modules\Horticulture\Http\Requests\UDoseAgSessionCommand;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UdoseAgSessionCommandColumnConstant;
use Modules\Horticulture\Models\Concerns\Enums\UDoseAgSessionCommandSettingMode;
use Modules\Horticulture\Models\UDoseAg;
use OpenApi\Attributes as OAA;

#[OAA\Schema(
    schema: 'UDoseAgSessionCommandRequest',
    title: 'UDose Ag Session Command Request',
    properties: [
        new OAA\Property(property: UdoseAgSessionCommandColumnConstant::UDOSE_AG_ID, description: 'udose_ag_id', type: 'integer', example: 1),
        new OAA\Property(property: UdoseAgSessionCommandColumnConstant::COMMAND_PARAMETERS, description: 'udose_ag_id', type: 'array', items: new OAA\Items

        ),
        new OAA\Property(property: UdoseAgSessionCommandColumnConstant::CUSTOMER_PROPERTY_ID, type: 'integer', example: 1),
        new OAA\Property(property: UdoseAgSessionCommandColumnConstant::PADDOCK_ID, type: 'integer', example: 1),
        new OAA\Property(property: UdoseAgSessionCommandColumnConstant::BLOCK_ID, type: 'integer', example: 1),
        new OAA\Property(property: UdoseAgSessionCommandColumnConstant::SUB_BLOCK_ID, type: 'integer', example: 1),
        new OAA\Property(property: UdoseAgSessionCommandColumnConstant::FERTILIZER_ID, type: 'integer', example: 1),
        new OAA\Property(property: UdoseAgSessionCommandColumnConstant::REQUEST_MESSAGE, type: 'string', example: 'Need to stop due to of irrigation completion'),
    ]
)]
class UDoseAgSessionCommandRequest extends FormRequest
{
    public function rules(): array
    {
        $rules = [
            UdoseAgSessionCommandColumnConstant::UDOSE_AG_ID => ['required', 'integer', Rule::exists(UDoseAg::class, 'id')],
        ];
        $rules += $this->startRules();

        return $rules;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['type' => $this->route('type')]);
    }

    private function startRules(): array
    {
        if ($this->route('type') != 'start') {
            return [];
        }

        return [
            UdoseAgSessionCommandColumnConstant::COMMAND_PARAMETERS.'.setting_mode' => ['required', 'string', Rule::enum(UDoseAgSessionCommandSettingMode::class)],
            UdoseAgSessionCommandColumnConstant::COMMAND_PARAMETERS.'.minimum_flowrate_lpm' => ['required', 'integer', 'gte:1'],
            UdoseAgSessionCommandColumnConstant::COMMAND_PARAMETERS.'.prefertigation_minutes' => ['required', 'integer', 'gte:1'],
            UdoseAgSessionCommandColumnConstant::COMMAND_PARAMETERS.'.prefertigation_volume' => ['required', 'integer', 'gte:1'],
            UdoseAgSessionCommandColumnConstant::COMMAND_PARAMETERS.'.fertigation_minutes' => ['required', 'integer', 'gt:0', 'lte:180'],
            UdoseAgSessionCommandColumnConstant::COMMAND_PARAMETERS.'.fertigation_volume' => ['required', 'integer', 'gt:0', 'lte:8192'],
        ];
    }
}
