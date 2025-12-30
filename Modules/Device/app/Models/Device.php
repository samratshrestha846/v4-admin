<?php

declare(strict_types=1);

namespace Modules\Device\Models;

use App\Constants\Constants;
use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceColumnConstant;
use Modules\Device\Models\Relations\DeviceRelations;
use Modules\Device\Observers\Device\DeviceObserver;
use Spatie\Tags\HasTags;

/**
 * @Device
 *
 * @property int $id
 * @property int $device_configuration_id
 * @property string $gateway_modem_number
 * @property string $serial_number
 * @property string $telemetry
 * @property int $stock_type_id
 * @property object $status_updated_by
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 * @property string|null $latitude
 * @property string|null $longitude
 * @property string|null $location_updated_at
 * @property bool $is_refurbished
 * @property bool $has_telemetry
 * @property bool $has_flow_meter
 * @property string|null $variant
 */
class Device extends Model implements DeviceColumnConstant
{
    use DeviceRelations;
    use HasFactory;
    use HasTags;

    protected $connection = DatabaseConnection::MYSQL->value;

    /**
     * @var int|mixed
     */
    protected $table = DBTables::DEVICES;

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    /**
     * @var mixed|string
     */
    protected $fillable = [
        self::DEVICE_CONFIGURATION_ID,
        self::GATEWAY_MODEM_NUMBER,
        self::SERIAL_NUMBER,
        self::TELEMETRY,
        self::EXTRAS,
        self::STOCK_TYPE_ID,
        self::STATUS_UPDATED_BY,
        self::LATITUDE,
        self::LONGITUDE,
        self::LOCATION_UPDATED_AT,
        self::HAS_TELEMETRY,
        self::HAS_FLOW_METER,
        self::IS_REFURBISHED,
        self::VARIANT,
    ];

    protected $casts = [
        self::EXTRAS => 'array',
        self::STATUS_UPDATED_BY => 'object',
        self::HAS_TELEMETRY => 'boolean',
        self::HAS_FLOW_METER => 'boolean',
        self::IS_REFURBISHED => 'boolean',
    ];

    public static function boot(): void
    {
        parent::boot();
        self::observe(DeviceObserver::class);
    }

    public function stockType(): BelongsTo
    {
        return $this->belongsTo(StockType::class, self::STOCK_TYPE_ID, 'id');
    }
}
