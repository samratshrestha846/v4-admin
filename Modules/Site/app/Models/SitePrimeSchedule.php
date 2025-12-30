<?php

namespace Modules\Site\Models;

use App\Enums\DatabaseConnection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Site\Models\Concerns\ColumnConstants\SitePrimeScheduleColumnConstants;

/**
 * @property int $site_id
 */
class SitePrimeSchedule extends Model implements SitePrimeScheduleColumnConstants
{
    protected $connection = DatabaseConnection::MYSQL->value;

    protected $fillable = [self::SITE_ID, self::SCHEDULE_TIME];

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }
}
