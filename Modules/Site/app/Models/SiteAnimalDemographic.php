<?php

declare(strict_types=1);

namespace Modules\Site\Models;

use App\Constants\Constants;
use App\Enums\DatabaseConnection;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Site\Models\Concerns\SiteAnimalDemographicColumnConstant;

/**
 * @SiteAnimalDemographic
 *
 * @property int $id
 * @property int $site_id
 * @property string $animal_category
 * @property int|null $head_count
 * @property int|null $age
 * @property CarbonInterface $created_at
 * @property CarbonInterface $updated_at
 */
class SiteAnimalDemographic extends Model implements SiteAnimalDemographicColumnConstant
{
    protected $connection = DatabaseConnection::MYSQL->value;

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $fillable = [
        self::SITE_ID,
        self::ANIMAL_CATEGORY,
        self::HEAD_COUNT,
        self::AGE,
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }
}
