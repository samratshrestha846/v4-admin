<?php

namespace App\Enums;

enum EmailLogTypeEnum: string
{
    case ONBOARDING = 'onboarding';
    case FORGOT_PASSWORD = 'forgot_password';
    case FORCE_FORGOT_PASSWORD = 'force_forgot_password';

    /**
     * Get all values as an array
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get readable labels
     */
    public static function labels(): array
    {
        return [
            self::ONBOARDING->value => 'Onboarding Email',
            self::FORGOT_PASSWORD->value => 'Forgot Password Email',
            self::FORCE_FORGOT_PASSWORD->value => 'Force Forgot Password Email',
        ];
    }
}
