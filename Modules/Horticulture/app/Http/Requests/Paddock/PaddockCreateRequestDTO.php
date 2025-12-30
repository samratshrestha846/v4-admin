<?php

namespace Modules\Horticulture\Http\Requests\Paddock;

use App\Concerns\DTO\RequestDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Modules\Horticulture\Models\Concerns\ColumnConstants\PaddockColumnConstant;

class PaddockCreateRequestDTO implements RequestDTO
{
    public string $name;

    public int $customerId;

    public int $customerPropertyId;

    public ?float $areaInHectare;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->name = (string) $request->input(PaddockColumnConstant::NAME);
        $this->areaInHectare = (float) $request->input(PaddockColumnConstant::AREA_IN_HECTARE);
        $this->customerPropertyId = $request->input(PaddockColumnConstant::CUSTOMER_PROPERTY_ID) ? (int) $request->input(PaddockColumnConstant::CUSTOMER_PROPERTY_ID) : null;
        $this->customerId = $request->input(PaddockColumnConstant::CUSTOMER_ID) ? (int) $request->input(PaddockColumnConstant::CUSTOMER_ID) : null;

        return $this;
    }

    public function toArray(): array
    {
        return [
            PaddockColumnConstant::NAME => $this->name,
            PaddockColumnConstant::AREA_IN_HECTARE => $this->areaInHectare,
            PaddockColumnConstant::CUSTOMER_PROPERTY_ID => $this->customerPropertyId,
            PaddockColumnConstant::CUSTOMER_ID => $this->customerId,
        ];
    }
}
