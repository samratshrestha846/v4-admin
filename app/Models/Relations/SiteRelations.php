<?php

namespace App\Models\Relations;

use App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant;
use App\Models\Log;
use App\Models\WaterPressure;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerPropertyColumnConstant;
use Modules\Customer\Models\CustomerProperty;
use Modules\Device\Models\Device;
use Modules\Site\Models\Concerns\SiteAnimalDemographicColumnConstant;
use Modules\Site\Models\SiteAnimalDemographic;
use Modules\Site\Models\SiteLocation;
use Modules\Site\Models\SiteSetting;
use Modules\Site\Models\UdoseRecordAlarm;
use Modules\Site\Models\UdoseRecordFourHour;
use Modules\Site\Models\UdoseRecordHour;
use Modules\Site\Models\UdoseRecordSetting;
use Modules\Site\Models\UdoseRecordTwentyFourHour;

/**
 * @SiteRelations
 *
 * @property-read Device|null $device
 */
trait SiteRelations
{
    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function siteNotes()
    {
        return $this->setConnection('auth_db')
            ->hasMany(Log::class, 'model_id')
            ->with('user')
            ->where('type', 'note')
            ->where('model_type', 'site')
            ->orderByDesc('id');
    }

    public function location(): HasOne
    {
        return $this->hasOne(SiteLocation::class, 'site_id', 'id')->latestOfMany();
    }

    public function latestAlarm(): HasOne
    {
        return $this->hasOne(UdoseRecordAlarm::class, 'site_id')->latestOfMany();
    }

    public function latestFourHour(): HasOne
    {
        return $this->hasOne(UdoseRecordFourHour::class, 'site_id')->latestOfMany();
    }

    public function latestSetting(): HasOne
    {
        return $this->hasOne(UdoseRecordSetting::class, 'site_id')->latestOfMany();
    }

    public function udoseRecordSettings(): HasMany
    {
        return $this->hasMany(UdoseRecordSetting::class, 'site_id', 'id');
    }

    public function latestTwentyFourHour(): HasOne
    {
        return $this->hasOne(UdoseRecordTwentyFourHour::class, 'site_id', 'id')->latestOfMany();
    }

    public function customerProperty(): BelongsTo
    {
        return $this->belongsTo(
            CustomerProperty::class,
            SiteColumnConstant::CUSTOMER_PROPERTY_ID,
            CustomerPropertyColumnConstant::ID
        );
    }

    public function udoseRecordTwentyFourHours(): HasMany
    {
        return $this->hasMany(UdoseRecordTwentyFourHour::class);
    }

    public function udoseRecordHours(): HasMany
    {
        return $this->hasMany(UdoseRecordHour::class);
    }

    public function udoseRecordTwentyFourHoursAverage()
    {
        return $this->hasMany(UdoseRecordTwentyFourHour::class, 'site_id')
            ->where('message_date', '>=', Carbon::now()->subDays(30))
            ->where('nutrient_flow', '!=', 0);
    }

    public function waterPressures(): HasMany
    {
        return $this->hasMany(WaterPressure::class);
    }

    public function siteSettings(): HasMany
    {
        return $this->hasMany(SiteSetting::class, 'site_id');
    }

    public function siteAnimalDemographics(): HasOne
    {
        return $this->hasOne(SiteAnimalDemographic::class, SiteAnimalDemographicColumnConstant::SITE_ID, 'id');
    }
}
