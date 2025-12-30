<?php

declare(strict_types=1);

namespace Modules\Device\Http\Requests\Device;

use App\Concerns\DTO\RequestDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceStockColumnConstant;

class DeviceStockRequestDTO implements RequestDTO
{
    public ?int $deviceId;

    public ?int $stockTypeId;

    public ?string $stockTypeName;

    public ?string $remarks;

    public ?object $statusUpdatedBy;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->deviceId = $request->input(DeviceStockColumnConstant::DEVICE_ID);
        $this->stockTypeId = $request->input(DeviceStockColumnConstant::STOCK_TYPE_ID);
        $this->stockTypeName = $request->input(DeviceStockColumnConstant::STOCK_TYPE_NAME);
        $this->remarks = $request->input(DeviceStockColumnConstant::REMARKS);
        $this->statusUpdatedBy = $request->input(DeviceStockColumnConstant::STATUS_UPDATED_BY);

        return $this;
    }

    public function toArray(): array
    {
        return [
            DeviceStockColumnConstant::DEVICE_ID => $this->deviceId,
            DeviceStockColumnConstant::STOCK_TYPE_ID => $this->stockTypeId,
            DeviceStockColumnConstant::STOCK_TYPE_NAME => $this->stockTypeName,
            DeviceStockColumnConstant::REMARKS => $this->remarks,
            DeviceStockColumnConstant::STATUS_UPDATED_BY => $this->statusUpdatedBy,
        ];
    }
}
