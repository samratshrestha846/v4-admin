<?php

namespace Modules\Horticulture\Models;

use App\Constants\Constants;
use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Modules\Horticulture\Models\Concerns\ColumnConstants\FertilizerColumnConstant;

/**
 * @Crop
 *
 * @property int $id
 * @property string $name
 * @property object $nutrition_combination
 * @property bool $is_active
 * @property float $water_mass
 * @property float $fertilizer_mass
 * @property float $solution_volume
 * @property float $solution_weight
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 */
class Fertilizer extends Model implements FertilizerColumnConstant
{
    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::FERTILIZERS;

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $fillable = [
        self::NAME,
        self::NUTRITION_COMBINATION,
        self::IS_ACTIVE,
        self::WATER_MASS,
        self::FERTILIZER_MASS,
        self::SOLUTION_VOLUME,
        self::SOLUTION_WEIGHT,
    ];

    protected $casts = [
        self::NUTRITION_COMBINATION => 'object',
        self::IS_ACTIVE => 'boolean',
        self::WATER_MASS => 'float',
        self::FERTILIZER_MASS => 'float',
        self::SOLUTION_VOLUME => 'float',
        self::SOLUTION_WEIGHT => 'float',
    ];
}
