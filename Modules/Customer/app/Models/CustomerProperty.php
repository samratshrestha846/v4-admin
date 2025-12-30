<?php

namespace Modules\Customer\Models;

use App\Concerns\Database\Customer\HasCustomerScope;
use App\Constants\Constants;
use App\Enums\DatabaseConnection;
use App\Models\LabSample;
use App\Models\OptiweighKpi;
use App\Models\Region;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Modules\Auth\Models\User;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerPropertyColumnConstant;
use Modules\Customer\Models\CustomerPropertySetting\CustomerPropertySetting;
use Modules\Site\Models\Site;

/**
 * @CustomerProperty
 *
 * @property int $id
 * @property string $name
 * @property int $region_id
 * @property int $customer_id
 * @property int $identifier
 * @property object $settings
 * @property string $cerestag_identifier
 * @property bool $is_active
 * @property string|null $reason
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 */
class CustomerProperty extends Model implements CustomerPropertyColumnConstant
{
    use HasCustomerScope;
    use HasFactory;

    protected $connection = DatabaseConnection::AUTH_DB->value;

    protected $fillable = [
        self::NAME,
        self::REGION_ID,
        self::CUSTOMER_ID,
        self::SETTINGS,
        self::CERESTAG_IDENTIFIER,
        self::IDENTIFIER,
        self::IS_ACTIVE,
        self::REASON,
    ];

    protected $casts = [
        self::SETTINGS => 'object',
        self::CUSTOMER_ID => 'int',
        self::IS_ACTIVE => 'boolean',
    ];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function (CustomerProperty $customerProperty) {
            $customerProperty->identifier = static::generateIdentifier();
            $customerProperty->cerestag_identifier = static::generateCestagIdentifier();
        });
    }

    protected static function generateIdentifier(): int
    {
        $lastCustomerProperty = CustomerProperty::query()->orderByDesc('id')->first();

        return $lastCustomerProperty ? $lastCustomerProperty->identifier + 1 : 1000;
    }

    protected static function generateCestagIdentifier(): string
    {
        return Str::uuid()->toString();
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class, 'region_id', 'id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function sites(): HasMany
    {
        return $this->hasMany(Site::class, 'customer_property_id', 'id');
    }

    public function customerSubscription(): HasMany
    {
        return $this->hasMany(CustomerSubscription::class, 'customer_property_id')->where('is_active', true);
    }

    public function optiweighKpis(): HasMany
    {
        return $this->hasMany(OptiweighKpi::class, 'customer_property_id');
    }

    public function customerOptiweighRecords(): HasMany
    {
        return $this->hasMany(CustomerOptiweighRecord::class, 'customer_property_id');
    }

    public function labSamples(): HasMany
    {
        return $this->hasMany(LabSample::class, 'customer_property_id');
    }

    public function settings(): HasMany
    {
        return $this->hasMany(CustomerPropertySetting::class, CustomerPropertySetting::CUSTOMER_PROPERTY_ID, 'id');
    }

    public function customerPropertyManagers(): BelongsToMany
    {
        return $this->managers();
    }

    public function managers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'customer_property_users', 'customer_property_id', 'user_id')
            ->where(function ($query) {
                $query->where('is_territory_manager', 0);
            });
    }

    public function territoryManagers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'customer_property_users',
            'customer_property_id', 'user_id')
            ->where(function ($query) {
                $query->orWhere('is_territory_manager', 1);
            });
    }
}
