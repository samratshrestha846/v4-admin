<?php

declare(strict_types=1);

namespace Modules\Device\Models\Concerns\ColumnConstants;

interface DoserUsageColumnConstant
{
    public const ID = 'id';

    public const DEVICE_ID = 'device_id';

    public const DOSE_COUNT = 'dose_count';

    public const PUMP_SECOND = 'pump_second';

    public const WATER_IN_LITRE = 'water_in_litre';

    public const NUTRIENT_IN_LITRE = 'nutrient_in_litre';
}
