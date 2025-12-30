<?php

namespace Modules\Horticulture\Http\Requests\SubBlock;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Modules\Horticulture\Models\Block;
use Modules\Horticulture\Models\Concerns\ColumnConstants\SubBlockColumnConstant;
use Modules\Horticulture\Models\SubBlock;
use Modules\Horticulture\Repositories\Block\BlockRepositoryInterface;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema (
 *      description="SubBlock Request",
 *      title="SubBlock Request",
 *      schema="SubBlockRequest",
 *
 *      @OA\Xml(
 *          name="SubBlockRequest"
 *      ),
 *
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\SubBlockColumnConstant::NAME, type="string", example="Block 1"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\SubBlockColumnConstant::AREA_IN_HECTARES, type="float", example="2.5"),
 * )
 */
class SubBlockRequest extends FormRequest
{
    public ?Block $block = null;

    public function rules(): array
    {
        return [
            SubBlockColumnConstant::NAME => ['required', 'string', 'max:255', Rule::unique(SubBlock::class)->where('block_id', $this->input('block_id'))],
            SubBlockColumnConstant::AREA_IN_HECTARES => ['required', 'numeric'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($this->block && $this->block->area_in_hectares) {
                $subBlockAreaInHectare = $this->block?->subBlocks()->sum('area_in_hectares') + $this->input('area_in_hectares');

                if ($subBlockAreaInHectare > $this->block->area_in_hectares) {
                    $validator->errors()->add(SubBlockColumnConstant::AREA_IN_HECTARES, 'Sum of associated sub-blocks\'s area is exceeding the area of belonging block');
                }
            }
        });
    }

    protected function prepareForValidation(): void
    {
        if (is_numeric($this->route('id'))) {
            $this->block = app(BlockRepositoryInterface::class)->getById($this->route('id'));
            $this->merge([
                SubBlockColumnConstant::CUSTOMER_PROPERTY_ID => $this->block?->customer_property_id,
                SubBlockColumnConstant::BLOCK_ID => $this->block?->id,
            ]);
        }
    }
}
