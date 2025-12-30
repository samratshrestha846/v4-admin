<?php

namespace Modules\Horticulture\Models;

use App\Concerns\Database\Customer\HasCustomerScope;
use App\Constants\Constants;
use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use Database\Factories\HortiCulture\UDoseAgFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Modules\Customer\Models\Customer;
use Modules\Device\Models\Device;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant;

/**
 * @UDoseAg
 *
 * @property int $id
 * @property int $device_id
 * @property string $name
 * @property string $serial_number
 * @property int $status
 * @property string $trailer_number
 * @property bool $is_alarmed
 * @property bool $is_running
 * @property int $customer_id
 * @property Carbon $installed_at
 */
class UDoseAg extends Model implements UDoseAgColumnConstant
{
    use HasCustomerScope;
    use HasFactory;

    protected $table = DBTables::UDOSE_AGS;

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $fillable = [
        self::DEVICE_ID,
        self::NAME,
        self::SERIAL_NUMBER,
        self::STATUS,
        self::TRAILER_NO,
        self::IS_ALARMED,
        self::IS_RUNNING,
        self::COMMUNICATED_AT,
        self::CUSTOMER_ID,
        self::INSTALLED_AT,
    ];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): UDoseAgFactory
    {
        return UDoseAgFactory::new();
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, self::CUSTOMER_ID, 'id');
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class, self::DEVICE_ID, 'id');
    }

    public function casts(): array
    {
        return [
            self::COMMUNICATED_AT => 'date: Y-m-d H:i:s TZD',
            self::IS_ALARMED => 'bool',
            self::IS_RUNNING => 'bool',
            self::INSTALLED_AT => 'date: Y-m-d H:i:s TZD',
        ];
    }
}
