<?php

namespace Modules\Customer\Http\Requests\Customer;

use App\Constants\Status;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerColumnConstant;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceConfigurationColumnConstant;
use Modules\Device\Models\DeviceConfiguration;

class CustomerListRequest extends FormRequest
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
            CustomerColumnConstant::IS_ACTIVE => ['nullable', 'bool'],
            CustomerColumnConstant::SUBSCRIBED_PRODUCTS => [
                'nullable',
                'string',
                function ($attribute, $value, $fail) {
                    $subscribedProducts = json_decode($value, true);
                    if (! is_array($subscribedProducts)) {
                        $fail('The :attribute must be a valid JSON array string.');
                    }
                    if (! $this->isValidProducts($subscribedProducts)) {
                        $fail('One or more products in :attribute are invalid. Please check your input.');
                    }
                },
            ],
        ];
    }

    private function isValidProducts(array $subscribedProducts): bool
    {
        $validProducts = DeviceConfiguration::where(DeviceConfigurationColumnConstant::STATUS, Status::ACTIVE)->pluck('name')->all();

        return empty(array_diff($subscribedProducts, $validProducts));
    }
}
