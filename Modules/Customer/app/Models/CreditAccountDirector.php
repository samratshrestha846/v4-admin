<?php

namespace Modules\Customer\Models;

use App\Constants\Constants;
use App\Enums\DatabaseConnection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Customer\Database\Factories\CreditAccountDirectorFactory;
use Modules\Customer\Models\Concerns\ColumnConstants\CreditAccountDirectorColumnConstant;

/**
 * @CreditAccountDirector
 *
 * @property int $id
 * @property int $credit_account_id
 * @property string|null $name
 * @property string|null $date_of_birth
 * @property string|null $driving_license_number
 * @property string|null $position
 * @property string|null $registered_address
 */
class CreditAccountDirector extends Model implements CreditAccountDirectorColumnConstant
{
    use HasFactory;

    protected $connection = DatabaseConnection::AUTH_DB->value;

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $fillable = [
        self::CREDIT_ACCOUNT_ID,
        self::NAME,
        self::DATE_OF_BIRTH,
        self::DRIVING_LICENSE_NUMBER,
        self::POSITION,
        self::REGISTERED_ADDRESS,
    ];

    protected $casts = [
        self::DATE_OF_BIRTH => 'date',
    ];

    protected static function newFactory(): CreditAccountDirectorFactory
    {
        return CreditAccountDirectorFactory::new();
    }

    public function creditAccount()
    {
        return $this->belongsTo(CreditAccount::class, self::CREDIT_ACCOUNT_ID);
    }
}
