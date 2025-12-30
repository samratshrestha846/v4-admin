<?php

declare(strict_types=1);

namespace Modules\Auth\Http\Resources\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Auth\Models\Concerns\ColumnConstants\UserColumnConstant;
use OpenApi\Attributes as OAA;

#[OAA\Schema(
    schema: 'UserResource',
    title: 'User Resource',
    description: 'Detailed User Resource',
    properties: [
        new OAA\Property(property: UserColumnConstant::ID, description: 'User ID', type: 'integer', example: 1),
        new OAA\Property(property: UserColumnConstant::FIRST_NAME, description: "User's first name", type: 'string',
            example: 'John'),
        new OAA\Property(property: UserColumnConstant::LAST_NAME, description: "User's last name", type: 'string',
            example: 'Doe'),
        new OAA\Property(property: UserColumnConstant::EMAIL, description: "User's email address", type: 'string',
            example: 'john.doe@example.com'),
        new OAA\Property(property: UserColumnConstant::STATUS, description: "User's account status", type: 'string',
            example: 'active'),
        new OAA\Property(property: UserColumnConstant::CUSTOMER_ID, description: 'Customer ID', type: 'integer',
            example: 123),
        new OAA\Property(property: UserColumnConstant::PHONE_NUMBER, description: "User's phone number", type: 'string',
            example: '555-1234'),
        new OAA\Property(property: UserColumnConstant::PLATFORMS, description: "User's Platform", type: 'array',
            items: new OAA\Items(type: 'string'), example: ['uhub', 'dit_connect', 'neville']),
        new OAA\Property(property: UserColumnConstant::PROFILE_PICTURE, description: "User's profile picture URL",
            type: 'string', example: 'https://example.com/profile_picture.png'),
        new OAA\Property(property: 'roles', description: 'User roles', type: 'array',
            items: new OAA\Items(type: 'string'), example: ['admin', 'user']),
        new OAA\Property(property: 'created_at', description: 'Created Date', type: 'string', example: '2024-10-10'),
        new OAA\Property(property: UserColumnConstant::FCM_TOPIC, description: "User's FCM topic", type: 'string', example: 'john_doe_1714629214'),
        new OAA\Property(
            property: 'staff',
            description: 'Staff profile details',
            type: 'object',
            properties: [
                new OAA\Property(property: 'id', type: 'integer', example: 122),
                new OAA\Property(property: 'user_id', type: 'integer', example: 80),
                new OAA\Property(property: 'fcm_topic', type: 'string', example: 'john_doe_1714629214'),
                new OAA\Property(property: 'mobile_number', type: 'string', example: '9843191193'),
                new OAA\Property(property: 'department', type: 'string', example: 'Software'),
                new OAA\Property(property: 'position', type: 'string', example: 'Frontend Developer'),
                new OAA\Property(property: 'status', type: 'integer', example: 1),
                new OAA\Property(property: 'created_at', type: 'string', example: '2025-05-01T10:30:00.000000Z'),
                new OAA\Property(property: 'updated_at', type: 'string', example: '2025-05-02T02:51:14.000000Z'),
            ]
        ),
    ]
)]
class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            UserColumnConstant::ID => $this->resource->getAttribute(UserColumnConstant::ID),
            UserColumnConstant::FIRST_NAME => $this->resource->getAttribute(UserColumnConstant::FIRST_NAME),
            UserColumnConstant::LAST_NAME => $this->resource->getAttribute(UserColumnConstant::LAST_NAME),
            'name' => $this->resource->getAttribute('name'),
            UserColumnConstant::EMAIL => $this->resource->getAttribute(UserColumnConstant::EMAIL),
            UserColumnConstant::STATUS => $this->resource->getAttribute(UserColumnConstant::STATUS),
            UserColumnConstant::CUSTOMER_ID => $this->resource->getAttribute(UserColumnConstant::CUSTOMER_ID),
            UserColumnConstant::PHONE_NUMBER => $this->resource->getAttribute(UserColumnConstant::PHONE_NUMBER),
            UserColumnConstant::PROFILE_PICTURE => $this->resource->getAttribute(UserColumnConstant::PROFILE_PICTURE),
            UserColumnConstant::PLATFORMS => $this->resource->getAttribute(UserColumnConstant::PLATFORMS),
            'roles' => $this->whenLoaded('roles') ? $this->resource->getAttribute('roles') : [],
            'permissions' => $this->whenLoaded('permissions') ? $this->resource->getAttribute('permissions') : [],
            'created_at' => $this->resource->getAttribute('created_at'),
            'notification_settings' => $this->whenLoaded('notificationSettings') ? $this->resource->getAttribute('notificationSettings') : [],
            'preferences' => $this->whenLoaded('preferences') ? $this->resource->getAttribute('preferences') : [],
            UserColumnConstant::LAST_ACTIVE => $this->resource->getAttribute(UserColumnConstant::LAST_ACTIVE),
            'staff' => $this->whenLoaded('staff') ? $this->resource->getAttribute('staff') : null,
            UserColumnConstant::FCM_TOPIC => $this->resource->getAttribute(UserColumnConstant::FCM_TOPIC),
        ];
    }
}
