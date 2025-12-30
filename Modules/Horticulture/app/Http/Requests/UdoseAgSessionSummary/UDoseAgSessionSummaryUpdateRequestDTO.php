<?php

namespace Modules\Horticulture\Http\Requests\UdoseAgSessionSummary;

use App\Concerns\DTO\RequestDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UdoseAgSessionSummaryColumnConstant;

class UDoseAgSessionSummaryUpdateRequestDTO implements RequestDTO
{
    private ?int $fertilizerId = null;

    private ?int $customerPropertyId = null;

    private ?int $paddockId = null;

    private ?int $blockId = null;

    private ?int $subBlockId = null;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->fertilizerId = $request->has(UdoseAgSessionSummaryColumnConstant::FERTILIZER_ID)
            ? $request->input(UdoseAgSessionSummaryColumnConstant::FERTILIZER_ID)
            : null;
        $this->customerPropertyId = $request->has(UdoseAgSessionSummaryColumnConstant::CUSTOMER_PROPERTY_ID)
            ? $request->input(UdoseAgSessionSummaryColumnConstant::CUSTOMER_PROPERTY_ID)
            : null;
        $this->paddockId = $request->has(UdoseAgSessionSummaryColumnConstant::PADDOCK_ID)
            ? (int) $request->input(UdoseAgSessionSummaryColumnConstant::PADDOCK_ID)
            : null;
        $this->blockId = $request->has(UdoseAgSessionSummaryColumnConstant::BLOCK_ID)
            ? (int) $request->input(UdoseAgSessionSummaryColumnConstant::BLOCK_ID)
            : null;
        $this->subBlockId = $request->has(UdoseAgSessionSummaryColumnConstant::SUB_BLOCK_ID)
            ? (int) $request->input(UdoseAgSessionSummaryColumnConstant::SUB_BLOCK_ID)
            : null;

        return $this;
    }

    public function toArray(): array
    {
        return [
            UdoseAgSessionSummaryColumnConstant::FERTILIZER_ID => $this->fertilizerId,
            UdoseAgSessionSummaryColumnConstant::CUSTOMER_PROPERTY_ID => $this->customerPropertyId,
            UdoseAgSessionSummaryColumnConstant::PADDOCK_ID => $this->paddockId,
            UdoseAgSessionSummaryColumnConstant::BLOCK_ID => $this->blockId,
            UdoseAgSessionSummaryColumnConstant::SUB_BLOCK_ID => $this->subBlockId,
        ];
    }
}
