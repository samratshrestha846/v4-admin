<?php

namespace Modules\Horticulture\Http\Requests\SubBlock;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Modules\Horticulture\Models\Concerns\ColumnConstants\BlockColumnConstant;
use Modules\Horticulture\Models\Concerns\ColumnConstants\SubBlockColumnConstant;
use Modules\Horticulture\Models\SubBlock;
use Modules\Horticulture\Repositories\SubBlock\SubBlockRepositoryInterface;

class SubBlockUpdateRequest extends FormRequest
{
    public ?SubBlock $subBlock = null;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            BlockColumnConstant::NAME => ['required', 'string',
                'max:255', Rule::unique(SubBlock::class)->where('block_id', $this->input('block_id'))->ignore($this->route('id'))],
            BlockColumnConstant::AREA_IN_HECTARES => ['required', 'numeric'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if (is_numeric($this->route('id'))) {
            $this->subBlock = app(SubBlockRepositoryInterface::class)->getById($this->route('id'));
            $this->merge([
                SubBlockColumnConstant::CUSTOMER_PROPERTY_ID => $this->subBlock?->customer_property_id,
                SubBlockColumnConstant::BLOCK_ID => $this->subBlock?->block_id,
            ]);
        }
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $block = $this->subBlock?->block;
            if ($block && $block->area_in_hectares) {
                $subBlockAreaInHectare = $block?->subBlocks()->sum('area_in_hectares') - $this->subBlock->area_in_hectares + $this->input('area_in_hectares');

                if ($subBlockAreaInHectare > $block->area_in_hectares) {
                    $validator->errors()->add(SubBlockColumnConstant::AREA_IN_HECTARES, 'Sum of associated sub-blocks\'s area is exceeding the area of belonging block');
                }
            }
        });
    }
}
