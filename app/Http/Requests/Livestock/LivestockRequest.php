<?php

namespace App\Http\Requests\Livestock;

use App\Models\Concerns\ColumnConstants\Livestock\LivestockColumnConstants;
use App\Models\Livestock\Livestock;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use OpenApi\Annotations as OA;

/**
 * @LivestockRequest
 *
 * @OA\Schema (
 *     description="Livestock Create Request",
 *     title="Livestock Request",
 *     schema="LivestockRequest",
 *
 *     @OA\Xml(
 *         name="LivestockRequest"
 *     ),
 *
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\Livestock\LivestockColumnConstants::NAME, type="string", example="Cattle"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\Livestock\LivestockColumnConstants::EMISSION_FACTOR, type="float", format="int64",example="1"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\Livestock\LivestockColumnConstants::IS_STANDARD_AE_TO_DSE_FACTOR, type="bool", example=0),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\Livestock\LivestockColumnConstants::AE_TO_DSE_FACTOR, minimum=0.1, type="float", example=6),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\Livestock\LivestockColumnConstants::PER_DAY_WATER_CONSUMPTION_IN_LITER, minimum=1, type="float", example=30),
 *
 * )
 */
class LivestockRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            LivestockColumnConstants::NAME => ['required', 'string', 'max:255', Rule::unique(Livestock::class, LivestockColumnConstants::NAME)->ignore($this->route('id'))],
            LivestockColumnConstants::EMISSION_FACTOR => ['required', 'integer', 'lt:100'],
            LivestockColumnConstants::AE_TO_DSE_FACTOR => ['required', 'numeric', 'gt:0'],
            LivestockColumnConstants::IS_STANDARD_AE_TO_DSE_FACTOR => ['required', 'numeric'],
            LivestockColumnConstants::PER_DAY_WATER_CONSUMPTION_IN_LITER => [Rule::requiredIf(function () {
                return $this->input(LivestockColumnConstants::IS_STANDARD_AE_TO_DSE_FACTOR, false);
            }), 'numeric'],
        ];
    }

    protected function prepareForValidation(): void
    {
        /** @var Livestock $standardAeToDseFactor */
        $standardAeToDseFactor = Livestock::where(LivestockColumnConstants::IS_STANDARD_AE_TO_DSE_FACTOR, true)->first();
        if ($standardAeToDseFactor && $this->input(LivestockColumnConstants::AE_TO_DSE_FACTOR)) {
            $this->merge([LivestockColumnConstants::PER_DAY_WATER_CONSUMPTION_IN_LITER => $standardAeToDseFactor->per_day_water_consumption_in_liter / $this->input(LivestockColumnConstants::IS_STANDARD_AE_TO_DSE_FACTOR)]);
        }
    }
}
