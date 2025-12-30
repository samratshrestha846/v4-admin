<?php

namespace Modules\Customer\Models;

use App\Constants\Constants;
use App\Enums\DatabaseConnection;
use App\Models\Supplement;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerSubscriptionColumnConstant;

/**
 * @CustomerSubscription
 *
 * @property int $id
 * @property int $customer_property_id
 * @property int $supplement_id
 * @property float $cost_per_ltr
 * @property bool $is_active
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 * @property-read Supplement $supplement
 */
class CustomerSubscription extends Model implements CustomerSubscriptionColumnConstant
{
    protected $connection = DatabaseConnection::MYSQL->value;

    protected $fillable = [
        self::CUSTOMER_PROPERTY_ID,
        self::SUPPLEMENT_ID,
        self::COST_PER_LTR,
        self::IS_ACTIVE,
    ];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    public function supplement(): BelongsTo
    {
        return $this->belongsTo(Supplement::class, self::SUPPLEMENT_ID);
    }
}
