<?php

declare(strict_types=1);

namespace Modules\Setting\Models\Concerns\ColumnConstants;

interface AlarmTypeColumnConstant
{
    public const ID = 'id';

    public const SEVERITY_LEVEL = 'severity_level';

    public const ALARM_CODE = 'alarm_code';

    public const DESCRIPTION = 'description';

    public const ACTUAL_CAUSE = 'actual_cause';

    public const POSSIBLE_CAUSE = 'possible_cause';

    public const POTENTIAL_ACTIONS = 'potential_actions';

    public const CAN_AUTO_RESTART = 'can_auto_restart';

    public const STATUS = 'status';

    public const IGNORABLE_WEIGHT = 'ignorable_weight';

    public const VISIBLE_TO_CUSTOMERS = 'visible_to_customers';
}
