<?php

namespace App\Models\Concerns\ColumnConstants;

interface SiteLocationColumnConstant
{
    const ID = 'id';

    const ACTION_INSTALLED = 'Installed';

    const ACTION_REMOVED = 'Removed';

    const ACTION_TYPES = [self::ACTION_INSTALLED, self::ACTION_REMOVED];

    const SITE_ID = 'site_id';

    const LATITUDE = 'latitude';

    const LONGITUDE = 'longitude';

    const DEVICE_ID = 'device_id';

    const ACTION = 'action';

    const PERFORMER = 'performer';

    public const MSG_ORIGINAL_DATE = 'msg_original_date';

    public const ALLOWED_SORTING_KEYS = ['updated_at', 'site_name', 'device_serial_number', 'action'];
}
