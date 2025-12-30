<?php

namespace Modules\Setting\Http\Requests\CeresTag;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[
    OA\Schema(
        schema: 'PropertyUnlinkRequest',
        description: 'Property Unlink Request',
        required: ['return_url'],
        properties: [
            new OA\Property(
                property: 'removals',
                type: 'array',
                items: new OA\Items(
                    properties: [
                        new OA\Property(
                            property: 'softwareIdentifier',
                            description: 'Grant ID provided from Ceres Tag',
                            type: 'uuid',
                        ),
                        new OA\Property(
                            property: 'propertySoftwareId',
                            description: 'UUID identifier of Dit Ag Tech',
                            type: 'integer',
                        ),
                    ],
                    type: 'object'
                )
            ),
        ],
        type: 'object'
    )
]
class PropertyUnlinkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'removals' => ['array', 'required'],
            'removals.*.softwareIdentifier' => ['required', 'string'],
            'removals.*.propertySoftwareId' => ['required', 'int'],
        ];
    }
}
