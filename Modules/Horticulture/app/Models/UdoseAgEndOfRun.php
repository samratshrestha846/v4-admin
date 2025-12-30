<?php

namespace Modules\Horticulture\Models;

use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UdoseAgEndOfRunColumnConstant;
use Modules\Horticulture\Models\Concerns\Traits\HasUDoseAgScope;

class UdoseAgEndOfRun extends Model implements UdoseAgEndOfRunColumnConstant
{
    use HasUDoseAgScope;

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::UDOSE_AG_END_OF_RUNS;

    protected $fillable = [
        self::UDOSE_AG_ID,
        self::MESSAGE_DATE,
        self::SESSION_ID,
        self::PREFERTIGATION_LITRES_WATER,
        self::FERTIGATION_LITRES_WATER,
        self::POST_FERTIGATION_LITRES_WATER,
        self::FERTIGATION_LITRES_FERTILISER,
        self::STOP_REASON,
        self::FINAL_TANK_PRESSURE,
        self::FINAL_BATTERY_VOLTAGE,
        self::TOTAL_RUN_BATTERY_AMP_HOURS,
    ];

    protected $casts = [
        self::MESSAGE_DATE => 'datetime',
    ];

    public function udoseAg(): BelongsTo
    {
        return $this->belongsTo(UDoseAg::class);
    }
}
