<?php

namespace Modules\Customer\Http\Requests\CustomerProperty;

use App\Concerns\DTO\RequestDTO;
use App\Constants\Status;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerPropertyColumnConstant;

class CustomerPropertyRequestDTO implements RequestDTO
{
    public string $name;

    public int $regionId;

    public ?int $customerId;

    public ?array $settings;

    public int $identifier;

    public bool $isActive;

    public ?string $reason;

    public function fromRequest(FormRequest|Request $request): CustomerPropertyRequestDTO
    {
        $this->name = $request->input(CustomerPropertyColumnConstant::NAME);
        $this->regionId = (int) $request->input(CustomerPropertyColumnConstant::REGION_ID);
        $this->customerId = $request->input(CustomerPropertyColumnConstant::CUSTOMER_ID) ? (int) $request->input(CustomerPropertyColumnConstant::CUSTOMER_ID) : null;
        $this->settings = $request->input(CustomerPropertyColumnConstant::SETTINGS);
        $this->isActive = $request->input(CustomerPropertyColumnConstant::IS_ACTIVE, Status::ACTIVE);
        $this->reason = $request->input(CustomerPropertyColumnConstant::REASON);

        return $this;
    }

    public function toArray(): array
    {
        return [
            CustomerPropertyColumnConstant::NAME => $this->name,
            CustomerPropertyColumnConstant::REGION_ID => $this->regionId,
            CustomerPropertyColumnConstant::CUSTOMER_ID => $this->customerId,
            CustomerPropertyColumnConstant::SETTINGS => $this->settings,
            CustomerPropertyColumnConstant::IS_ACTIVE => $this->isActive,
            CustomerPropertyColumnConstant::REASON => $this->reason,
        ];
    }

    public function setSettings(?array $setting): void
    {
        $this->settings = $setting;
    }
}
