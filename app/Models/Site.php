<?php

namespace App\Models;

use App\Concerns\Database\Customer\HasCustomerPropertyScope;
use App\Constants\Constants;
use App\Enums\DatabaseConnection;
use App\Traits\HasDevice;
use App\Traits\UdoseRecords;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Customer\Models\CustomerProperty;
use Modules\Site\Models\SiteHealth;
use Modules\Site\Models\SiteLocation;
use Modules\Site\Models\SiteSupplement;
use Modules\Site\Models\UdoseRecordAlarm;
use Modules\Site\Models\UdoseRecordFourHour;
use Modules\Site\Models\UdoseRecordHour;
use Modules\Site\Models\UdoseRecordSetting;
use Modules\Site\Models\UdoseRecordTwentyFourHour;

/**
 * @Site
 */
class Site extends Model
{
    use HasCustomerPropertyScope;
    use HasDevice;
    use HasFactory;
    use UdoseRecords;

    public const SITE_QUERY_TYPE_DASHBOARD = 'dashboard';

    public const SITE_QUERY_TYPE_DROPDOWN = 'dropdown';

    public const SITE_QUERY_TYPE_MAP = 'map';

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $fillable = [
        'device_id',
        'name',
        'site_number',
        'credit_until',
        'credit_type',
        'region_id',
        'property',
    ];

    protected $casts = [
        'is_alarmed' => 'boolean',
        'is_running' => 'boolean',
        'communicated_at' => 'datetime',
    ];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $appends = ['water_flow_check'];

    public function setting(): HasOne
    {
        return $this->hasOne(UdoseRecordSetting::class)->orderByDesc('id');
    }

    public function udoseRecordHour(): HasMany
    {
        return $this->hasMany(UdoseRecordHour::class);
    }

    public function udoseRecordFourHour(): HasMany
    {
        return $this->hasMany(UdoseRecordFourHour::class);
    }

    public function udoseRecordAlarm(): HasMany
    {
        return $this->hasMany(UdoseRecordAlarm::class);
    }

    public function location(): HasOne
    {
        return $this->hasOne(SiteLocation::class)->orderByDesc('id');
    }

    public function log()
    {
        return $this->morphMany(Log::class, 'model')->where('type', 'note');
    }

    public function health(): HasMany
    {
        return $this->hasMany(SiteHealth::class);
    }

    public function tankSetting(): HasOne
    {
        return $this->hasOne(TankSetting::class)->orderByDesc('id');
    }

    public function nutridose(): HasMany
    {
        return $this->hasMany(Nutridose::class);
    }

    public function nutridoseWaterFlow(): HasMany
    {
        return $this->hasMany(Nutridose::class)
            ->addSelect('id', 'site_id', 'msg_original_date', 'last_24h_water')
            ->selectRaw('DATE(msg_original_date) as date')
            ->orderByDesc('msg_original_date')
            ->limit(20)
            ->groupBy('date', 'id');
    }

    public function lastNutridose(): HasOne
    {
        return $this->hasOne(Nutridose::class)->latestOfMany();
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class)->select('id', 'name');
    }

    public function customerProperty(): BelongsTo
    {
        return $this->belongsTo(CustomerProperty::class);
    }

    public function latestUdoseRecordAlarm(): HasOne
    {
        return $this->hasOne(UdoseRecordAlarm::class, 'site_id')->where(function ($query) {
            /** @var User $user */
            $user = auth()->user();
            if (auth()->check() && $user->isCustomer()) {
                $query->whereHas('alarmType', function ($query) {
                    $query->where('visible_to_customers', true);
                });
            }
        })->latestOfMany();
    }

    public function healthCheckConfiguration(): HasOne
    {
        return $this->hasOne(HealthCheckConfiguration::class, 'site_id');
    }

    public function siteSupplements(): HasMany
    {
        return $this->hasMany(SiteSupplement::class, SiteSupplement::SITE_ID, 'id');
    }

    public function siteSupplement(): HasOne
    {
        return $this->hasOne(SiteSupplement::class, SiteSupplement::SITE_ID, 'id')->latestOfMany();
    }

    protected function waterFlowCheck(): Attribute
    {
        return Attribute::make(get: fn () => $this->getWaterFlowStatus());
    }

    protected function getWaterFlowStatus(): array
    {
        $healthCheckConfiguration = $this->healthCheckConfiguration;

        if (! $healthCheckConfiguration || ! isset($healthCheckConfiguration->configuration)) {
            return ['status' => false, 'message' => 'Health check configuration is missing.'];
        }

        $configuration = $healthCheckConfiguration->configuration;

        if (! property_exists($configuration, 'min_water_flow') || ! property_exists($configuration, 'min_water_flow_threshold')) {
            return ['status' => false, 'message' => 'Required water flow properties are missing in the configuration.'];
        }

        if (! $configuration->min_water_flow) {
            return ['status' => false, 'message' => 'Water flow check is not enabled.'];
        }

        $threshold = $configuration->min_water_flow_threshold;

        $averageWaterFlow = $this->udoseRecordTwentyFourHour()
            ->where('message_date', '>=', now()->subDays(14))
            ->where('water_flow', '!=', 0)
            ->avg('water_flow');

        if ($averageWaterFlow < $threshold) {
            return [
                'status' => true,
                'message' => "Average water flow ($averageWaterFlow) is below the acceptable threshold ($threshold).",
            ];
        }

        return ['status' => false, 'message' => null];
    }

    public function udoseRecordTwentyFourHour(): HasMany
    {
        return $this->hasMany(UdoseRecordTwentyFourHour::class);
    }
}
