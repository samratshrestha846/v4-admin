<?php

namespace Modules\Horticulture\Http\Requests\Block;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Modules\Horticulture\Models\Block;
use Modules\Horticulture\Models\Concerns\ColumnConstants\BlockColumnConstant;
use Modules\Horticulture\Models\Paddock;
use Modules\Horticulture\Repositories\Paddock\PaddockRepositoryInterface;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema (
 *      description="Block Request",
 *      title="Block Request",
 *      schema="BlockRequest",
 *
 *      @OA\Xml(
 *          name="BlockRequest"
 *      ),
 *
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\BlockColumnConstant::NAME, type="string", example="Block 1"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\BlockColumnConstant::AREA_IN_HECTARES, type="float", example="2.5"),
 * )
 */
class BlockRequest extends FormRequest
{
    public ?Paddock $paddock;

    public function rules(): array
    {
        return [
            BlockColumnConstant::NAME => ['required', 'string', 'max:255', Rule::unique(Block::class)->where('paddock_id', $this->input('paddock_id'))],
            BlockColumnConstant::AREA_IN_HECTARES => ['required', 'numeric'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($this->paddock && $this->paddock->area_in_hectare) {
                $blockAreaInHectare = $this->paddock?->blocks()->sum('area_in_hectares') + $this->input('area_in_hectares');
                if ($blockAreaInHectare > $this->paddock->area_in_hectare) {
                    $validator->errors()->add(BlockColumnConstant::AREA_IN_HECTARES, 'Sum of associated blocks\'s area is exceeding the area of belonging paddock');
                }
            }
        });
    }

    protected function prepareForValidation(): void
    {
        if (is_numeric($this->route('id'))) {
            $this->paddock = app(PaddockRepositoryInterface::class)->getById($this->route('id'));
            $this->merge([
                BlockColumnConstant::CUSTOMER_PROPERTY_ID => $this->paddock?->customer_property_id,
                BlockColumnConstant::PADDOCK_ID => $this->paddock?->id,
            ]);
        }
    }
}
