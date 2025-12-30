<?php

namespace Modules\Customer\Models\CustomerPropertySetting;

use App\Concerns\Database\Customer\HasCustomerScope;
use App\Constants\DBTables;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerPropertySettingLookupColumnConstant;
use stdClass;

/**
 * @CustomerProperty
 *
 * @property int $id
 * @property string $key
 * @property stdClass $settings
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 */
class CustomerPropertySettingLookUp extends Model implements CustomerPropertySettingLookupColumnConstant
{
    use HasCustomerScope;
    use HasFactory;

    protected $table = DBTables::LOOKUP_CUSTOMER_PROPERTY_SETTINGS;

    protected $fillable = [
        self::KEY,
        self::GROUP,
        self::LABEL,
        self::SETTINGS,
    ];

    protected $casts = [
        self::SETTINGS => 'object',
    ];
}
