<?php

namespace Modules\Customer\Models;

use App\Constants\Constants;
use App\Enums\DatabaseConnection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Customer\Database\Factories\CreditAccountContactFactory;
use Modules\Customer\Enums\CreditAccountContactTypes;
use Modules\Customer\Models\Concerns\ColumnConstants\CreditAccountContactColumnConstant;

/**
 * @CreditAccountContact
 *
 * @property int $id
 * @property int $credit_account_id
 * @property string $type
 * @property string $name
 * @property string $position
 * @property string $email
 * @property string $phone
 */
class CreditAccountContact extends Model implements CreditAccountContactColumnConstant
{
    use HasFactory;

    protected static function newFactory(): CreditAccountContactFactory
    {
        return CreditAccountContactFactory::new();
    }

    protected $connection = DatabaseConnection::AUTH_DB->value;

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        self::CREDIT_ACCOUNT_ID,
        self::TYPE,
        self::NAME,
        self::POSITION,
        self::EMAIL,
        self::PHONE,
    ];

    protected $casts = [
        self::TYPE => CreditAccountContactTypes::class,
    ];

    /**
     * Relationships
     */
    public function creditAccount()
    {
        return $this->belongsTo(CreditAccount::class, self::CREDIT_ACCOUNT_ID);
    }
}
