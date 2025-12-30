<?php

declare(strict_types=1);

namespace Modules\Setting\Enums;

use App\Concerns\Enum\EnumHelper;

enum UdoseStopReasonStatus: int
{
    use EnumHelper;
    case STOPPED = 0;
    case STARTED = 1;
    case MANUALLY_STOPPED = 2;
    case PENDING = 3;
    case ALARMED = 4;

    public function name(): string
    {
        return match ($this) {
            self::STOPPED => 'Stopped',
            self::STARTED => 'Started',
            self::MANUALLY_STOPPED => 'Manually Stopped',
            self::PENDING => 'Pending',
            self::ALARMED => 'Alarmed',
        };
    }
}
