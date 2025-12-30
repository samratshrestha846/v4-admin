<?php

namespace App\Models;

use App\Constants\Constants;
use App\Models\Concerns\ColumnConstants\ReferrerContractColumnConstants;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;

/**
 * @ReferrerContract
 *
 * @property int $id
 * @property int $referrer_id
 * @property string $contract_file
 * @property CarbonInterface|null $contract_effective_date
 * @property CarbonInterface|null $contract_expiry_date
 * @property string|null $notes
 */
class ReferrerContract extends Model implements ReferrerContractColumnConstants
{
    protected $fillable = [
        self::REFERRER_ID,
        self::CONTRACT_FILE,
        self::CONTRACT_EXPIRY_DATE,
        self::CONTRACT_EFFECTIVE_DATE,
    ];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;
}
