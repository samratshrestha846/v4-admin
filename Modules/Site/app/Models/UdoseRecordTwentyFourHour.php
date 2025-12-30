<?php

declare(strict_types=1);

namespace Modules\Site\Models;

use App\Constants\Constants;
use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use App\Models\Concerns\ColumnConstants\UdoseRecordTwentyFourHourColumnConstant;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @UdoseRecordTwentyFourHour
 *
 * @property int $id
 * @property int $site_id
 * @property int $water_flow
 * @property int $nutrient_flow
 * @property float $pump_runtime
 * @property float|null $rainfall
 * @property int|null $udose_record_setting_id
 * @property int|null $site_supplement_id
 * @property CarbonInterface|null $message_date
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 * @property BelongsTo $udoseRecordSetting
 * @property-read Attribute $messageDate
 * @property SiteSupplement $siteSupplement
 */
class UdoseRecordTwentyFourHour extends Model implements UdoseRecordTwentyFourHourColumnConstant
{
    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::UDOSE_RECORD_TWENTY_FOUR_HOURS;

    protected $fillable = [
        self::SITE_ID,
        self::MESSAGE_DATE,
        self::WATER_FLOW,
        self::NUTRIENT_FLOW,
        self::DOSE_COUNT,
        self::PUMP_RUNTIME,
        self::RAINFALL,
        self::UDOSE_RECORD_SETTING_ID,
        self::SITE_SUPPLEMENT_ID,
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        self::RAINFALL => 'float',
    ];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    public function messageDate(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => Carbon::parse($value)->toDateString()
        );
    }

    public function udoseRecordSetting(): BelongsTo
    {
        return $this->belongsTo(UdoseRecordSetting::class);
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class, 'site_id', 'id');
    }

    public function siteSupplement(): BelongsTo
    {
        return $this->belongsTo(SiteSupplement::class, self::SITE_SUPPLEMENT_ID, SiteSupplement::ID);
    }

    public function getSupplementNamesAttribute(): ?string
    {
        $supplementNames[] = $this->relationLoaded('siteSupplement') ? $this->siteSupplement?->supplement->name : null;

        foreach ($this->siteSupplement?->nutrients ?? [] as $siteSupplementNutrients) {
            $supplementNames[] = $siteSupplementNutrients?->supplement->name ?? null;
        }

        return implode(', ', $supplementNames);
    }
}
