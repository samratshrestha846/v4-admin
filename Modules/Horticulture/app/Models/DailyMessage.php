<?php

namespace Modules\Horticulture\Models;

use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use Database\Factories\HortiCulture\DailyMessageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Horticulture\Models\Concerns\ColumnConstants\DailyMessageColumnConstant;

/**
 * @DailyMessage
 */
class DailyMessage extends Model implements DailyMessageColumnConstant
{
    use HasFactory;

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::UDOSE_AG_DAILY_MESSAGES;

    protected $fillable = [
        self::UDOSE_AG_ID,
        self::MESSAGE_DATE,
        self::LATITUDE,
        self::LONGITUDE,
        self::LOWEST_BATTERY_VOLTAGE,
        self::HIGHEST_BATTERY_VOLTAGE,
        self::HIGHEST_SOLAR_VOLTAGE,
        self::UPTIME_TODAY,
        self::TELEMETRY_MAJOR_VERSION,
        self::TELEMETRY_MINOR_VERSION,
        self::BOARD_FIRMWARE_MAJOR_VERSION,
        self::BOARD_FIRMWARE_MINOR_VERSION,
    ];

    protected $casts = [
        self::MESSAGE_DATE => 'datetime',
    ];

    protected static function newFactory(): DailyMessageFactory
    {
        return DailyMessageFactory::new();
    }

    public function udoseAg(): BelongsTo
    {
        return $this->belongsTo(UDoseAg::class);
    }
}
