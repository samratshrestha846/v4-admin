<?php

namespace Modules\Horticulture\Http\Requests\Block;

use App\Concerns\DTO\RequestDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Modules\Horticulture\Models\Concerns\ColumnConstants\BlockColumnConstant;

class BlockRequestDTO implements RequestDTO
{
    private ?string $name;

    private ?float $areaInHectares;

    private ?int $paddockId;

    private ?int $customerPropertyId;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->name = $request->input(BlockColumnConstant::NAME);
        $this->areaInHectares = $request->input(BlockColumnConstant::AREA_IN_HECTARES);
        $this->paddockId = $request->input(BlockColumnConstant::PADDOCK_ID);
        $this->customerPropertyId = $request->input(BlockColumnConstant::CUSTOMER_PROPERTY_ID) ? (int) $request->input(BlockColumnConstant::CUSTOMER_PROPERTY_ID) : null;

        return $this;
    }

    public function toArray(): array
    {
        return [
            BlockColumnConstant::NAME => $this->name,
            BlockColumnConstant::AREA_IN_HECTARES => $this->areaInHectares,
            BlockColumnConstant::PADDOCK_ID => $this->paddockId,
            BlockColumnConstant::CUSTOMER_PROPERTY_ID => $this->customerPropertyId,
        ];
    }
}
