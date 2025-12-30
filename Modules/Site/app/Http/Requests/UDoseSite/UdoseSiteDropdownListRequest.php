<?php

namespace Modules\Site\Http\Requests\UDoseSite;

use App\Constants\Status;
use App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Customer\Models\CustomerProperty;
use Modules\Site\Models\Site;

class UdoseSiteDropdownListRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            SiteColumnConstant::CUSTOMER_PROPERTY_ID => ['integer', Rule::exists(CustomerProperty::class, 'id')],
            SiteColumnConstant::STATUS => ['nullable', 'array'],
            SiteColumnConstant::STATUS.'.*' => ['integer', Rule::in(Status::ACTIVE, Status::INACTIVE, Status::IDLE, Status::TEST_SITE)],
            'is_device_installed' => ['nullable', 'boolean'],
            'site_id' => ['nullable', Rule::exists(Site::class, SiteColumnConstant::ID)],
        ];
    }

    public function toDto(): UdoseSiteDropdownListDTO
    {
        return new UdoseSiteDropdownListDTO(
            customerPropertyId: $this->has(SiteColumnConstant::CUSTOMER_PROPERTY_ID)
                ? (int) $this->input(SiteColumnConstant::CUSTOMER_PROPERTY_ID)
                : null,
            status: $this->has(SiteColumnConstant::STATUS)
                ? (array) $this->input(SiteColumnConstant::STATUS)
                : null,
            isDeviceInstalled: $this->input('is_device_installed', null),
            siteId: $this->input('site_id', null),
        );
    }

    public function messages(): array
    {
        return [
            SiteColumnConstant::STATUS.'.*.in' => 'Each selected status must be one of the allowed values: Active, Inactive, Idle, or Test Site.',
        ];
    }
}
