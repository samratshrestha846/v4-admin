<?php

declare(strict_types=1);

namespace Modules\Device\Http\Requests\Device;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceStockColumnConstant;
use Modules\Device\Models\Concerns\ColumnConstants\StockTypeColumnConstant;
use Modules\Device\Models\Device;
use Modules\Device\Models\StockType;
use Modules\Device\Rules\IsDeviceInstalled;
use OpenApi\Attributes as OAA;

#[OAA\Schema(
    schema: 'DeviceStockRequest',
    title: 'Device Stock Request',
    description: 'Device Stock Request Model',
    properties: [
        new OAA\Property(property: DeviceStockColumnConstant::STOCK_TYPE_ID, type: 'int', format: 'int64', example: 1),
        new OAA\Property(property: DeviceStockColumnConstant::REMARKS, type: 'string', example: 'remarks'),
    ],
    xml: new OAA\Xml(name: 'DeviceStockRequest')
)]
class DeviceStockRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            DeviceStockColumnConstant::STOCK_TYPE_ID => [
                'filled', 'numeric', new IsDeviceInstalled,
                Rule::in(StockType::query()
                    ->pluck(StockTypeColumnConstant::ID)
                    ->toArray()
                ),
            ],
            DeviceStockColumnConstant::REMARKS => ['filled', 'max:191'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->route('id')) {
            $this->merge([
                DeviceStockColumnConstant::DEVICE_ID => Device::query()->findOrFail($this->route('id'))->id,
            ]);
        }
    }
}
