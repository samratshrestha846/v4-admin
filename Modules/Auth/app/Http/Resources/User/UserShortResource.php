<?php

declare(strict_types=1);

namespace Modules\Auth\Http\Resources\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Auth\Models\Concerns\ColumnConstants\UserColumnConstant;
use OpenApi\Attributes as OAA;

#[OAA\Schema(
    schema: 'UserShortResource',
    title: 'User Short Resource',
    description: 'User Short Resource',
    properties: [
        new OAA\Property(property: UserColumnConstant::ID, description: 'Id', type: 'integer', example: 1),
        new OAA\Property(property: UserColumnConstant::FIRST_NAME, description: 'First Name', type: 'string',
            example: 'John'),
        new OAA\Property(property: UserColumnConstant::LAST_NAME, description: 'Last Name', type: 'string',
            example: 'Doe'),
        new OAA\Property(property: UserColumnConstant::EMAIL, description: 'Email', type: 'string',
            example: 'john.doe@example.com'),
        new OAA\Property(property: UserColumnConstant::PROFILE_PICTURE, description: 'Profile Picture', type: 'string',
            example: 'https://example.com/profile_picture.png'),
    ]
)]
class UserShortResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            UserColumnConstant::ID => $this->resource->getAttribute(UserColumnConstant::ID),
            UserColumnConstant::FIRST_NAME => $this->resource->getAttribute(UserColumnConstant::FIRST_NAME),
            UserColumnConstant::LAST_NAME => $this->resource->getAttribute(UserColumnConstant::LAST_NAME),
            UserColumnConstant::EMAIL => $this->resource->getAttribute(UserColumnConstant::EMAIL),
            UserColumnConstant::PROFILE_PICTURE => $this->resource->getAttribute(UserColumnConstant::PROFILE_PICTURE),
        ];
    }
}
