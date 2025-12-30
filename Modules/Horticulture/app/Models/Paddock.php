<?php

namespace Modules\Horticulture\Models;

use App\Concerns\Database\Customer\HasCustomerPropertyScope;
use App\Constants\Constants;
use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use Carbon\CarbonInterface;
use Database\Factories\HortiCulture\PaddockFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Customer\Models\Customer;
use Modules\Customer\Models\CustomerProperty;
use Modules\Horticulture\Models\Concerns\ColumnConstants\PaddockColumnConstant;

/**
 * @Paddock
 *
 * @property int $id
 * @property string $name
 * @property float $area_in_hectare
 * @property string $region
 * @property int $customer_id
 * @property int $customer_property_id
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 */
class Paddock extends Model implements PaddockColumnConstant
{
    use HasCustomerPropertyScope;
    use HasFactory;

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::PADDOCKS;

    protected $fillable = [
        self::NAME,
        self::AREA_IN_HECTARE,
        self::CUSTOMER_ID,
        self::CUSTOMER_PROPERTY_ID,
    ];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected static function newFactory(): PaddockFactory
    {
        return PaddockFactory::new();
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, self::CUSTOMER_ID, 'id');
    }

    public function customerProperty(): BelongsTo
    {
        return $this->belongsTo(CustomerProperty::class, self::CUSTOMER_PROPERTY_ID, 'id');
    }

    public function blocks(): HasMany
    {
        return $this->hasMany(Block::class, Block::PADDOCK_ID, 'id');
    }
}
