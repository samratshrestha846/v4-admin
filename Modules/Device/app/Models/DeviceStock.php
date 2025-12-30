<?php

declare(strict_types=1);

namespace Modules\Device\Models;

use App\Constants\Constants;
use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Auth\Models\Concerns\ColumnConstants\UserColumnConstant;
use Modules\Auth\Models\User;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceColumnConstant;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceStockColumnConstant;
use Modules\Device\Models\Concerns\ColumnConstants\StockTypeColumnConstant;

/**@DeviceStock
 * @property int $id
 * @property int $device_id
 * @property int $stock_type_id
 * @property int $user_id
 * @property string $remarks
 * @property CarbonInterface $created_at
 */
class DeviceStock extends Model implements DeviceStockColumnConstant
{
    public $timestamps = false;

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::DEVICE_STOCKS;

    protected $fillable = [
        self::DEVICE_ID,
        self::STOCK_TYPE_ID,
        self::REMARKS,
        self::STATUS_UPDATED_BY,
        self::STOCK_TYPE_NAME,
        'created_at',
    ];

    protected $casts = [
        self::STATUS_UPDATED_BY => 'object',
    ];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $appends = [
        'slug',
        'name',
    ];

    protected $hidden = ['stock'];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($model) {
            $model->created_at = Carbon::now();
        });
    }

    public function stock(): BelongsTo
    {
        return $this->belongsTo(StockType::class, self::STOCK_TYPE_ID, StockTypeColumnConstant::ID);
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class, self::DEVICE_ID, DeviceColumnConstant::ID);
    }

    public function user(): BelongsTo
    {
        return $this->setConnection('auth_db')
            ->belongsTo(User::class)
            ->select([
                UserColumnConstant::ID,
                UserColumnConstant::FIRST_NAME,
                UserColumnConstant::LAST_NAME,
                UserColumnConstant::EMAIL,
            ]);
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->stock?->name,
        );
    }

    protected function slug(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->stock?->slug,
        );
    }

    protected function createdAt(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => Carbon::parse($value)->toISOString(),
        );
    }
}
