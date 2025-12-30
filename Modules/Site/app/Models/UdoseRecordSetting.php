<?php

declare(strict_types=1);

namespace Modules\Site\Models;

use App\Constants\Constants;
use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use App\Models\Concerns\ColumnConstants\UdoseRecordSettingColumnConstant;
use App\Models\Site;
use App\Models\Supplement;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @UdoseRecordSetting
 *
 * @property int $id
 * @property int $site_id
 * @property int $water_meter_ppl_or_lpp
 * @property int $nutrient_meter_ppl
 * @property int $dosing_mode
 * @property int $nutrient_probe_mode
 * @property int $conductivity_probe_mode
 * @property int $telemetry_mode
 * @property int $trigger_point
 * @property int $target_dose
 * @property float $dose_runtime
 * @property int $max_pump_runtime
 * @property int $ml_while_pump_off_alarm
 * @property int $nutrient_tank_capacity
 * @property int $nutrient_tank_height
 * @property int $nutrient_tank_current_level
 * @property int $conductivity_skip_level
 * @property int $conductivity_alarm_level
 * @property int $conductivity_skip_limit
 * @property int $supplement_id
 * @property int $external_device_id
 * @property float $nutrient_concentration
 * @property int $livestock_count
 * @property int $telemetry_major_version
 * @property int $board_firmware_year
 * @property int $board_firmware_month
 * @property int $board_firmware_day
 * @property int $water_flow_unit
 * @property int $water_flow_limit_per_hr
 * @property int $recent_startup
 * @property int|null $site_supplement_id
 * @property int|null $supplement_density
 * @property CarbonInterface|null $message_date
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 * @property-read string|null $supplement_name
 * @property-read Attribute $messageDate
 * @property BelongsTo $site
 * @property BelongsTo $supplement
 */
class UdoseRecordSetting extends Model implements UdoseRecordSettingColumnConstant
{
    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::UDOSE_RECORD_SETTINGS;

    protected $fillable = [
        self::WATER_METER_PPL_OR_LPP,
        self::NUTRIENT_METER_PPL,
        self::DOSING_MODE,
        self::NUTRIENT_PROBE_MODE,
        self::CONDUCTIVITY_PROBE_MODE,
        self::TELEMETRY_MODE,
        self::TRIGGER_POINT,
        self::TARGET_DOSE,
        self::DOSE_RUNTIME,
        self::MAX_PUMP_RUNTIME,
        self::ML_WHILE_PUMP_OFF_ALARM,
        self::NUTRIENT_TANK_CAPACITY,
        self::NUTRIENT_TANK_HEIGHT,
        self::NUTRIENT_TANK_CURRENT_LEVEL,
        self::CONDUCTIVITY_SKIP_LEVEL,
        self::CONDUCTIVITY_ALARM_LEVEL,
        self::CONDUCTIVITY_SKIP_LIMIT,
        self::SUPPLEMENT_ID,
        self::NUTRIENT_CONCENTRATION,
        self::LIVESTOCK_COUNT,
        self::TELEMETRY_MAJOR_VERSION,
        self::BOARD_FIRMWARE_YEAR,
        self::BOARD_FIRMWARE_MONTH,
        self::BOARD_FIRMWARE_DAY,
        self::WATER_FLOW_UNIT,
        self::WATER_FLOW_LIMIT_PER_HR,
        self::RECENT_STARTUP,
        self::SITE_ID,
        self::MESSAGE_DATE,
        self::EXTERNAL_DEVICE_ID,
        self::SITE_SUPPLEMENT_ID,
        self::SUPPLEMENT_DENSITY,
    ];

    protected $hidden = [
        self::CREATED_AT,
        self::UPDATED_AT,
    ];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $appends = [
        'supplement_name',
    ];

    public function messageDate(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => Carbon::parse($value)->toISOString()
        );
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function getSupplementNameAttribute(): ?string
    {
        $supplementNames[] = $this->relationLoaded('siteSupplement') ? $this->siteSupplement?->supplement->name : null;

        foreach ($this->siteSupplement?->nutrients ?? [] as $siteSupplementNutrients) {
            $supplementNames[] = $siteSupplementNutrients?->supplement->name ?? null;
        }

        return implode(', ', $supplementNames);
    }

    public function supplement(): BelongsTo
    {
        return $this->belongsTo(Supplement::class, self::EXTERNAL_DEVICE_ID);
    }

    public function siteSupplement(): BelongsTo
    {
        return $this->belongsTo(SiteSupplement::class, self::SITE_SUPPLEMENT_ID, SiteSupplement::ID);
    }
}
