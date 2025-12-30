<?php

namespace Modules\Horticulture\Models;

use App\Constants\Constants;
use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Modules\Horticulture\Models\Concerns\ColumnConstants\BlockCropColumnConstant;

/**
 * @Block
 *
 * @property int $id
 * @property string $date_from
 * @property string $date_to
 * @property int $paddock_id
 * @property int $customer_id
 * @property int $crop_id
 */
class BlockCrop extends Model implements BlockCropColumnConstant
{
    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::BLOCK_CROPS;

    protected $fillable = [
        self::DATE_FROM,
        self::DATE_TO,
        self::PADDOCK_ID,
        self::CROP_ID,
        self::NUMBER_OF_PLANTS,
    ];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    public function paddock(): BelongsTo
    {
        return $this->belongsTo(Paddock::class, self::PADDOCK_ID, 'id');
    }

    public function cropable(): MorphTo
    {
        return $this->morphTo('cropable');
    }

    public function crop(): BelongsTo
    {
        return $this->belongsTo(Crop::class, self::CROP_ID, 'id');
    }
}
