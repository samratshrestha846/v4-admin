<?php

namespace Modules\Customer\Models;

use App\Constants\Constants;
use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use App\Models\Concerns;
use App\Models\Referrer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Auth\Models\User;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerColumnConstant;

/**
 * @Customer
 *
 * @property int $id
 * @property string $business_name
 * @property string $email
 * @property string $phone
 * @property array $subscribed_products
 * @property object $settings
 * @property int $referrer_id
 * @property int $onboarding_email_sent
 * @property string|null $trading_name
 * @property string|null $abn
 */
class Customer extends Model implements CustomerColumnConstant
{
    use HasFactory;

    protected $connection = DatabaseConnection::AUTH_DB->value;

    protected $table = DBTables::CUSTOMERS;

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $fillable = [
        self::BUSINESS_NAME,
        self::EMAIL,
        self::PHONE,
        self::SUBSCRIBED_PRODUCTS,
        self::SETTINGS,
        self::REFERRER_ID,
        self::IS_ACTIVE,
        self::ONBOARDING_EMAIL_SENT,
        self::TRADING_NAME,
        self::ABN,
    ];

    protected $casts = [
        self::SUBSCRIBED_PRODUCTS => 'array',
        self::SETTINGS => 'object',
        self::IS_ACTIVE => 'boolean',
        self::ONBOARDING_EMAIL_SENT => 'boolean',
    ];

    public function user(): HasMany
    {
        return $this->hasMany(User::class, 'customer_id', 'id');
    }

    public function customerProperties(): HasMany
    {
        return $this->hasMany(CustomerProperty::class, CustomerProperty::CUSTOMER_ID);
    }

    public function referrer(): BelongsTo
    {
        return $this->belongsTo(
            Referrer::class,
            self::REFERRER_ID,
            Concerns\ColumnConstants\ReferrerColumnConstant::ID
        );
    }

    public function creditAccount(): HasOne
    {
        return $this->hasOne(CreditAccount::class);
    }
}
