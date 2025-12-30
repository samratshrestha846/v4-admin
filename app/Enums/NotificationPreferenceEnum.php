<?php

namespace App\Enums;

enum NotificationPreferenceEnum: string
{
    case SMS = 'sms';
    case EMAIL = 'email';
    case PUSH_NOTIFICATION = 'push_notification';

    public static function defaultValues(): array
    {
        return [
            self::EMAIL->value,
            self::PUSH_NOTIFICATION->value,
        ];
    }

    public function label(): string
    {
        return match ($this) {
            self::SMS => 'SMS',
            self::EMAIL => 'Email',
            self::PUSH_NOTIFICATION => 'Push Notification',
        };
    }
}
