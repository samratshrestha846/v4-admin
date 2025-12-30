<?php

declare(strict_types=1);

namespace Modules\Device\Enums;

use App\Concerns\Enum\EnumHelper;

enum TelemetryType: string
{
    use EnumHelper;

    case ORBCOMM = 'orbcomm';
    case NBIOT = 'nbiot';
    case SWARM = 'swarm';
}
