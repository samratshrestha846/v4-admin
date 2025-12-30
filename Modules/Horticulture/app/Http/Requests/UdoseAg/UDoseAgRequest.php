<?php

namespace Modules\Horticulture\Http\Requests\UdoseAg;

use App\Constants\Status;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Modules\Customer\Models\Customer;
use Modules\Device\Constants\StockTypes;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceColumnConstant;
use Modules\Device\Models\Concerns\ColumnConstants\StockTypeColumnConstant;
use Modules\Device\Models\Device;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant;
use Modules\Horticulture\Models\UDoseAg;

/**
 * @OA\Schema (
 *      description="UDose Ag Request",
 *      title="UDose Ag Request",
 *      schema="UDoseAgRequest",
 *
 *      @OA\Xml(
 *          name="UDoseAgRequest"
 *      ),
 *
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant::DEVICE_ID, type="int", format="int64"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant::NAME, type="string", example="UDose 1"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant::SERIAL_NUMBER, type="string", format="7978978968"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant::STATUS, type="bool", example=true),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant::TRAILER_NO, type="string", example="098768767"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant::IS_ALARMED, type="bool", example="false"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant::IS_RUNNING, type="bool", format="true"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant::COMMUNICATED_AT, type="string", format="date"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant::CUSTOMER_ID, type="int", format="int64"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant::INSTALLED_AT, type="string", format="datetime"),
 * )
 */
class UDoseAgRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            UDoseAgColumnConstant::DEVICE_ID => [
                'nullable', 'numeric', Rule::unique(UDoseAg::class)->ignore($this->route('id')),
            ],
            UDoseAgColumnConstant::NAME => ['required'],
            UDoseAgColumnConstant::SERIAL_NUMBER => [
                'nullable', Rule::unique(UDoseAg::class)->ignore($this->route('id')),
            ],
            UDoseAgColumnConstant::STATUS => [
                'nullable', Rule::in([Status::ACTIVE, Status::INACTIVE, Status::TEST_SITE, Status::IDLE]),
            ],
            UDoseAgColumnConstant::TRAILER_NO => ['nullable'],
            UDoseAgColumnConstant::IS_ALARMED => [''],
            UDoseAgColumnConstant::IS_RUNNING => [''],
            UDoseAgColumnConstant::COMMUNICATED_AT => [''],
            UDoseAgColumnConstant::CUSTOMER_ID => ['required', 'numeric', Rule::exists(Customer::class, 'id')],
            UDoseAgColumnConstant::INSTALLED_AT => ['date_format:Y-m-d H:i:s'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $device = Device::query()
                ->where(DeviceColumnConstant::ID, $this->input(UDoseAgColumnConstant::DEVICE_ID))
                ->whereHas('stockType', function ($query) {
                    $query->whereIn(StockTypeColumnConstant::NAME, [
                        StockTypes::READY,
                        StockTypes::FACTORY_OUTGOING,
                    ]
                    );
                })->get();

            if ($this->route('id')) {
                $udoseAg = UDoseAg::query()->find($this->route('id'));
                if ($udoseAg?->device_id === $this->input(UDoseAgColumnConstant::DEVICE_ID)) {
                    return;
                }
            }

            if (! is_null($this->input(UDoseAgColumnConstant::DEVICE_ID)) && $device->count() === 0) {
                $validator->errors()
                    ->add(UDoseAgColumnConstant::DEVICE_ID, 'Invalid device information provided');
            }
        });
    }
}
