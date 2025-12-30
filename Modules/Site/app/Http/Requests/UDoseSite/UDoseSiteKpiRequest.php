<?php

declare(strict_types=1);

namespace Modules\Site\Http\Requests\UDoseSite;

use Illuminate\Foundation\Http\FormRequest;

class UDoseSiteKpiRequest extends FormRequest
{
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
            'as_of_date_to' => ['required', 'date_format:Y-m-d', 'gte:as_of_date_from'],
        ];
    }
}
