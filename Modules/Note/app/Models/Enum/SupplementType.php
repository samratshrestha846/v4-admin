<?php

namespace Modules\Note\Models\Enum;

use App\Concerns\Enum\EnumHelper;

enum SupplementType: string
{
    use EnumHelper;

    case DRY = 'Dry';
    case LIQUID = 'Liquid';
}
