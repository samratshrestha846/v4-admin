<?php

namespace Modules\Customer\Models\CustomerPropertySetting;

use App\Concerns\Database\Customer\HasCustomerScope;
use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerPropertySettingColumnConstant;
use Modules\Customer\Models\CustomerProperty;

/**
 * @CustomerProperty
 *
 * @property int $id
 * @property string $key
 * @property string $value
 * @property int $customer_property_id
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 */
class CustomerPropertySetting extends Model implements CustomerPropertySettingColumnConstant
{
    use HasCustomerScope;
    use HasFactory;

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::CUSTOMER_PROPERTY_SETTINGS;

    protected $fillable = [
        self::KEY,
        self::VALUE,
        self::CUSTOMER_PROPERTY_ID,
    ];

    protected $casts = [
    ];

    public function customerProperty(): BelongsTo
    {
        return $this->belongsTo(CustomerProperty::class, self::CUSTOMER_PROPERTY_ID, 'id');
    }
}
