<?php

declare(strict_types=1);

namespace Modules\Device\Constants;

class DeviceVariantConstant
{
    public const UDOSE_CLASSIC = 'udose_classic';

    public const UDOSE_MINI = 'udose_mini';

    public const UDOSE_VARIANTS = [
        self::UDOSE_CLASSIC,
        self::UDOSE_MINI,
    ];

    public const UCAM_VARIANTS = [];

    public const NUTRIDOSE_VARIANTS = [];

    public const UBOT_VARIANTS = [];

    public const UDOSE_AG_VARIANTS = [];
}
