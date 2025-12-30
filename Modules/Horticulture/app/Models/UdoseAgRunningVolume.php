<?php

namespace Modules\Horticulture\Models;

use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UdoseAgRunningVolumeColumnConstant;
use Modules\Horticulture\Models\Concerns\Traits\HasUDoseAgScope;

class UdoseAgRunningVolume extends Model implements UdoseAgRunningVolumeColumnConstant
{
    use HasUDoseAgScope;

    protected $table = DBTables::UDOSE_AG_RUNNING_VOLUMES;

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $fillable = [
        self::UDOSE_AG_ID,
        self::MESSAGE_DATE,
        self::SESSION_ID,
        self::FLOW_MESSAGES,
        self::WATER_FLOW,
        self::FERTILISER_FLOW,
        self::MAX_PRESSURE_IN_20BINS,
    ];

    protected $casts = [
        self::MESSAGE_DATE => 'datetime',
    ];

    public function udoseAg(): BelongsTo
    {
        return $this->belongsTo(UDoseAg::class);
    }
}
