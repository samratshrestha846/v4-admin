<?php

declare(strict_types=1);

namespace App\Http\Requests\NutrientCalculator\DoseRate;

use App\Models\Concerns\ColumnConstants\Supplement\SupplementColumnConstant;
use App\Models\Supplement;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

#[
    OA\Schema(
        schema: 'DoseRateCalculatorRequest',
        description: 'DoseRate Calculator Request',
        required: ['supplement_id', 'target_dose'],
        properties: [
            new OA\Property(
                property: 'supplement_id',
                description: 'Supplement ID',
                type: 'integer',
                example: 13
            ),
            new OA\Property(
                property: 'target_dose',
                description: 'Target Dose',
                type: 'integer',
                example: 50
            ),
        ],
        type: 'object'
    )
]
class DoseRateCalculatorRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'supplement_id' => [
                'required',
                'numeric',
                Rule::in(Supplement::active(true)->pluck(SupplementColumnConstant::ID)->toArray()),
            ],
            'target_dose' => ['required', 'numeric'],
            'water_intake' => ['nullable', 'numeric'],
        ];
    }

    public function toDTO(): DoseRateCalculatorDTO
    {
        return new DoseRateCalculatorDTO(
            supplementId: (int) $this->input('supplement_id'),
            targetDose: (int) $this->input('target_dose'),
            waterIntake: 30,
        );
    }
}
