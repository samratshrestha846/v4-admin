<?php

namespace Modules\CarbonCredit\Models;

use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\CarbonCredit\Models\Concerns\ColumnConstants\CarbonCreditClaimColumnConstant;
use Modules\Note\Models\User;

class CarbonCreditClaim extends Model implements CarbonCreditClaimColumnConstant
{
    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::CARBON_CREDIT_CLAIMS;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable
        = [
            self::CLAIMED_BY_ID,
            self::CLAIMED_DATE,
            self::CLAIMED_RATE_PER_TON,
            self::CLAIMED_MASS_IN_TON,
            self::DESCRIPTION,

        ];

    protected $hidden = ['created_at', 'updated_at'];

    public function claimedBy(): BelongsTo
    {
        return $this->setConnection('auth_db')
            ->belongsTo(User::class, 'claimed_by_id', 'id');
    }
}
