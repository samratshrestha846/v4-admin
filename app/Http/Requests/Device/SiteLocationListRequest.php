<?php

namespace App\Http\Requests\Device;

use App\Models\Concerns\ColumnConstants\SiteLocationColumnConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SiteLocationListRequest extends FormRequest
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
            SiteLocationColumnConstant::DEVICE_ID => ['nullable'],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d'],
            'site_id' => ['nullable', 'integer'],
            'sort_by' => ['nullable'],
            'action_type' => ['nullable', Rule::in([SiteLocationColumnConstant::ACTION_INSTALLED, SiteLocationColumnConstant::ACTION_REMOVED])],
        ];
    }
}
