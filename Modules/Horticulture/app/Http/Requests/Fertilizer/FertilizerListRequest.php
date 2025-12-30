<?php

namespace Modules\Horticulture\Http\Requests\Fertilizer;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Horticulture\Models\Concerns\ColumnConstants\FertilizerColumnConstant;

class FertilizerListRequest extends FormRequest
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
                'nullable',
                'string',
            ],
            'status' => ['nullable', 'bool'],
        ];
    }
}
