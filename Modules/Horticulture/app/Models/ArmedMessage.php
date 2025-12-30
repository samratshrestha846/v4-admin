<?php

namespace Modules\Horticulture\Models;

use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Horticulture\Models\Concerns\ColumnConstants\ArmedMessageColumnConstant;

class ArmedMessage extends Model implements ArmedMessageColumnConstant
{
    protected $table = DBTables::UDOSE_AG_ARMED_MESSAGES;

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $fillable = [
        self::UDOSE_AG_ID,
        self::MESSAGE_DATE,
        self::MINIMUM_FLOWRATE,
        self::PREFERT_MINUTES,
        self::PREFERT_UNITS,
        self::PREFERT_VOLUME,
        self::FERTIGATION_DURATION_MINUTES,
        self::FERTIGATION_VOLUME_LITRES,
        self::WARNING_CODE,
    ];

    protected $casts = [
        self::MESSAGE_DATE => 'datetime',
    ];

    public function udoseAg(): BelongsTo
    {
        return $this->belongsTo(UDoseAg::class);
    }
}
