<?php

namespace Modules\Horticulture\Models;

use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UdoseAgStartMessageColumnConstant;
use Modules\Horticulture\Models\Concerns\Traits\HasUDoseAgScope;

class UdoseAgStartMessage extends Model implements UdoseAgStartMessageColumnConstant
{
    use HasUDoseAgScope;

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::UDOSE_AG_START_MESSAGES;

    protected $fillable = [
        self::UDOSE_AG_ID,
        self::MESSAGE_DATE,
        self::LATITUDE,
        self::LONGITUDE,
        self::CURRENT_TANK_PRESSURE,
        self::CURRENT_BATTERY_VOLTAGE,
        self::FERTIGATION_RUN,
    ];

    protected $casts = [
        self::MESSAGE_DATE => 'datetime',
    ];

    public function udoseAg(): BelongsTo
    {
        return $this->belongsTo(UDoseAg::class);
    }
}
