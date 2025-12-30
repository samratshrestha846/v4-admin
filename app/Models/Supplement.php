<?php

namespace App\Models;

use App\Constants\Constants;
use App\Models\Concerns\ColumnConstants\Supplement\SupplementColumnConstant;
use App\Observers\SupplementObserver;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $external_device_id
 * @property string $name
 * @property string $slug
 * @property object $nutrition
 * @property int $density
 * @property float $methane_reducing_factor
 * @property bool $is_active
 * @property int $standard_concentration
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 */
class Supplement extends Model implements SupplementColumnConstant
{
    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $fillable = [
        self::NAME,
        self::SLUG,
        self::NUTRITION,
        self::DENSITY,
        self::IS_ACTIVE,
        self::EXTERNAL_DEVICE_ID,
        self::METHANE_REDUCING_FACTOR,
        self::STANDARD_CONCENTRATION,
    ];

    protected $casts = [
        self::NUTRITION => 'object',
        self::IS_ACTIVE => 'boolean',
    ];

    public static function boot(): void
    {
        parent::boot();
        self::observe(SupplementObserver::class);
    }

    public function scopeActive(Builder $query, ?bool $isActive = null): Builder
    {
        if (! is_null($isActive)) {
            return $query->where(self::IS_ACTIVE, $isActive);
        }

        return $query;
    }
}
