<?php

namespace App\Models\Relations;

use App\Models\HealthCheckConfiguration;
use App\Models\Region;
use App\Models\WaterPressure;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Auth\Models\User;
use Modules\Site\Models\SiteFollowUp;
use Modules\Site\Models\SiteHealth;
use Modules\Site\Models\SiteHealthCheckResult;
use Modules\Site\Models\SiteSupplement;
use Modules\Site\Models\UdoseRecordAlarm;
use Modules\Site\Models\UdoseRecordFourHour;
use Modules\Site\Models\UdoseRecordHour;
use Modules\Site\Models\UdoseRecordSetting;
use Modules\Site\Models\UdoseRecordTwentyFourHour;

/**
 * @UDoseSiteRelations
 */
trait UDoseSiteRelations
{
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

    public function latestUdoseRecordFourHour(): HasOne
    {
        return $this->hasOne(UdoseRecordFourHour::class, 'site_id')->latestOfMany();
    }

    public function udoseRecordFourHours(): HasMany
    {
        return $this->hasMany(UdoseRecordFourHour::class, 'site_id');
    }

    public function latestTwentyFourHour(): HasOne
    {
        return $this->hasOne(UdoseRecordTwentyFourHour::class, 'site_id')->latestOfMany();
    }

    public function udoseRecordTwentyFourHours(): HasMany
    {
        return $this->hasMany(UdoseRecordTwentyFourHour::class, 'site_id');
    }

    public function udoseRecordTwentyFourHoursAverage(): HasMany
    {
        return $this->hasMany(UdoseRecordTwentyFourHour::class, 'site_id')
            ->where('message_date', '>=', Carbon::now()->subDays(30))
            ->where('nutrient_flow', '!=', 0);
    }

    public function waterPressures(): HasMany
    {
        // @Todo: Do this water pressure will be applied to the udose only
        return $this->hasMany(WaterPressure::class, 'site_id');
    }

    public function udoseHourlyWaterFlowCount(): ?bool
    {
        return $this->udoseRecordHours()
            ->where('created_at', '>=', Carbon::now()->subHours(10))
            ->sum('water_flow') < 100;
    }

    public function udoseRecordHours(): HasMany
    {
        return $this->hasMany(UdoseRecordHour::class, 'site_id');
    }

    public function latestUdoseRecordHour(): HasOne
    {
        return $this->hasOne(UdoseRecordHour::class, 'site_id')->latestOfMany();
    }

    public function latestSetting(): HasOne
    {
        return $this->hasOne(UdoseRecordSetting::class, 'site_id')->latestOfMany();
    }

    public function health(): HasMany
    {
        return $this->hasMany(SiteHealth::class, 'site_id', 'id');
    }

    public function latestSiteHealthCheckResult(): HasOne
    {
        return $this->hasOne(SiteHealthCheckResult::class, 'site_id')->latestOfMany();
    }

    public function healthCheckConfiguration(): HasOne
    {
        return $this->hasOne(HealthCheckConfiguration::class, 'site_id');
    }

    public function siteFollowUps(): HasMany
    {
        return $this->hasMany(SiteFollowUp::class, 'site_id');
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class, 'region_id', 'id')->select('id', 'name');
    }

    public function udoseRecordSetting(): HasOne
    {
        return $this->hasOne(UdoseRecordSetting::class, 'site_id', 'id')->orderByDesc('id');
    }

    public function siteSupplements(): HasMany
    {
        return $this->hasMany(SiteSupplement::class, SiteSupplement::SITE_ID, 'id');
    }

    public function siteSupplement(): HasOne
    {
        return $this->hasOne(SiteSupplement::class, SiteSupplement::SITE_ID, 'id')->latestOfMany();
    }
}
