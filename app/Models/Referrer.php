<?php

namespace App\Models;

use App\Constants\Constants;
use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use App\Models\Concerns\ColumnConstants\ReferrerColumnConstant;
use App\Models\Relations\ReferrerRelations;
use App\Observers\Referrer\ReferrerContractObserver;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Modules\Auth\Models\User;

/**
 * @Referrer
 *
 * @property int $id
 * @property string $address
 * @property string $contract_file
 * @property User $user
 * @property int $user_id
 * @property CarbonInterface|null $contract_effective_date
 * @property CarbonInterface|null $contract_expiry_date
 * @property int $total_earning
 * @property int $total_paid_amount
 */
class Referrer extends Model implements ReferrerColumnConstant
{
    use ReferrerRelations;

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::REFERRERS;

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    /**
     * @var mixed|string
     */
    protected $fillable = [
        self::ADDRESS,
        self::CONTRACT_FILE,
        self::USER_ID,
        self::CONTRACT_EFFECTIVE_DATE,
        self::CONTRACT_EXPIRY_DATE,
        self::TOTAL_EARNING,
        self::TOTAL_PAID_AMOUNT,
    ];

    protected $casts = [
        self::CONTRACT_EFFECTIVE_DATE => 'date',
        self::CONTRACT_EXPIRY_DATE => 'date',
    ];

    protected static function boot(): void
    {
        parent::boot();
        Referrer::observe(ReferrerContractObserver::class);
    }
}
