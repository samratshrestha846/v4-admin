<?php

namespace Modules\Horticulture\Models;

use App\Constants\Constants;
use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Horticulture\Models\Concerns\ColumnConstants\CropColumnConstant;

/**
 * @Crop
 *
 * @property int $id
 * @property string $name
 * @property int $life_span_in_days
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 */
class Crop extends Model implements CropColumnConstant
{
    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::CROPS;

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $fillable = [
        self::NAME,
        self::LIFE_SPAN_IN_DAYS,
    ];

    public function lifeCycle(): HasMany
    {
        return $this->hasMany(CropLifeCycle::class, CropLifeCycle::CROP_ID, 'id');
    }
}
