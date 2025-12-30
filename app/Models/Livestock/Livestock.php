<?php

namespace App\Models\Livestock;

use App\Constants\DBTables;
use App\Models\Concerns\ColumnConstants\Livestock\LivestockColumnConstants;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;

/**
 * @Livestock
 *
 * @property int $id
 * @property string $name
 * @property float $emission_factor
 * @property float $per_day_water_consumption_in_liter
 * @property float $ae_to_dse_factor
 * @property bool $is_standard_ae_to_dse_factor
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 */
class Livestock extends Model implements LivestockColumnConstants
{
    protected $table = DBTables::LIVESTOCKS;

    protected $fillable = [
        self::NAME,
        self::EMISSION_FACTOR,
        self::PER_DAY_WATER_CONSUMPTION_IN_LITER,
        self::AE_TO_DSE_FACTOR,
        self::IS_STANDARD_AE_TO_DSE_FACTOR,
    ];
}
