<?php

namespace App\Http\Requests\Supplement;

use App\Constants\DBTables;
use App\Models\Concerns\ColumnConstants\Supplement\SupplementNutrientColumnConstantInterface;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema (
 *      description="Supplement Nutrient Request",
 *      title="Supplement Nutrient Request",
 *      schema="SupplementNutrientRequest",
 *
 *      @OA\Xml(
 *          name="SupplementNutrientRequest"
 *      ),
 *
 *       @OA\Property (property=App\Models\Concerns\ColumnConstants\Supplement\SupplementNutrientColumnConstantInterface::NAME, type="string",),
 *       @OA\Property (property=App\Models\Concerns\ColumnConstants\Supplement\SupplementNutrientColumnConstantInterface::IS_METHANE_REDUCER, type="boolean",),
 *       @OA\Property (property=App\Models\Concerns\ColumnConstants\Supplement\SupplementNutrientColumnConstantInterface::METHANE_REDUCING_FACTOR, type="float"),
 * )
 */
class SupplementNutrientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            SupplementNutrientColumnConstantInterface::NAME => [
                'required',
                Rule::unique(DBTables::SUPPLEMENT_NUTRIENTS)->ignore($this->route('id')),
            ],
            SupplementNutrientColumnConstantInterface::IS_METHANE_REDUCER => ['required', 'boolean'],
            SupplementNutrientColumnConstantInterface::METHANE_REDUCING_FACTOR => [
                'numeric',
                'nullable',
                sprintf('required_if:%s==,true', SupplementNutrientColumnConstantInterface::IS_METHANE_REDUCER),
            ],
        ];
    }
}
