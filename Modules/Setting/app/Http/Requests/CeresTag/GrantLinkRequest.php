<?php

namespace Modules\Setting\Http\Requests\CeresTag;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[
    OA\Schema(
        schema: 'GrantLinkRequest',
        description: 'Grant Url Request',
        required: ['return_url'],
        properties: [
            new OA\Property(
                property: 'grantId',
                description: 'Grant id provided from Ceres Tag',
                type: 'string',
                example: '3fa85f64-5717-4562-b3fc-2c963f66afa6'
            ),
            new OA\Property(
                property: 'links',
                type: 'array',
                items: new OA\Items(
                    properties: [
                        new OA\Property(
                            property: 'propertyGrantId',
                            description: 'Grant ID provided from Ceres Tag',
                            type: 'int',
                        ),
                        new OA\Property(
                            property: 'identifier',
                            description: 'UUID identifier of Dit Ag Tech',
                            type: 'uuid',
                        ),
                        new OA\Property(
                            property: 'displayName',
                            description: 'Display name of the property',
                            type: 'string',
                        ),
                    ],
                    type: 'object'
                )
            ),
        ],
        type: 'object'
    )
]
class GrantLinkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'grantId' => ['required', 'string'],
            'links' => ['required', 'array'],
            'links.*.propertyGrantId' => ['required', 'integer'],
            'links.*.identifier' => ['required', 'string', 'uuid'],
            'links.*.displayName' => ['required', 'string'],
        ];
    }
}
