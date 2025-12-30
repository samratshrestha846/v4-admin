<?php

namespace App\Constants;

/**
 * @Status
 */
class Status
{
    public const INACTIVE = 0;

    public const ACTIVE = 1;

    public const TEST_SITE = 2;

    public const IDLE = 3;

    public const PROVISIONED = 4;

    public const STATUS_CREATED = 'created';

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_INACTIVE_NAME = '0 - Inactive';

    public const STATUS_ACTIVE_NAME = '1 - Active';

    public const STATUS_TEST_SITE_NAME = '2 - Test Site';

    public const STATUS_ALARMED_NAME = '1 - Alarmed';

    public const STATUS_NON_ALARMED_NAME = '0 - Non Alarmed';

    public const STATUS_RUNNING_NAME = '1 - Running';

    public const STATUS_NON_RUNNING_NAME = '0 -  Not Running';

    public const STATUS_IDLE_NAME = '3 - Idle';

    public const STATUS_PROVISIONED_NAME = '4 - Provisioned';
}
