<?php

declare(strict_types=1);

namespace Modules\Device\Models;

use App\Constants\Constants;
use App\Enums\DatabaseConnection;
use App\Models\Log;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\Device\Models\Concerns\ColumnConstants\DoserUsageColumnConstant;

/**
 * @DoserUsage
 *
 * @property int $id
 * @property int $device_id
 * @property float $dose_count
 * @property int $nutrient_in_litre
 * @property int $water_in_litre
 * @property int $pump_in_second
 * @property CarbonInterface $created_at
 * @property CarbonInterface $updated_at
 */
class DoserUsage extends Model implements DoserUsageColumnConstant
{
    protected $connection = DatabaseConnection::MYSQL->value;

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $fillable = [
        self::DEVICE_ID,
        self::DOSE_COUNT,
        self::PUMP_SECOND,
        self::WATER_IN_LITRE,
        self::NUTRIENT_IN_LITRE,
    ];

    public function log(): MorphMany
    {
        return $this->morphMany(Log::class, 'model')
            ->where('type', 'update');
    }
}
