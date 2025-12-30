<?php

namespace App\Models\Concerns\ColumnConstants\Livestock;

interface LivestockColumnConstants
{
    public const ID = 'id';

    public const NAME = 'name';

    public const EMISSION_FACTOR = 'emission_factor';

    public const PER_DAY_WATER_CONSUMPTION_IN_LITER = 'per_day_per_head_water_consumption_in_liter';

    public const AE_TO_DSE_FACTOR = 'ae_to_dse_factor';

    public const IS_STANDARD_AE_TO_DSE_FACTOR = 'is_standard_ae_dse_factor';
}
