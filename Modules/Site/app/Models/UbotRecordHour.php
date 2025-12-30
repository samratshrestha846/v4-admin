<?php

declare(strict_types=1);

namespace Modules\Site\Models;

use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use App\Models\Concerns\ColumnConstants\UbotRecordHourColumnConstant;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;

/**
 * @UbotRecordHour
 *
 * @property int $id
 * @property float $pressure_reading
 * @property float $battery_voltage
 * @property float $solar_voltage
 * @property float $rainfall
 * @property CarbonInterface $message_date
 * @property CarbonInterface $created_at
 * @property CarbonInterface $updated_at
 */
class UbotRecordHour extends Model implements UbotRecordHourColumnConstant
{
    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::UBOT_RECORD_HOURS;

    protected $fillable = [
        self::SITE_ID,
        self::PRESSURE_READING,
        self::TANK_LEVEL,
        self::BATTERY_VOLTAGE,
        self::SOLAR_VOLTAGE,
        self::RAINFALL,
        self::MESSAGE_DATE,
    ];

    protected $casts = [
        self::PRESSURE_READING => 'float',
        self::TANK_LEVEL => 'float',
        self::BATTERY_VOLTAGE => 'float',
        self::SOLAR_VOLTAGE => 'float',
        self::RAINFALL => 'float',
    ];
}
