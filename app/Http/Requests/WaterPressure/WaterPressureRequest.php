<?php

namespace App\Http\Requests\WaterPressure;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Site\Models\Site;

/**
 * @WaterPressureRequest
 */
class WaterPressureRequest extends FormRequest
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
            'site_id' => ['required', Rule::in(Site::pluck('id'))],
            'pressure' => ['required'],
        ];
    }
}
