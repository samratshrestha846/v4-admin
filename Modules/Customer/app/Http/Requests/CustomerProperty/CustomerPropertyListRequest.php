<?php

namespace Modules\Customer\Http\Requests\CustomerProperty;

use App\Constants\Status;
use App\Models\Region;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerColumnConstant;
use Modules\Customer\Models\Customer;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceConfigurationColumnConstant;
use Modules\Device\Models\DeviceConfiguration;

class CustomerPropertyListRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'page_size' => ['nullable', 'integer'],
            'search' => ['nullable', 'string'],
            'sort' => ['nullable', 'string'],
            'direction' => ['nullable', 'string', 'in:asc,desc'],
            'customer_id' => ['nullable', 'integer', Rule::exists(Customer::class, CustomerColumnConstant::ID)],
            'is_active' => ['nullable', 'boolean'],
            'region_id' => ['nullable', 'integer', Rule::exists(Region::class, 'id')],
            'subscribed_products' => [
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
        $validProducts = DeviceConfiguration::query()
            ->where(DeviceConfigurationColumnConstant::STATUS, Status::ACTIVE)
            ->pluck(DeviceConfigurationColumnConstant::NAME)
            ->all();

        return empty(array_diff($subscribedProducts, $validProducts));
    }
}
