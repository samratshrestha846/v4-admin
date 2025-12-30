<?php

namespace Modules\Horticulture\Http\Requests\Crop;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Horticulture\Models\Concerns\ColumnConstants\CropColumnConstant;
use OpenApi\Annotations as OA;

/**
 * @CropRequest
 *
 * @OA\Schema (
 *      description="Crop Request",
 *      title="Crop Request",
 *      schema="CropRequest",
 *
 *     @OA\Xml (
 *          name="CropRequest"
 *     ),
 *
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\CropColumnConstant::NAME, type="string", example="Potato"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\CropColumnConstant::LIFE_SPAN_IN_DAYS, type="integer", example="90"),
 * )
 */
class CropRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            CropColumnConstant::NAME => ['required', 'string', 'max:100'],
            CropColumnConstant::LIFE_SPAN_IN_DAYS => ['required', 'integer'],
        ];
    }
}
