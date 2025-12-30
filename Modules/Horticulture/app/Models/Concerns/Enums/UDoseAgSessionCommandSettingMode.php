<?php

namespace Modules\Horticulture\Models\Concerns\Enums;

use App\Concerns\Enum\EnumHelper;

enum UDoseAgSessionCommandSettingMode: string
{
    use EnumHelper;

    case PRECISION = 'Precision';
    case CONTROLLED = 'Controlled';
    case MANUAL = 'Manual';

}
