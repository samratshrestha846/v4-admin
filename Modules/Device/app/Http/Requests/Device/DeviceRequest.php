<?php

declare(strict_types=1);

namespace Modules\Device\Http\Requests\Device;

use App\Constants\TagTypes;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Device\Enums\TelemetryType;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceColumnConstant;
use Modules\Device\Models\Device;
use Modules\Device\Models\DeviceConfiguration;
use OpenApi\Attributes as OAA;
use Spatie\Tags\Tag;

#[OAA\Schema(
    schema: 'DeviceRequest',
    title: 'Device Request',
    description: 'Device Request Model',
    properties: [
        new OAA\Property(
            property: DeviceColumnConstant::DEVICE_CONFIGURATION_ID,
            type: 'int',
            format: 'int64',
            example: 1
        ),
        new OAA\Property(
            property: DeviceColumnConstant::VARIANT,
            type: 'string',
            format: 'string',
            example: 'udose-mini'
        ),
        new OAA\Property(
            property: DeviceColumnConstant::IS_REFURBISHED,
            type: 'boolean',
            example: 'true'
        ),
        new OAA\Property(
            property: DeviceColumnConstant::HAS_FLOW_METER,
            type: 'boolean',
            example: 'true'
        ),
        new OAA\Property(
            property: DeviceColumnConstant::HAS_TELEMETRY,
            type: 'boolean',
            example: 'true'
        ),
        new OAA\Property(
            property: DeviceColumnConstant::GATEWAY_MODEM_NUMBER,
            type: 'string',
            example: '123456789'
        ),
        new OAA\Property(
            property: DeviceColumnConstant::TELEMETRY,
            type: 'string',
            example: 'orbcomm'
        ),
        new OAA\Property(
            property: DeviceColumnConstant::EXTRAS,
            type: 'string',
            example: ''
        ),
        new OAA\Property(
            property: 'tag_ids',
            type: 'string',
            example: '[1, 2, 3]'
        ),
    ],
    xml: new OAA\Xml(name: 'DeviceRequest')
)]
class DeviceRequest extends FormRequest
{
    public function prepareForValidation(): void
    {
        if ($this->route('id')) {
            $this->merge(['id' => Device::query()->findOrFail($this->route('id'))->id]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            DeviceColumnConstant::DEVICE_CONFIGURATION_ID => [
                'required',
                'numeric',
                Rule::in(DeviceConfiguration::query()->pluck('id')->toArray()),
            ],
            DeviceColumnConstant::GATEWAY_MODEM_NUMBER => [
                'nullable',
                'max:100',
                Rule::unique(Device::class)->ignore($this->route('id')),
            ],
            DeviceColumnConstant::TELEMETRY => [
                'nullable',
                Rule::in((TelemetryType::values())->toArray()),
            ],
            DeviceColumnConstant::EXTRAS => [
                'nullable',
            ],
            DeviceColumnConstant::HAS_FLOW_METER => [
                'required',
                'boolean',
            ],
            DeviceColumnConstant::HAS_TELEMETRY => [
                'required',
                'boolean',
            ],
            DeviceColumnConstant::IS_REFURBISHED => [
                'required',
                'boolean',
            ],
            DeviceColumnConstant::VARIANT => [
                'nullable',
                'string',
            ],
            'tag_ids' => [
                function ($attribute, $value, $fail) {
                    $tagIds = json_decode($value, true);

                    if (! is_array($tagIds)) {
                        $fail($attribute.' is not a valid JSON array.');

                        return;
                    }

                    if (! $this->isValidTagIds($tagIds)) {
                        $fail($attribute.' contains invalid tag.');

                        return;
                    }
                },
            ],
        ];
    }

    protected function isValidTagIds(array $tagIds): bool
    {
        $validTagIds = Tag::where('type', TagTypes::DEVICE)->pluck('id')->all();

        return empty(array_diff($tagIds, $validTagIds));
    }
}
