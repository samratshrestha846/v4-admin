<?php

namespace App\Http\Requests\TwentyFourHourly;

use Illuminate\Foundation\Http\FormRequest;

class RainFallRequest extends FormRequest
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
            'as_of_date_from' => ['required', 'date_format:Y-m-d'],
            'as_of_date_to' => ['required', 'date_format:Y-m-d'],
        ];
    }
}
