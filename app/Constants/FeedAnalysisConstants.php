<?php

namespace App\Constants;

/**
 * @FeedAnalysisConstants
 */
class FeedAnalysisConstants
{
    public const PER_HEAD_WATER_CONSUMPTION_IN_LITRE = 30;

    public const FILTER_BREAKDOWN_TYPE = 'breakdown_as';

    public const FILTER_BREAKDOWN_NUMBER = 'breakdown_number';

    public const FILTER_DURATION = 'duration';

    public const BREAKDOWN_TYPE_WATER = 'per_litre';

    public const BREAKDOWN_TYPE_ANIMAL = 'per_head';

    public const DURATION_TYPE_LAST_7_DAYS = 'last_7_days';

    public const DURATION_TYPE_LAST_MONTH = 'last_month';

    public const DURATION_TYPE_LAST_6_MONTHS = 'last_6_months';
}
