<?php

namespace Modules\Horticulture\Http\Requests\Block;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Modules\Horticulture\Models\Block;
use Modules\Horticulture\Models\Concerns\ColumnConstants\BlockColumnConstant;
use Modules\Horticulture\Models\Paddock;
use Modules\Horticulture\Repositories\Block\BlockRepositoryInterface;

class BlockUpdateRequest extends FormRequest
{
    public ?Paddock $paddock = null;

    public ?Block $block = null;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            BlockColumnConstant::NAME => ['required', 'string',
                'max:255', Rule::unique(Block::class)->where('paddock_id', $this->input('paddock_id'))->ignore($this->route('id'))],
            BlockColumnConstant::AREA_IN_HECTARES => ['required', 'numeric'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if (is_numeric($this->route('id'))) {
            $this->block = app(BlockRepositoryInterface::class)->getById($this->route('id'));
            $this->paddock = $this->block->paddock;
            $this->merge([
                BlockColumnConstant::CUSTOMER_PROPERTY_ID => $this->block?->customer_property_id,
                BlockColumnConstant::PADDOCK_ID => $this->block?->paddock_id,
            ]);
        }
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($this->paddock && $this->paddock->area_in_hectare) {
                $blockAreaInHectare = $this->paddock?->blocks()->sum('area_in_hectares') - $this->block->area_in_hectares + $this->input('area_in_hectares');
                if ($blockAreaInHectare > $this->paddock->area_in_hectare) {
                    $validator->errors()->add(BlockColumnConstant::AREA_IN_HECTARES, 'Sum of associated blocks\'s area is exceeding the area of paddock');
                }
            }
        });
    }
}
