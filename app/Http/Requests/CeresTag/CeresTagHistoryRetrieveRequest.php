<?php

namespace App\Http\Requests\CeresTag;

use App\Models\CeresTag\CeresTagDetail;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CeresTagHistoryRetrieveRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation() {}

    public function rules(): array
    {
        return [
            'esn' => ['required', 'numeric', Rule::exists(CeresTagDetail::class, 'esn')],
        ];
    }
}
