<?php

declare(strict_types=1);

namespace Modules\Site\Models;

use App\Constants\Constants;
use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use App\Models\Concerns\ColumnConstants\SiteSupplementNutrientColumnConstant;
use App\Models\Supplement;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @Site
 *
 * @property int $id
 * @property int $site_supplement_id
 * @property int $supplement_id
 * @property CarbonInterface $volume_in_liter
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 */
class SiteSupplementNutrient extends Model implements SiteSupplementNutrientColumnConstant
{
    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::SITE_SUPPLEMENT_NUTRIENTS;

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $fillable = [
        self::SITE_SUPPLEMENT_ID,
        self::SUPPLEMENT_ID,
        self::VOLUME_IN_LITER,
    ];

    public function siteSupplement(): BelongsTo
    {
        return $this->belongsTo(Site::class, self::SITE_SUPPLEMENT_ID, self::ID);
    }

    public function supplement(): BelongsTo
    {
        return $this->belongsTo(Supplement::class, self::SUPPLEMENT_ID, Supplement::ID);
    }
}
