<?php

declare(strict_types=1);

namespace Modules\Auth\Enums;

use App\Concerns\Enum\EnumHelper;

enum Platform: string
{
    use EnumHelper;
    case UHUB = 'uhub';
    case DIT_CONNECT = 'dit_connect';
    case NEVILLE = 'neville';
}
