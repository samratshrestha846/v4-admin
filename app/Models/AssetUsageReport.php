<?php

namespace App\Models;

use App\Models\Concerns\ColumnConstants\AssetUsageReportColumnConstant;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $site_id
 * @property CarbonInterface $report_date
 * @property int $active_days
 * @property float $nutrient_flow
 * @property float $adjusted_dosing_rate
 * @property array $monthly_record
 * @property array $active_days_record
 * @property CarbonInterface $created_at
 * @property CarbonInterface $updated_at
 * @property-read \Modules\Site\Models\Site $site
 */
class AssetUsageReport extends Model implements AssetUsageReportColumnConstant
{
    protected $fillable = [
        self::SITE_ID,
        self::REPORT_DATE,
        self::ACTIVE_DAYS,
        self::NUTRIENT_FLOW,
        self::ADJUSTED_DOSING_RATE,
        self::MONTHLY_RECORD,
        self::ACTIVE_DAYS_RECORD,
    ];

    protected $casts = [
        self::REPORT_DATE => 'date',
        self::MONTHLY_RECORD => 'object',
        self::ACTIVE_DAYS_RECORD => 'object',
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(\Modules\Site\Models\Site::class, self::SITE_ID, 'id');
    }
}
