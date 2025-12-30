<?php

declare(strict_types=1);

namespace Modules\Device\Http\Requests\Device;

use App\Constants\TagTypes;
use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OAA;
use Spatie\Tags\Tag;

#[OAA\Schema(
    title: 'DeviceListRequest',
    description: 'List all devices',
    properties: [
        new OAA\Property(
            property: 'page_size',
            description: 'Number of devices per page',
            type: 'integer',
            example: 10
        ),
        new OAA\Property(
            property: 'search',
            description: 'Search devices',
            type: 'string',
            example: 'UD-24-00-0001'
        ),
        new OAA\Property(
            property: 'telemetry',
            description: 'Telemetry system used',
            type: 'string',
            example: 'Orbcomm'
        ),
        new OAA\Property(
            property: 'config',
            description: 'Device configuration ID',
            type: 'integer',
            example: 1
        ),
        new OAA\Property(
            property: 'stock',
            description: 'Available stock of the device',
            type: 'integer',
            example: 1
        ),
        new OAA\Property(
            property: 'action',
            description: 'Action to perform on the device',
            type: 'string',
            example: 'deploy'
        ),
        new OAA\Property(
            property: 'is_test_site',
            description: 'Whether the device is installed at a test site',
            type: 'boolean',
            example: false
        ),
        new OAA\Property(
            property: 'device_id',
            description: 'Unique ID of the device',
            type: 'integer',
            example: 123
        ),
        new OAA\Property(
            property: 'device_type',
            description: 'Type of device',
            type: 'string',
            example: 'Satellite'
        ),
        new OAA\Property(
            property: 'variant',
            description: 'Device variant or model',
            type: 'string',
            example: 'ProMax'
        ),
        new OAA\Property(
            property: 'is_refurbished',
            description: 'Whether the device is refurbished',
            type: 'string',
            example: 'Yes'
        ),
        new OAA\Property(
            property: 'has_telemetry',
            description: 'Indicates if the device has telemetry capabilities',
            type: 'string',
            example: 'Yes'
        ),
        new OAA\Property(
            property: 'has_flow_meter',
            description: 'Indicates if the device has a flow meter',
            type: 'string',
            example: 'No'
        ),
        new OAA\Property(
            property: 'tag_ids',
            description: 'Array of tag IDs associated with the device',
            type: 'array',
            items: new OAA\Items(type: 'integer', example: 1)
        ),
    ],
    xml: new OAA\Xml(name: 'DeviceListRequest')
)]
class DeviceListRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'page_size' => ['integer'],
            'search' => ['nullable', 'string'],
            'telemetry' => ['nullable', 'string'],
            'config' => ['nullable', 'integer'],
            'stock' => ['nullable', 'integer'],
            'action' => ['nullable', 'string'],
            'is_test_site' => ['nullable', 'boolean'],
            'device_id' => ['nullable', 'integer'],
            'device_type' => ['nullable', 'string'],
            'variant' => ['nullable', 'string'],
            'is_refurbished' => ['nullable', 'boolean'],
            'has_telemetry' => ['nullable', 'boolean'],
            'has_flow_meter' => ['nullable', 'boolean'],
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

    public function authorize(): bool
    {
        return true;
    }
}
