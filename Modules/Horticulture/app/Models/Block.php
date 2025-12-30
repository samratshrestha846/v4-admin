<?php

namespace Modules\Horticulture\Models;

use App\Concerns\Database\Customer\HasCustomerPropertyScope;
use App\Constants\Constants;
use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use Database\Factories\HortiCulture\BlockFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\Customer\Models\CustomerProperty;
use Modules\Horticulture\Models\Concerns\ColumnConstants\BlockColumnConstant;

/**
 * @Block
 *
 * @property int $id
 * @property string $name
 * @property float $area_in_hectares
 * @property string $paddock_id
 * @property int $customer_property_id
 */
class Block extends Model implements BlockColumnConstant
{
    use HasCustomerPropertyScope;
    use HasFactory;

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::BLOCKS;

    protected $fillable = [
        self::NAME,
        self::AREA_IN_HECTARES,
        self::PADDOCK_ID,
        self::CUSTOMER_PROPERTY_ID,
    ];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected static function newFactory(): BlockFactory
    {
        return BlockFactory::new();
    }

    public function customerProperty(): BelongsTo
    {
        return $this->belongsTo(CustomerProperty::class, self::CUSTOMER_PROPERTY_ID, 'id');
    }

    public function paddock(): BelongsTo
    {
        return $this->belongsTo(Paddock::class, self::PADDOCK_ID, 'id');
    }

    public function subBlocks(): HasMany
    {
        return $this->hasMany(SubBlock::class, SubBlock::BLOCK_ID, 'id');
    }

    public function crops(): MorphMany
    {
        return $this->morphMany(BlockCrop::class, 'cropable');
    }
}
