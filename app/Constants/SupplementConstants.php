<?php

namespace App\Constants;

/**
 * @SupplementConstants
 */
class SupplementConstants
{
    public const DEFAULT_WATER = 'Default Water Test';

    public const UPRO_ORANGE = 'uPro Orange';

    public const UPRO_GREEN = 'uPro Green';

    public const HIGH_PHOS_ORANGE = 'uPro Orange High Phos';

    public const UTRACE_CLASSIC = 'uTrace Classic';

    public const UPRO_SOUTHERN = 'uPro Southern';

    public const UCALM_WEANER = 'uCalm Weaner';

    public const UCALM = 'uCalm';

    public const UPRO_FORAGE = 'uPro Forage';

    public const UPRO_MULGA = 'uPro Mulga';

    public const UPRO_BLUE_WITH_AGOLIN = 'uPro Blue (Agolin)';

    public const UBLOAT = 'Ubloat';

    public const UPRO_WEANER = 'uPro Weaner';

    public const UCALM_PREMIUM_COMBO = 'uCalm Premium Combo';

    public const UTRACE_PREMIUM_COMBO = 'uTrace Premium Combo';

    public const UTRACE_PREMIUM_SHEEP = 'uTrace Premium Sheep';

    public const UTRACE_PREMIUM_CATTLE = 'uTrace Premium Cattle';

    public const UTRACE = 'uTrace';

    public const UPRO_ORANGE_DEFAULT_CONCENTRATION = 60;

    public const HIGH_PHOS_ORANGE_DEFAULT_CONCENTRATION = 60;

    public const UPRO_GREEN_DEFAULT_CONCENTRATION = 50;

    public const UPRO_SOUTHERN_DEFAULT_CONCENTRATION = 60;

    public const UCALM_WEANER_DEFAULT_CONCENTRATION = 100;

    public const UCALM_DEFAULT_CONCENTRATION = 100;

    public const UTRACE_DEFAULT_CONCENTRATION = 100;

    public const UPRO_FORAGE_DEFAULT_CONCENTRATION = 35;

    public const UPRO_MULGA_DEFAULT_CONCENTRATION = 60;

    public const UPRO_BLUE_WITH_AGOLIN_DEFAULT_CONCENTRATION = 100;

    public const CONCENTRATION = [
        self::UPRO_ORANGE => self::UPRO_ORANGE_DEFAULT_CONCENTRATION,
        self::UPRO_GREEN => self::UPRO_GREEN_DEFAULT_CONCENTRATION,
        self::HIGH_PHOS_ORANGE => self::HIGH_PHOS_ORANGE_DEFAULT_CONCENTRATION,
        self::UTRACE_CLASSIC => self::UTRACE_DEFAULT_CONCENTRATION,
        self::UPRO_SOUTHERN => self::UPRO_SOUTHERN_DEFAULT_CONCENTRATION,
        self::UCALM_WEANER => self::UCALM_WEANER_DEFAULT_CONCENTRATION,
        self::UCALM => self::UCALM_DEFAULT_CONCENTRATION,
        self::UPRO_FORAGE => self::UPRO_FORAGE_DEFAULT_CONCENTRATION,
        self::UPRO_MULGA => self::UPRO_MULGA_DEFAULT_CONCENTRATION,
        self::UPRO_BLUE_WITH_AGOLIN => self::UPRO_BLUE_WITH_AGOLIN_DEFAULT_CONCENTRATION,
    ];
}
