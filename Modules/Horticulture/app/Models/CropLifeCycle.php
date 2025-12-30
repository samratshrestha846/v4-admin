<?php

namespace Modules\Horticulture\Models;

use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Horticulture\Models\Concerns\ColumnConstants\CropLifeCycleColumnConstant;

/**
 * @CropLifeCycle
 *
 * @property int $crop_id
 * @property string $crop_stage_name
 * @property int $started_in_days
 * @property int $ended_in_days
 * @property CarbonInterface $created_at
 * @property CarbonInterface $updated_at
 */
class CropLifeCycle extends Model implements CropLifeCycleColumnConstant
{
    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::CROP_LIFE_CYCLES;

    protected $fillable = [
        self::CROP_ID,
        self::CROP_STAGE_NAME,
        self::STARTED_IN_DAYS,
        self::ENDED_IN_DAYS,
    ];

    public function crop(): BelongsTo
    {
        return $this->belongsTo(Crop::class, self::CROP_ID, 'id');
    }
}
