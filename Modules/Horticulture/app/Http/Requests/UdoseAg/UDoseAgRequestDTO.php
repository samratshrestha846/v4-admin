<?php

namespace Modules\Horticulture\Http\Requests\UdoseAg;

use App\Concerns\DTO\RequestDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant;

class UDoseAgRequestDTO implements RequestDTO
{
    private ?int $deviceId;

    private ?string $name;

    private ?string $serialNumber;

    private ?int $status;

    private ?string $trailerNo;

    private ?bool $isAlarmed;

    private ?bool $isRunning;

    private ?int $customerId;

    private ?string $communicatedAt;

    private ?string $installedAt;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->deviceId = $request->input(UDoseAgColumnConstant::DEVICE_ID);
        $this->name = $request->input(UDoseAgColumnConstant::NAME);
        $this->serialNumber = $request->input(UDoseAgColumnConstant::SERIAL_NUMBER);
        $this->status = $request->input(UDoseAgColumnConstant::STATUS);
        $this->trailerNo = $request->input(UDoseAgColumnConstant::TRAILER_NO);
        $this->isAlarmed = $request->input(UDoseAgColumnConstant::IS_ALARMED, false);
        $this->isRunning = $request->input(UDoseAgColumnConstant::IS_RUNNING, true);
        $this->communicatedAt = $request->input(UDoseAgColumnConstant::COMMUNICATED_AT);
        $this->customerId = $request->input(UDoseAgColumnConstant::CUSTOMER_ID);
        $this->installedAt = $request->input(UDoseAgColumnConstant::INSTALLED_AT);

        return $this;
    }

    public function toArray(): array
    {
        return [
            UDoseAgColumnConstant::DEVICE_ID => $this->deviceId,
            UDoseAgColumnConstant::NAME => $this->name,
            UDoseAgColumnConstant::SERIAL_NUMBER => $this->serialNumber,
            UDoseAgColumnConstant::STATUS => $this->status,
            UDoseAgColumnConstant::TRAILER_NO => $this->trailerNo,
            UDoseAgColumnConstant::IS_ALARMED => $this->isAlarmed,
            UDoseAgColumnConstant::IS_RUNNING => $this->isRunning,
            UDoseAgColumnConstant::COMMUNICATED_AT => $this->communicatedAt,
            UDoseAgColumnConstant::CUSTOMER_ID => $this->customerId,
            UDoseAgColumnConstant::INSTALLED_AT => $this->installedAt,
        ];
    }
}
