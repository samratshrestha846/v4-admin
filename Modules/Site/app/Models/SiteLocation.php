<?php

declare(strict_types=1);

namespace Modules\Site\Models;

use App\Constants\Constants;
use App\Enums\DatabaseConnection;
use App\Models\Concerns\ColumnConstants\SiteLocationColumnConstant;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Device\Models\Device;

/**
 * @Site
 *
 * @property int $id
 * @property int $site_id
 * @property int $device_id
 * @property string $action
 * @property string|null $latitude
 * @property string|null $longitude
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 * @property CarbonInterface|null $msg_original_date
 */
class SiteLocation extends Model implements SiteLocationColumnConstant
{
    protected $connection = DatabaseConnection::MYSQL->value;

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected $casts = [self::PERFORMER => 'object'];

    protected $fillable = [
        self::SITE_ID,
        self::DEVICE_ID,
        self::LATITUDE,
        self::LONGITUDE,
        self::ACTION,
        self::MSG_ORIGINAL_DATE,
        self::PERFORMER,
    ];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    public function getMsgOriginalDateAttribute()
    {
        return Carbon::parse($this->attributes['msg_original_date'])->toISOString();
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class, self::SITE_ID, 'id');
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class, self::DEVICE_ID, 'id');
    }
}
