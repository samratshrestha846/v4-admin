<?php

namespace App\Http\Requests\NotificationSetting;

use App\Models\Concerns\ColumnConstants\NotificationSettingColumnConstant;
use App\Models\NotificationSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Auth\Models\Concerns\ColumnConstants\UserColumnConstant;
use Modules\Auth\Models\User;
use OpenApi\Attributes as OAA;

#[OAA\Schema(
    schema: 'NotificationSettingUpdateRequest',
    properties: [
        new OAA\Property(
            property: NotificationSettingColumnConstant::USER_ID,
            description: 'ID of the user. Must exist in the database.',
            type: 'integer',
            example: 1
        ),
        new OAA\Property(
            property: 'settings',
            description: 'Array of notification settings.',
            type: 'array',
            items: new OAA\Items(
                properties: [
                    new OAA\Property(
                        property: NotificationSettingColumnConstant::TYPE,
                        description: 'Notification type. Must be one of the allowed values.',
                        type: 'string',
                        example: 'alarm'
                    ),
                    new OAA\Property(
                        property: NotificationSettingColumnConstant::PREFERENCE,
                        description: "User's notification preferences.",
                        type: 'object',
                        example: ['sound' => 'chime', 'vibration' => 'off'],
                    ),
                    new OAA\Property(
                        property: NotificationSettingColumnConstant::IS_TURNED_ON,
                        description: 'Whether the notification is turned on.',
                        type: 'boolean',
                        example: true
                    ),
                ],
                type: 'object'
            )
        ),
    ]
)]
class NotificationSettingUpdateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            NotificationSettingColumnConstant::USER_ID => [
                'filled',
                'numeric',
                Rule::in(User::on('auth_db')->pluck(UserColumnConstant::ID)->toArray()),
            ],
            'settings.*.'.NotificationSettingColumnConstant::TYPE => [
                'filled',
                'string',
                Rule::in(NotificationSetting::allSettings()),
            ],
            'settings.*.'.NotificationSettingColumnConstant::PREFERENCE => [
                'array',
            ],
            'settings.*.'.NotificationSettingColumnConstant::IS_TURNED_ON => [
                'filled',
                'boolean',
            ],
        ];
    }
}
