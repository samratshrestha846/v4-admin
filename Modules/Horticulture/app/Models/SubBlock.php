<?php

namespace Modules\Horticulture\Models;

use App\Concerns\Database\Customer\HasCustomerPropertyScope;
use App\Constants\Constants;
use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use Database\Factories\HortiCulture\SubBlockFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\Customer\Models\CustomerProperty;
use Modules\Horticulture\Models\Concerns\ColumnConstants\SubBlockColumnConstant;

/**
 * @Block
 *
 * @property int $id
 * @property string $name
 * @property float $area_in_hectares
 * @property string $block_id
 * @property int $customer_property_id
 */
class SubBlock extends Model implements SubBlockColumnConstant
{
    use HasCustomerPropertyScope;
    use HasFactory;

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::SUB_BLOCKS;

    protected $fillable = [
        self::NAME,
        self::AREA_IN_HECTARES,
        self::BLOCK_ID,
        self::CUSTOMER_PROPERTY_ID,
    ];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected static function newFactory(): SubBlockFactory
    {
        return SubBlockFactory::new();
    }

    public function customerProperty(): BelongsTo
    {
        return $this->belongsTo(CustomerProperty::class, self::CUSTOMER_PROPERTY_ID, 'id');
    }

    public function block(): BelongsTo
    {
        return $this->belongsTo(Block::class, self::BLOCK_ID, 'id');
    }

    public function crops(): MorphMany
    {
        return $this->morphMany(BlockCrop::class, 'cropable');
    }
}
