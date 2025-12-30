<?php

namespace App\Constants;

class ConfigurationSetConstants
{
    public const RAINFALL = 'Rainfall';

    public const LIVESTOCK_TYPE = 'Livestock Type';

    public const AE_TO_DSE_EQUIVALENT = 'AE to DSE Equivalent';

    public const CARBON_CREDIT_CALCULATION = 'Carbon Credit Calculation';

    public const CARBON_PROJECT_TYPE = 'Carbon Project Type';

    public const PRODUCTION_PHASE = 'Production Phase';

    public const ENABLED = 'enabled';

    public const DISABLED = 'disabled';

    public const RAINFALL_STATUS_OPTIONS = [
        self::ENABLED,
        self::DISABLED,
    ];

    public const CARBON_CREDIT_OPTIONS = [
        self::ENABLED,
        self::DISABLED,
    ];
}
