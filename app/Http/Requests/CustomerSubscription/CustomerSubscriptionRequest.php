<?php

namespace App\Http\Requests\CustomerSubscription;

use App\Models\Supplement;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Customer\Models\CustomerProperty;

/**
 * @CustomerSubscriptionRequest
 */
class CustomerSubscriptionRequest extends FormRequest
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
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'customer_property_id' => ['required', Rule::in(CustomerProperty::pluck('id'))],
            'prices' => 'array',
            'prices.*.supplement_id' => ['required', Rule::in(Supplement::pluck('id'))],
            'prices.*.cost_per_ltr' => ['required'],
        ];
    }
}
