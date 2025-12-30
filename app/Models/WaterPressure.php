<?php

namespace App\Models;

use App\Constants\Constants;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;

/**
 * @WaterPressure
 *
 * @property int $id
 * @property int $site_id
 * @property float $pressure
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 */
class WaterPressure extends Model
{
    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $fillable = ['site_id', 'pressure'];
}
