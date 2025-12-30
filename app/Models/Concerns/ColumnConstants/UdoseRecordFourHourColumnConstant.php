<?php

namespace App\Models\Concerns\ColumnConstants;

interface UdoseRecordFourHourColumnConstant
{
    public const SITE_ID = 'site_id';

    public const HIGHEST_CONDUCTIVITY = 'highest_conductivity';

    public const LOWEST_CONDUCTIVITY = 'lowest_conductivity';

    public const WATER_TEMPERATURE = 'water_temperature';

    public const NUTRIENT_TANK_LEVEL = 'nutrient_tank_level';

    public const TANK_LEVEL_PERCENT = 'tank_level_percent';

    public const TARGET_DOSE = 'target_dose';

    public const TRIGGER_POINT = 'trigger_point';

    public const ERROR_CODE = 'error_code';

    public const DOSES_SKIPPED_IN_FOUR_HOURS = 'doses_skipped_in_four_hours';

    public const LEAKAGE_IN_FOUR_HOURS = 'leakage_in_four_hours';

    public const MESSAGE_DATE = 'message_date';
}
