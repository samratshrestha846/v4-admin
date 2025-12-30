<?php

namespace App\Constants;

/**
 * @SiteActivityConstant
 */
class SiteActivityConstant
{
    public const START = 'started';

    public const STOP = 'stopped';

    public const UPDATE_SETTING = 'updated setting';

    public const UPDATE_LOCATION = 'updated location';

    public const REBOOT_COMMUNICATION_MODEM = 'rebooted communication modem';

    public const REBOOT_CONTROL_BOARD = 'rebooted control board';

    public const DEMAND_MESSAGE_PACKET = 'fetched message packet';

    public const PRIME_DOSER = 'doser primed';

    public const SITE_ACTIVITY_STATUS_WAITING = 0;

    public const SITE_ACTIVITY_STATUS_SUCCESS = 1;

    public const SITE_ACTIVITY_STATUS_LOST_COMMUNICATION = 2;

    public const SITE_ACTIVITY_STATUS_FAILED = 3;

    public const CLEAR_ALARM = 'clear alarm';
}
