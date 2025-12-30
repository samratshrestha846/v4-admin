<?php

declare(strict_types=1);

namespace Modules\Site\Models;

use App\Constants\Constants;
use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use App\Models\Concerns\ColumnConstants\SiteSupplementColumnConstant;
use App\Models\Supplement;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @Site
 *
 * @property int $id
 * @property int $site_id
 * @property int $supplement_id
 * @property int $bulk_bag_weight_kg
 * @property CarbonInterface $message_date
 * @property int $final_solution_volume
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 * @property Supplement $supplement
 * @property Collection|SiteSupplementNutrient[] $nutrients
 */
class SiteSupplement extends Model implements SiteSupplementColumnConstant
{
    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::SITE_SUPPLEMENTS;

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $fillable = [
        self::SITE_ID,
        self::SUPPLEMENT_ID,
        self::BULK_BAG_WEIGHT_IN_KG,
        self::FINAL_SOLUTION_VOLUME,
        self::MESSAGE_DATE,
    ];

    protected $casts = [
        self::MESSAGE_DATE => 'datetime',
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class, self::SITE_ID, 'id');
    }

    public function supplement(): BelongsTo
    {
        return $this->belongsTo(Supplement::class, self::SUPPLEMENT_ID, 'id');
    }

    public function nutrients(): HasMany
    {
        return $this->hasMany(SiteSupplementNutrient::class, SiteSupplementNutrient::SITE_SUPPLEMENT_ID, self::ID);
    }

    public function scopeForDateRange(Builder $builder, ?string $start = null, ?string $end = null): Builder
    {
        if (! is_null($start)) {
            $builder->whereDate(self::CREATED_AT, '>=', $start);
        }
        if (! is_null($end)) {
            $builder->whereDate(self::CREATED_AT, '<=', $end);
        }

        return $builder;
    }

    public function scopeForSiteId(Builder $builder, ?int $siteId = null): Builder
    {
        if (! is_null($siteId)) {
            $builder->where(self::SITE_ID, $siteId);
        }

        return $builder;
    }
}
