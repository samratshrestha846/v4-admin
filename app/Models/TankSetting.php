<?php

namespace App\Models;

use App\Constants\Constants;
use App\Constants\DBTables;
use App\Models\Concerns\ColumnConstants\TankSettingColumnConstant;
use Illuminate\Database\Eloquent\Model;

/**
 * @TankSetting
 *
 * @property int $id
 * @property int $site_id
 * @property float $tank_capacity
 * @property float $tank_height
 * @property float $diameter
 * @property float $density
 */
class TankSetting extends Model implements TankSettingColumnConstant
{
    protected $table = DBTables::TANK_SETTINGS;

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $fillable = [
        self::SITE_ID,
        self::TANK_CAPACITY,
        self::TANK_HEIGHT,
        self::DIAMETER,
        self::DENSITY,
    ];
}
