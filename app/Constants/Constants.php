<?php

namespace App\Constants;

/**
 * @Constants
 */
class Constants
{
    public const CONFIGURATION_UDOSE = 'uDOSE';

    public const CONFIGURATION_NUTRIDOSE = 'nutridose';

    public const CONFIGURATION_UDOSE_MINI = 'udose mini';

    public const CONFIGURATION_UCAM = 'ucam';

    public const CONFIGURATION_UBOT = 'ubot';

    public const CONFIGURATION_UDOSE_AG = 'uDOSE AG';

    public const DEVICE_CONFIGURATION_CODE = [
        self::CONFIGURATION_UDOSE => 'UD',
        self::CONFIGURATION_NUTRIDOSE => 'ND',
        self::CONFIGURATION_UDOSE_MINI => 'UD',
        self::CONFIGURATION_UCAM => 'UC',
        self::CONFIGURATION_UBOT => 'UB',
        self::CONFIGURATION_UDOSE_AG => 'UG',
    ];

    public const COMMUNICATION_STATUS_RUNNING = 'Running';

    public const COMMUNICATION_STATUS_STOPPED = 'Stopped';

    public const COMMUNICATION_STATUS_ALARMED = 'Alarmed';

    public const SOLAR_BORE = 'Solar';

    public const MONO_BORE = 'Mono';

    public const MFA_ENABLED = 'enabled';

    public const MFA_DISABLED = 'disabled';

    public const DEFAULT_PAGE_SIZE = 10;

    public const STATUS_CODE_STOPPED = 0;

    public const STATUS_CODE_RUNNING = 1;

    public const STATUS_CODE_ALARMED = 2;

    public const DEFAULT_EXPORT_TIMEZONE = 'Australia/Brisbane';
}
