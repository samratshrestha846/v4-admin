<?php

namespace Modules\Setting\Http\Requests\CeresTag;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[
    OA\Schema(
        schema: 'GrantURlRequest',
        description: 'Grant Link Request',
        required: ['return_url'],
        properties: [
            new OA\Property(
                property: 'return_url',
                description: 'Return URL',
                type: 'string',
                example: 'https://test-uhub.ditagtech.com'
            ),
        ],
        type: 'object'
    )
]
class GrantURlRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'return_url' => ['required', 'url'],
        ];
    }
}
