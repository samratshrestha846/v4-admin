<?php

namespace App\Concerns\Enum;

use Illuminate\Support\Collection;

/**
 * @EnumHelper
 */
trait EnumHelper
{
    public static function values(): Collection
    {
        return collect(self::cases())->pluck('value');
    }

    public static function toAssocArray(): array
    {
        return collect(self::cases())->mapWithKeys(function ($item) {
            return [$item->value => $item->name];
        })->toArray();
    }
}
