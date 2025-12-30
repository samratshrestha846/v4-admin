<?php

declare(strict_types=1);

namespace Modules\CarbonCredit\Models\Concerns\ColumnConstants;

interface CarbonCreditClaimColumnConstant
{
    public const ID = 'id';

    public const CLAIMED_BY_ID = 'claimed_by_id';

    public const CLAIMED_DATE = 'claimed_date';

    public const CLAIMED_RATE_PER_TON = 'claimed_rate_per_ton';

    public const CLAIMED_MASS_IN_TON = 'claimed_mass_in_ton';

    public const DESCRIPTION = 'description';
}
