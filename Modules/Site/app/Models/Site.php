<?php

declare(strict_types=1);

namespace Modules\Site\Models;

use App\Concerns\Database\Customer\HasCustomerPropertyScope;
use App\Constants\Constants;
use App\Constants\DBTables;
use App\Constants\RoleConstants;
use App\Enums\DatabaseConnection;
use App\Exceptions\BaseException;
use App\Filters\BaseFilter;
use App\Filters\Sites\CreditExpiry;
use App\Filters\Sites\Customer;
use App\Filters\Sites\CustomerProperty;
use App\Filters\Sites\DeviceAttached;
use App\Filters\Sites\DosingMode;
use App\Filters\Sites\NutrientLevel;
use App\Filters\Sites\Region;
use App\Filters\Sites\ServiceType;
use App\Filters\Sites\SiteCommunication;
use App\Filters\Sites\Status;
use App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant;
use App\Models\Relations\SiteRelations;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Modules\Site\Observers\SiteObserver;

/**
 * @Site
 *
 * @property int $id
 * @property int $user_id
 * @property int $device_id
 * @property string $name
 * @property int $site_number
 * @property string $credit_until
 * @property string $timezone
 * @property int $status
 * @property string $cage_serial_number
 * @property string $credit_type
 * @property bool $is_alarmed
 * @property bool $is_running
 * @property int $region_id
 * @property string $property
 * @property string $installation_type
 * @property string $bore_type
 * @property CarbonInterface|null $communicated_at
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 * @property string|null $latitude
 * @property string|null $longitude
 */
class Site extends Model implements SiteColumnConstant
{
    use HasCustomerPropertyScope;
    use SiteRelations;

    public array $relationMapping = [
        'device' => 'devices',
        'latest_setting' => 'latestSetting',
        'nutrient_level' => 'latestFourHour.tank_level_percent',
    ];

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::SITES;

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $fillable = [
        self::DEVICE_ID,
        self::NAME,
        self::SITE_NUMBER,
        self::CREDIT_TYPE,
        self::CREDIT_UNTIL,
        self::CUSTOMER_PROPERTY_ID,
        self::INSTALLATION_TYPE,
        self::STATUS,
        self::BORE_TYPE,
        self::CAGE_SERIAL_NUMBER,
        self::LATITUDE,
        self::LONGITUDE,
        self::TRAILER_NO,
    ];

    protected $casts = [
        self::IS_ALARMED => 'boolean',
        self::IS_RUNNING => 'boolean',
        self::COMMUNICATED_AT => 'datetime',
    ];

    protected $appends = [
        'alarm_message',
    ];

    protected array $filterThrough = [
        SiteCommunication::class,
        CreditExpiry::class,
        DeviceAttached::class,
        NutrientLevel::class,
        Customer::class,
        CustomerProperty::class,
        Region::class,
        Status::class,
        ServiceType::class,
        DosingMode::class,
    ];

    public static function boot(): void
    {
        parent::boot();
        self::observe(SiteObserver::class);
    }

    /**
     * @throws BindingResolutionException
     */
    public function scopeFilter(Builder $query, Request $request)
    {
        if (! $request->get(BaseFilter::BASE_FILTER_KEY)) {
            return App::make(Status::class)->applyFilter($query, $request);
        }

        foreach ($this->filterThrough as $filter) {
            $filterClass = App::make($filter);

            if (! $filterClass instanceof BaseFilter) {
                throw new BaseException(sprintf("%s is not an instance of App\Filters\BaseFilter.", $filter));
            }

            $query = $filterClass->applyFilter($query, $request);
        }

        return $query;
    }

    /**
     * @return Builder
     */
    public function scopeForRole(Builder $query, Authenticatable $authUser)
    {
        if (! $authUser->hasAnyRole(
            RoleConstants::ROLE_SUPER_ADMIN,
            RoleConstants::ROLE_ADMIN,
            RoleConstants::ROLE_MANAGER
        )) {
            $customerProperties = $authUser->customerProperties;
            if ($customerProperties->count() > 0) {
                $query->whereIn(self::CUSTOMER_PROPERTY_ID, $customerProperties->pluck('customer_property_id')->toArray());
            }
        }

        return $query;
    }

    public function alarmMessage(): ?string
    {
        return $this->latestAlarm ? __('error_code.'.$this->latestAlarm?->error_code) : null;
    }

    // @Todo : Is alarm related to the udose only or will it be there for utank
    public function getAlarmMessageAttribute(): ?string
    {
        $isAlarmed = $this->attributes['is_alarmed'] ?? false;

        return $isAlarmed ? __('error_code.message.'.($this->latestAlarm?->error_code ?? '')) : null;
    }

    public function getSupplementNameAttribute(): ?string
    {
        $supplementNames[] = $this->relationLoaded('siteSupplement') ? $this->siteSupplement?->supplement->name : null;

        foreach ($this->siteSupplement?->nutrients ?? [] as $siteSupplementNutrients) {
            $supplementNames[] = $siteSupplementNutrients?->supplement->name ?? null;
        }

        return implode(', ', $supplementNames);
    }
}
