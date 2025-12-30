<?php

namespace Modules\Setting\Http\Requests\CeresTag;

use Illuminate\Foundation\Http\FormRequest;

class GrantAccessRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'grant_id' => ['required', 'string'],
        ];
    }
}
