<?php

namespace App\Http\Requests\CeresTag;

use App\Models\CeresTag\CeresTagDetail;
use App\Models\Concerns\ColumnConstants\CeresTag\CeresTagColumnConstant;
use App\Repositories\CeresTag\CeresTagRepositoryInterface;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class CeresTagAnimalUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            CeresTagColumnConstant::LAST_ANIMAL_UPDATED_AT => ['required', 'date_format:Y-m-d H:i:s', 'before:tomorrow'],
            CeresTagColumnConstant::LAST_ANIMAL_TAKEN_OFF_AT => ['required', 'date_format:Y-m-d H:i:s', 'before:'.CeresTagColumnConstant::LAST_ANIMAL_UPDATED_AT],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        /** @var CeresTagDetail $ceresTagDetail */
        $ceresTagDetail = app(CeresTagRepositoryInterface::class)->getById($this->route('ceres_tag_id'));
        $validator->after(function (Validator $validator) use ($ceresTagDetail) {
            if ($ceresTagDetail->brand !== 'CeresRanch') {
                $validator->errors()->add(CeresTagColumnConstant::LAST_ANIMAL_UPDATED_AT, 'Ony Ceres Ranch brand has been allowed to have such operation.');
            }
        });
    }
}
