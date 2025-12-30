<?php

namespace Modules\Setting\Http\Requests\NetValue;

use Illuminate\Foundation\Http\FormRequest;

class NetValueCreationRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'dosing_rate' => ['required', 'integer'],
            'water_consumption_per_day' => ['required', 'integer'],
            'supplement_id' => ['required', 'integer'],
            'price_per_litre' => ['required', 'numeric'],
            'days_of_supplementing' => ['required', 'integer'],
            'livestock_head_count' => ['required', 'integer'],
            'cattle_price_per_kg' => ['required', 'numeric'],
            'increase_in_average_daily_gain_in_gm' => ['required_without:fertility_rate_increase_percentage', 'nullable', 'integer'],
            'fertility_rate_increase_percentage' => ['required_without:increase_in_average_daily_gain_in_gm', 'nullable', 'integer'],
            'price_per_cattle' => ['nullable', 'numeric'],
        ];
    }
}
