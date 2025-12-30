<?php

namespace Modules\Customer\Http\Requests\CustomerProperty;

use Illuminate\Foundation\Http\FormRequest;

class CustomerPropertySettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'settings.*.key' => ['required', 'max:255'],
            'settings.*.value' => ['required', 'max:255'],
        ];
    }
}
