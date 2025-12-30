<?php

namespace App\Http\Requests\LabReport;

use App\Constants\DBTables;
use App\Models\Concerns\ColumnConstants\LabReportColumnConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerColumnConstant;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerPropertyColumnConstant;
use Modules\Customer\Models\Customer;
use Modules\Customer\Models\CustomerProperty;

class LabReportBaseRequest extends FormRequest
{
    public function rules(): array
    {
        $id = $this->route('id');

        return [
            LabReportColumnConstant::SUMMARY => ['nullable', 'string'],
            LabReportColumnConstant::RECOMMENDATION => ['nullable', 'string'],
            'lab_sample_ids' => ['required', 'array'],
            LabReportColumnConstant::CUSTOMER_ID => ['nullable', 'integer', Rule::exists(Customer::class, CustomerColumnConstant::ID)],
            LabReportColumnConstant::CUSTOMER_PROPERTY_ID => ['nullable', 'integer', Rule::exists(CustomerProperty::class, CustomerPropertyColumnConstant::ID)],
            LabReportColumnConstant::NO_OF_SAMPLE_RECEIVED => ['required', 'integer'],
            LabReportColumnConstant::NO_OF_SAMPLE_ANALYSED => ['required', 'integer', 'lte:'.LabReportColumnConstant::NO_OF_SAMPLE_RECEIVED],
            LabReportColumnConstant::CUSTOMER_SNAPSHOT => ['nullable', 'array'],
            LabReportColumnConstant::CUSTOMER_SNAPSHOT.'.customer' => ['nullable', 'string', 'max:100'],
            LabReportColumnConstant::CUSTOMER_SNAPSHOT.'.name' => ['nullable', 'string', 'max:100'],
            LabReportColumnConstant::CUSTOMER_SNAPSHOT.'.phone_number' => ['nullable', 'string'],
            LabReportColumnConstant::CUSTOMER_SNAPSHOT.'.email' => ['nullable', 'email', 'max:100'],
            LabReportColumnConstant::JOB_REFERENCE => ['nullable', 'string', Rule::unique(DBTables::LAB_REPORTS, 'job_reference')->ignore($id)],
            LabReportColumnConstant::SETTINGS => ['nullable', 'array'],
            LabReportColumnConstant::SETTINGS.'.*' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            LabReportColumnConstant::CUSTOMER_SNAPSHOT.'.email.email' => 'The email must be a valid email address.',
            LabReportColumnConstant::NO_OF_SAMPLE_ANALYSED.'.lte' => 'The number of sample analysed must be less than or equal to the number of sample received.',
            LabReportColumnConstant::SETTINGS.'.*.boolean' => 'The value for :attribute must be true or false.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (! empty($this->lab_sample_ids)) {
            $this->merge([
                LabReportColumnConstant::NO_OF_SAMPLE_ANALYSED => count($this->lab_sample_ids),
            ]);
        }

        if ($this->request->has(LabReportColumnConstant::CUSTOMER_PROPERTY_ID)) {
            $customerPropertyId = $this->request->get(LabReportColumnConstant::CUSTOMER_PROPERTY_ID);
            /** @var CustomerProperty $customerProperty */
            $customerProperty = CustomerProperty::with('customer')->findOrFail($customerPropertyId);

            $customer = $customerProperty->customer()->first();

            $this->merge([
                LabReportColumnConstant::CUSTOMER_SNAPSHOT => [
                    'customer' => $customer->business_name,
                    'name' => $customerProperty->name,
                    'email' => (string) $customer->email,
                    'phone' => (string) $customer->phone,
                ],
                LabReportColumnConstant::CUSTOMER_PROPERTY_ID => $customerPropertyId,
                LabReportColumnConstant::CUSTOMER_ID => $customerProperty->customer_id,
            ]);
        }
    }
}
