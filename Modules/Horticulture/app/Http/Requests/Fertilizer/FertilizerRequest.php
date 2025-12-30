<?php

namespace Modules\Horticulture\Http\Requests\Fertilizer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Horticulture\Models\Concerns\ColumnConstants\FertilizerColumnConstant;
use Modules\Horticulture\Models\Fertilizer;
use OpenApi\Annotations as OA;

/**
 * @FertilizerRequest
 *
 * @OA\Schema (
 *      description="Fertilizer Request",
 *      title="Fertilizer Request",
 *      schema="FertilizerRequest",
 *
 *     @OA\Xml (
 *          name="FertilizerRequest"
 *     ),
 *
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\FertilizerColumnConstant::NAME, type="string", example="Potato"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\FertilizerColumnConstant::NUTRITION_COMBINATION, type="object",
 *           properties={
 *              @OA\Property(property="nutrition_1_name", type="number", example=10.0),
 *              @OA\Property(property="nutrition_2_name", type="number", example=15.0),
 *          }
 *      ),
 *     @OA\Property(property=Modules\Horticulture\Models\Concerns\ColumnConstants\FertilizerColumnConstant::IS_ACTIVE, type="boolean"),
 *     @OA\Property(property=Modules\Horticulture\Models\Concerns\ColumnConstants\FertilizerColumnConstant::WATER_MASS, type="number", example=10.0),
 *     @OA\Property(property=Modules\Horticulture\Models\Concerns\ColumnConstants\FertilizerColumnConstant::FERTILIZER_MASS, type="number", example=15.0),
 *     @OA\Property(property=Modules\Horticulture\Models\Concerns\ColumnConstants\FertilizerColumnConstant::SOLUTION_VOLUME, type="number", example=10.0)
 * )
 */
class FertilizerRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            FertilizerColumnConstant::NAME => [
                'required',
                'string',
                'max:100',
                Rule::unique(Fertilizer::class, FertilizerColumnConstant::NAME)->where(
                    FertilizerColumnConstant::IS_ACTIVE,
                    true
                )->ignore($this->route('id')),
            ],
            FertilizerColumnConstant::NUTRITION_COMBINATION => ['required', 'array'],
            FertilizerColumnConstant::NUTRITION_COMBINATION.'*' => ['numeric'],
            FertilizerColumnConstant::IS_ACTIVE => ['nullable', 'bool'],
            FertilizerColumnConstant::WATER_MASS => ['required', 'numeric'],
            FertilizerColumnConstant::FERTILIZER_MASS => ['required', 'numeric'],
            FertilizerColumnConstant::SOLUTION_VOLUME => ['required', 'numeric'],
        ];
    }

    public function toDto(): FertilizerRequestDTO
    {
        return (new FertilizerRequestDTO)->fromRequest($this);
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            FertilizerColumnConstant::SOLUTION_WEIGHT => $this->input(FertilizerColumnConstant::WATER_MASS)
                + $this->input(FertilizerColumnConstant::FERTILIZER_MASS),
        ]);
    }
}
