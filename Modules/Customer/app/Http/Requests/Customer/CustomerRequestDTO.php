<?php

namespace Modules\Customer\Http\Requests\Customer;

use App\Concerns\DTO\RequestDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerColumnConstant;

class CustomerRequestDTO implements RequestDTO
{
    public string $businessName;

    public ?string $email = null;

    public ?string $phone = null;

    public ?array $subscribedProducts = [];

    public ?array $settings = [];

    public ?int $referredId = null;

    public ?bool $isActive = true;

    public ?string $tradingName = null;

    public ?string $abn = null;

    public function fromRequest(FormRequest|Request $request): CustomerRequestDTO
    {
        $this->businessName = (string) $request->input(CustomerColumnConstant::BUSINESS_NAME);
        $this->email = (string) $request->input(CustomerColumnConstant::EMAIL);
        $this->phone = (string) $request->input(CustomerColumnConstant::PHONE);
        $this->subscribedProducts = (array) $request->input(CustomerColumnConstant::SUBSCRIBED_PRODUCTS, []);
        $this->settings = (array) $request->input(CustomerColumnConstant::SETTINGS, []);
        $this->referredId = $request->input(CustomerColumnConstant::REFERRER_ID) ? (int) $request->input(CustomerColumnConstant::REFERRER_ID) : null;
        $this->isActive = (bool) $request->input(CustomerColumnConstant::IS_ACTIVE);
        $this->tradingName = $request->has(CustomerColumnConstant::TRADING_NAME) ? (string) $request->input(CustomerColumnConstant::TRADING_NAME) : null;
        $this->abn = $request->has(CustomerColumnConstant::ABN) ? (string) $request->input(CustomerColumnConstant::ABN) : null;

        return $this;
    }

    public function toArray(): array
    {
        return [
            CustomerColumnConstant::BUSINESS_NAME => $this->businessName,
            CustomerColumnConstant::EMAIL => $this->email,
            CustomerColumnConstant::PHONE => $this->phone,
            CustomerColumnConstant::SUBSCRIBED_PRODUCTS => $this->subscribedProducts,
            CustomerColumnConstant::SETTINGS => $this->settings,
            CustomerColumnConstant::REFERRER_ID => $this->referredId,
            CustomerColumnConstant::IS_ACTIVE => $this->isActive,
            CustomerColumnConstant::TRADING_NAME => $this->tradingName,
            CustomerColumnConstant::ABN => $this->abn,
        ];
    }
}
