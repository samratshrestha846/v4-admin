<?php

namespace App\Models\CeresTag;

use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use App\Models\Concerns\ColumnConstants\CeresTag\CeresTagPFIDailySummaryColumnConstant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Customer\Models\CustomerProperty;

/**
 * @CeresTagAlert
 */
class CeresTagPFIDailySummary extends Model implements CeresTagPFIDailySummaryColumnConstant
{
    protected $table = DBTables::CERES_TAG_PFI_DAILY_SUMMARIES;

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $fillable = [
        self::ESN,
        self::CUSTOMER_PROPERTY_ID,
        self::OBSERVATION_DATE,
        self::DATA,
    ];

    protected $casts = [self::DATA => 'array'];

    public function customerProperty(): BelongsTo
    {
        return $this->belongsTo(CustomerProperty::class, 'customer_property_id', 'id');
    }

    public function ceresTag(): BelongsTo
    {
        return $this->belongsTo(CeresTagDetail::class, 'esn', CeresTagDetail::ESN);
    }
}
