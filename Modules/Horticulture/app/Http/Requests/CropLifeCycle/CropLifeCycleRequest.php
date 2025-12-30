<?php

namespace Modules\Horticulture\Http\Requests\CropLifeCycle;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Horticulture\Models\Concerns\ColumnConstants\CropLifeCycleColumnConstant;
use Modules\Horticulture\Models\Crop;
use Modules\Horticulture\Models\CropLifeCycle;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema (
 *     description="Crop Life Cycle Request",
 *     title="Crop Life Cycle Request",
 *     schema="CropLifeCycleRequest",
 *
 *     @OA\Xml(
 *         name="CropLifeCycleRequest"
 *     ),
 *
 *     required={ "crop_id", "crop_stage_name", "started_in_days", "ended_in_days"},
 *
 *     @OA\Property (property=\Modules\Horticulture\Models\Concerns\ColumnConstants\CropLifeCycleColumnConstant::CROP_ID, type="integer", example="1"),
 *     @OA\Property (property=\Modules\Horticulture\Models\Concerns\ColumnConstants\CropLifeCycleColumnConstant::CROP_STAGE_NAME, type="string",  example="Ripe"),
 *     @OA\Property (property=\Modules\Horticulture\Models\Concerns\ColumnConstants\CropLifeCycleColumnConstant::STARTED_IN_DAYS, type="integer", example="90"),
 *     @OA\Property (property=\Modules\Horticulture\Models\Concerns\ColumnConstants\CropLifeCycleColumnConstant::ENDED_IN_DAYS, type="integer", example="90"),
 * )
 */
class CropLifeCycleRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            CropLifeCycleColumnConstant::CROP_ID => ['required', 'integer', 'exists:crops,id'],
            CropLifeCycleColumnConstant::CROP_STAGE_NAME => ['required', 'string', 'max:255'],
            CropLifeCycleColumnConstant::STARTED_IN_DAYS => ['required', 'integer'],
            CropLifeCycleColumnConstant::ENDED_IN_DAYS => ['required', 'integer'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $cropId = $this->input(CropLifeCycleColumnConstant::CROP_ID);

        $crop = Crop::findOrFail($cropId);

        $databaseTotalLifeSpan = CropLifeCycle::query()
            ->where('crop_id', $cropId)
            ->selectRaw('SUM(ended_in_days - started_in_days) as total_life_span_in_days')
            ->value('total_life_span_in_days') ?? 0;

        $currentEndedDays = $this->input(CropLifeCycleColumnConstant::ENDED_IN_DAYS);
        $currentStartedDays = $this->input(CropLifeCycleColumnConstant::STARTED_IN_DAYS);
        $inputTotalLifeSpan = ($currentEndedDays - $currentStartedDays);

        $totalLifeSpan = $databaseTotalLifeSpan + $inputTotalLifeSpan;

        if ($totalLifeSpan > $crop->life_span_in_days) {
            $validator->errors()->add(CropLifeCycleColumnConstant::ENDED_IN_DAYS, 'Total life span cannot be greater than sum of crop life span.');
        }
    }
}
