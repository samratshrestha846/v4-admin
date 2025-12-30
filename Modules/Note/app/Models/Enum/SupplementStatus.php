<?php

namespace Modules\Note\Models\Enum;

use App\Concerns\Enum\EnumHelper;

/**
 * @SupplementStatus
 */
enum SupplementStatus: string
{
    use EnumHelper;

    case ACTIVE = 'Active';
    case IN_ACTIVE = 'In-Active';
}
