<?php

namespace Modules\Customer\Models;

use App\AwsWrapper;
use App\Constants\Constants;
use App\Enums\DatabaseConnection;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Auth\Models\User;
use Modules\Customer\Database\Factories\CreditAccountFactory;
use Modules\Customer\Enums\CreditAccountStatus;
use Modules\Customer\Models\Concerns\ColumnConstants\CreditAccountColumnConstant;
use Modules\Customer\Models\Concerns\ColumnConstants\CreditAccountContactColumnConstant;
use Modules\Customer\Models\Concerns\ColumnConstants\CreditAccountDirectorColumnConstant;

/**
 * @CreditAccount
 *
 * @property int $id
 * @property int $customer_id
 * @property string $token
 * @property CarbonInterface $token_expires_at
 * @property string $short_url
 * @property int $status
 * @property string|null $authorized_representative_name
 * @property string|null $signature_file_path
 * @property string|null $legal_entity_name
 * @property string|null $trading_name
 * @property string|null $abn
 * @property string|null $acn
 * @property string|null $business_structure
 * @property string|null $year_of_inception
 * @property string|null $business_address
 * @property string|null $billing_address
 * @property CarbonInterface|null $date_of_submission
 * @property int|null $approved_by_id
 * @property CarbonInterface|null $approved_at
 */
class CreditAccount extends Model implements CreditAccountColumnConstant
{
    use HasFactory;

    protected $connection = DatabaseConnection::AUTH_DB->value;

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        self::CUSTOMER_ID,
        self::TOKEN,
        self::TOKEN_EXPIRES_AT,
        self::SHORT_URL,
        self::STATUS,
        self::AUTHORIZED_REPRESENTATIVE_NAME,
        self::SIGNATURE_FILE_PATH,
        self::LEGAL_ENTITY_NAME,
        self::TRADING_NAME,
        self::ABN,
        self::ACN,
        self::BUSINESS_STRUCTURE,
        self::YEAR_OF_INCEPTION,
        self::BUSINESS_ADDRESS,
        self::BILLING_ADDRESS,
        self::DATE_OF_SUBMISSION,
        self::APPROVED_BY_ID,
        self::APPROVED_AT,
        self::IS_THIS_A_TRUST,
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        self::APPROVED_AT => 'datetime',
        self::DATE_OF_SUBMISSION => 'date:Y-m-d',
        self::IS_THIS_A_TRUST => 'boolean',
    ];

    protected $appends = ['signature_file_url'];

    protected static function newFactory(): CreditAccountFactory
    {
        return CreditAccountFactory::new();
    }

    public function getStatusAttribute($value): string
    {
        $status = CreditAccountStatus::fromValue((int) $value);

        return $status ? $status->label() : 'Unknown';
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, self::CUSTOMER_ID);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, self::APPROVED_BY_ID);
    }

    public function creditAccountContacts(): HasMany
    {
        return $this->hasMany(CreditAccountContact::class, CreditAccountContactColumnConstant::CREDIT_ACCOUNT_ID, self::ID);
    }

    public function creditAccountDirectors(): HasMany
    {
        return $this->hasMany(CreditAccountDirector::class, CreditAccountDirectorColumnConstant::CREDIT_ACCOUNT_ID, self::ID);
    }

    public function getSignatureFileUrlAttribute(): ?string
    {
        $fileUrl = null;
        $awsWrapper = new AwsWrapper;
        if ($this->{self::SIGNATURE_FILE_PATH}) {
            $fileUrl = $awsWrapper->getFileUrl($this->{self::SIGNATURE_FILE_PATH});
        }

        return $fileUrl;
    }
}
