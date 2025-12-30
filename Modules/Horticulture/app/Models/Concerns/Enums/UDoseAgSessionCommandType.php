<?php

namespace Modules\Horticulture\Models\Concerns\Enums;

use App\Concerns\Enum\EnumHelper;

enum UDoseAgSessionCommandType: string
{
    use EnumHelper;

    case START = 'start';
    case STOP = 'stop';

}
