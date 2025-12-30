<?php

declare(strict_types=1);

namespace Modules\Device\Http\Requests\Device;

use App\Concerns\DTO\RequestDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceColumnConstant;

class DeviceRequestDTO implements RequestDTO
{
    public int $deviceConfigurationId;

    public ?string $gatewayModemNumber;

    public ?string $telemetry;

    public ?string $extras;

    public ?string $latitude;

    public ?string $longitude;

    public ?string $locationUpdatedAt;

    public bool $isRefurbished;

    public bool $hasTelemetry;

    public bool $hasFlowMeter;

    public ?string $variant;

    public function fromRequest(Request|FormRequest $request): self
    {
        $this->deviceConfigurationId = $request->input(DeviceColumnConstant::DEVICE_CONFIGURATION_ID);
        $this->gatewayModemNumber = $request->input(DeviceColumnConstant::GATEWAY_MODEM_NUMBER);
        $this->telemetry = $request->input(DeviceColumnConstant::TELEMETRY);
        $this->extras = $request->input(DeviceColumnConstant::EXTRAS);
        $this->latitude = $request->input(DeviceColumnConstant::LATITUDE);
        $this->longitude = $request->input(DeviceColumnConstant::LONGITUDE);
        $this->locationUpdatedAt = $request->input(DeviceColumnConstant::LOCATION_UPDATED_AT);
        $this->isRefurbished = $request->input(DeviceColumnConstant::IS_REFURBISHED);
        $this->hasTelemetry = $request->input(DeviceColumnConstant::HAS_TELEMETRY);
        $this->hasFlowMeter = $request->input(DeviceColumnConstant::HAS_FLOW_METER);
        $this->variant = $request->input(DeviceColumnConstant::VARIANT);

        return $this;
    }

    public function toArray(): array
    {
        $data =
            [
                DeviceColumnConstant::DEVICE_CONFIGURATION_ID => $this->deviceConfigurationId,
                DeviceColumnConstant::GATEWAY_MODEM_NUMBER => $this->gatewayModemNumber,
                DeviceColumnConstant::TELEMETRY => $this->telemetry,
                DeviceColumnConstant::EXTRAS => $this->extras,
                DeviceColumnConstant::VARIANT => $this->variant,
                DeviceColumnConstant::IS_REFURBISHED => $this->isRefurbished,
                DeviceColumnConstant::HAS_TELEMETRY => $this->hasTelemetry,
                DeviceColumnConstant::HAS_FLOW_METER => $this->hasFlowMeter,
            ];

        if ($this->latitude) {
            $data[DeviceColumnConstant::LATITUDE] = $this->latitude;
        }
        if ($this->longitude) {
            $data[DeviceColumnConstant::LONGITUDE] = $this->longitude;
        }
        if ($this->locationUpdatedAt) {
            $data[DeviceColumnConstant::LOCATION_UPDATED_AT] = $this->locationUpdatedAt;
        }

        return $data;
    }
}
