<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Site\Models\UdoseRecordAlarm;
use Modules\Site\Models\UdoseRecordFourHour;
use Modules\Site\Models\UdoseRecordHour;
use Modules\Site\Models\UdoseRecordSetting;
use Modules\Site\Models\UdoseRecordTwentyFourHour;

/**
 * @UdoseRecords
 */
trait UdoseRecords
{
    public function setting(): HasOne
    {
        return $this->hasOne(UdoseRecordSetting::class)->orderByDesc('id');
    }

    public function lastUdoseRecordHour(): HasOne
    {
        return $this->hasOne(UdoseRecordHour::class)->latestOfMany();
    }

    public function lastUdoseRecordFourHour(): HasOne
    {
        return $this->hasOne(UdoseRecordFourHour::class)->latestOfMany();
    }

    public function lastUdoseRecordTwentyFourHour(): HasOne
    {
        return $this->hasOne(UdoseRecordTwentyFourHour::class)->orderByDesc('id');
    }

    public function lastUdoseRecordAlarm(): HasOne
    {
        return $this->hasOne(UdoseRecordAlarm::class)->orderByDesc('id');
    }
}
