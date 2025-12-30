<?php

namespace Modules\Horticulture\Http\Requests\UDoseAgSessionCommand;

use App\Concerns\DTO\RequestDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UdoseAgSessionCommandColumnConstant;

class UDoseAgSessionCommandRequestDTO implements RequestDTO
{
    public ?int $udoseAgId = null;

    public ?string $type = null;

    public ?array $sessionCommandParameters = null;

    public ?int $customerPropertyId = null;

    public ?int $paddockId = null;

    public ?int $subBlockId = null;

    public ?int $blockId = null;

    public ?int $fertilizerId = null;

    public ?int $commanderId = null;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->udoseAgId = $request->input(UdoseAgSessionCommandColumnConstant::UDOSE_AG_ID);
        $this->sessionCommandParameters = $request->input(UdoseAgSessionCommandColumnConstant::COMMAND_PARAMETERS);
        $this->type = $request->input(UdoseAgSessionCommandColumnConstant::TYPE);
        $this->customerPropertyId = $request->input(UdoseAgSessionCommandColumnConstant::CUSTOMER_PROPERTY_ID);
        $this->paddockId = $request->input(UdoseAgSessionCommandColumnConstant::PADDOCK_ID);
        $this->subBlockId = $request->input(UdoseAgSessionCommandColumnConstant::SUB_BLOCK_ID);
        $this->blockId = $request->input(UdoseAgSessionCommandColumnConstant::BLOCK_ID);
        $this->fertilizerId = $request->input(UdoseAgSessionCommandColumnConstant::FERTILIZER_ID);
        $this->commanderId = auth()->id();

        return $this;
    }

    public function toArray(): array
    {
        return [
            UdoseAgSessionCommandColumnConstant::UDOSE_AG_ID => $this->udoseAgId,
            UdoseAgSessionCommandColumnConstant::COMMAND_PARAMETERS => $this->sessionCommandParameters,
            UdoseAgSessionCommandColumnConstant::TYPE => $this->type,
            UdoseAgSessionCommandColumnConstant::CUSTOMER_PROPERTY_ID => $this->customerPropertyId,
            UdoseAgSessionCommandColumnConstant::PADDOCK_ID => $this->paddockId,
            UdoseAgSessionCommandColumnConstant::SUB_BLOCK_ID => $this->subBlockId,
            UdoseAgSessionCommandColumnConstant::BLOCK_ID => $this->blockId,
            UdoseAgSessionCommandColumnConstant::FERTILIZER_ID => $this->fertilizerId,
            UdoseAgSessionCommandColumnConstant::COMMANDER_ID => $this->commanderId,
        ];
    }
}
