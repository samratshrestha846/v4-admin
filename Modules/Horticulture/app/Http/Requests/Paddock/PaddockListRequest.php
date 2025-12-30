<?php

namespace Modules\Horticulture\Http\Requests\Paddock;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Horticulture\Models\Concerns\ColumnConstants\PaddockColumnConstant;

class PaddockListRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'search' => [''],
            PaddockColumnConstant::CUSTOMER_ID => ['nullable', 'integer'],
            PaddockColumnConstant::CUSTOMER_PROPERTY_ID => ['nullable', 'integer'],
        ];
    }
}
