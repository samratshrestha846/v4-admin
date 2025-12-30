<?php

declare(strict_types=1);

namespace App\Constants;

class ProductionPhaseConstants
{
    public const LACTATING = 'lactating';

    public const DRY = 'dry';

    public const GROWING = 'growing';

    public const PRODUCTION_PHASE_OPTIONS = [
        self::LACTATING,
        self::DRY,
        self::GROWING,
    ];
}
