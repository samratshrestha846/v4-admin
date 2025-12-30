<?php

namespace Modules\Horticulture\Http\Requests\SubBlock;

use App\Concerns\DTO\RequestDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Modules\Horticulture\Models\Concerns\ColumnConstants\SubBlockColumnConstant;

class SubBlockRequestDTO implements RequestDTO
{
    private ?string $name;

    private ?float $areaInHectares;

    private ?int $blockId;

    private ?int $customerPropertyId;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->name = $request->input(SubBlockColumnConstant::NAME);
        $this->areaInHectares = $request->input(SubBlockColumnConstant::AREA_IN_HECTARES);
        $this->blockId = $request->input(SubBlockColumnConstant::BLOCK_ID);
        $this->customerPropertyId = (int) $request->input(SubBlockColumnConstant::CUSTOMER_PROPERTY_ID) ? $request->input(SubBlockColumnConstant::CUSTOMER_PROPERTY_ID) : null;

        return $this;
    }

    public function toArray(): array
    {
        return [
            SubBlockColumnConstant::NAME => $this->name,
            SubBlockColumnConstant::AREA_IN_HECTARES => $this->areaInHectares,
            SubBlockColumnConstant::BLOCK_ID => $this->blockId,
            SubBlockColumnConstant::CUSTOMER_PROPERTY_ID => $this->customerPropertyId,
        ];
    }
}
