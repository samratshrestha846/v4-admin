<?php

namespace App\Http\Requests\NutrientCalculator;

use App\Enums\DatabaseConnection;
use App\Models\Concerns\ColumnConstants\Supplement\SupplementColumnConstant;
use App\Models\Supplement;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

#[
    OA\Schema(
        schema: 'NutrientCalculatorRequest',
        description: 'Nutrient Calculator Request',
        required: ['supplementId', 'target_mineral', 'target_mineral_amount', 'waterIntake'],
        properties: [
            new OA\Property(
                property: 'supplementId',
                description: 'Supplement ID',
                type: 'integer',
                example: 12
            ),
            new OA\Property(
                property: 'target_mineral',
                description: 'Target Mineral',
                type: 'string',
                example: 'sulphur'
            ),
            new OA\Property(
                property: 'target_mineral_amount',
                description: 'Target Mineral Amount',
                type: 'integer',
                example: 20
            ),
            new OA\Property(
                property: 'waterIntake',
                description: 'Water intake',
                type: 'integer',
                example: 30
            ),
            new OA\Property(
                property: 'price',
                description: 'Price',
                type: 'number',
                example: 0.12
            ),
        ],
        type: 'object'
    )
]
class NutrientCalculatorRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'supplementId' => [
                'required',
                'numeric',
                Rule::in(Supplement::on(DatabaseConnection::MYSQL->value)
                    ->pluck(SupplementColumnConstant::ID)
                    ->toArray()
                ),
            ],
            'target_mineral' => ['required', 'string'],
            'target_mineral_amount' => ['required', 'numeric'],
            'waterIntake' => ['required', 'numeric'],
            'price' => ['nullable', 'numeric'],
        ];
    }
}
