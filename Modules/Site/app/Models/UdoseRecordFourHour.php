<?php

declare(strict_types=1);

namespace Modules\Site\Models;

use App\Constants\Constants;
use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use App\Models\Concerns\ColumnConstants\UdoseRecordFourHourColumnConstant;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

/**
 * @UdoseRecordFourHour
 *
 * @property int $id
 * @property int $site_id
 * @property int $highest_conductivity
 * @property int $lowest_conductivity
 * @property int $water_temperature
 * @property int $nutrient_tank_level
 * @property int $tank_level_percent
 * @property int $target_dose
 * @property int $trigger_point
 * @property int $error_code
 * @property int $doses_skipped_in_four_hours
 * @property int $leakage_in_four_hours
 * @property CarbonInterface|null $message_date
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 * @property-read Attribute $messageDate
 */
class UdoseRecordFourHour extends Model implements UdoseRecordFourHourColumnConstant
{
    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::UDOSE_RECORD_FOUR_HOURS;

    protected $fillable = [
        self::SITE_ID,
        self::HIGHEST_CONDUCTIVITY,
        self::LOWEST_CONDUCTIVITY,
        self::WATER_TEMPERATURE,
        self::NUTRIENT_TANK_LEVEL,
        self::TANK_LEVEL_PERCENT,
        self::TARGET_DOSE,
        self::TRIGGER_POINT,
        self::ERROR_CODE,
        self::DOSES_SKIPPED_IN_FOUR_HOURS,
        self::LEAKAGE_IN_FOUR_HOURS,
        self::MESSAGE_DATE,
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    public function messageDate(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => Carbon::parse($value)->toISOString()
        );
    }
}
