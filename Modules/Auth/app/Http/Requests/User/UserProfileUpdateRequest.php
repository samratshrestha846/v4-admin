<?php

declare(strict_types=1);

namespace Modules\Auth\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Auth\Models\Concerns\ColumnConstants\UserColumnConstant;
use OpenApi\Attributes as OAA;

#[OAA\RequestBody(
    request: 'UserProfileUpdateRequest',
    required: true,
    content: new OAA\JsonContent(
        properties: [
            new OAA\Property(
                property: UserColumnConstant::PROFILE_PICTURE,
                description: 'Profile picture (PNG, JPG, JPEG, or WEBP)',
                type: 'string',
                format: 'binary'
            ),
        ]
    )
)]
class UserProfileUpdateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            UserColumnConstant::PROFILE_PICTURE => [
                'required',
                'mimes:png,jpg,jpeg,webp',
            ],
        ];
    }
}
