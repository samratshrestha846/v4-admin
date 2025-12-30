<?php

namespace App\Models\Relations;

use App\Models\Rainfall;
use App\Models\TankSetting;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Site\Models\UbotRecordHour;

trait UBotSiteRelations
{
    public function tankSetting(): HasOne
    {
        return $this->hasOne(TankSetting::class, 'site_id');
    }

    public function latestUbotRecordHour(): HasOne
    {
        return $this->hasOne(UbotRecordHour::class, 'site_id')->latest('message_date');
    }

    public function ubotRecordHours(): HasMany
    {
        return $this->hasMany(UbotRecordHour::class, 'site_id');
    }

    public function rainfalls(): HasMany
    {
        return $this->hasMany(Rainfall::class, 'site_id');
    }
}
