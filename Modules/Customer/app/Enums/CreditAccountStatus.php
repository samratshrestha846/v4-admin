<?php

namespace Modules\Customer\Enums;

enum CreditAccountStatus: int
{
    case UNSEND = 0;
    case SENT = 1;
    case SUBMITTED = 2;

    /**
     * Get a status by its value
     */
    public static function fromValue(int $value): ?self
    {
        return match ($value) {
            self::UNSEND->value => self::UNSEND,
            self::SENT->value => self::SENT,
            self::SUBMITTED->value => self::SUBMITTED,
            default => null
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::UNSEND => 'Unsend',
            self::SENT => 'Sent',
            self::SUBMITTED => 'Submitted',
        };
    }
}
