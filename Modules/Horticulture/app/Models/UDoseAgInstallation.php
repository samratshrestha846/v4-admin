<?php

namespace Modules\Horticulture\Models;

use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Auth\Models\User;
use Modules\Device\Models\Device;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgInstallationColumnConstant;

class UDoseAgInstallation extends Model implements UDoseAgInstallationColumnConstant
{
    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::UDOSE_AG_INSTALLATIONS;

    public const ACTION_TYPE_INSTALLED = 'installed';

    public const ACTION_TYPE_REMOVED = 'removed';

    protected $fillable = [
        self::DEVICE_ID,
        self::CUSTOMER_ID,
        self::ACTION,
        self::PERFORMER_ID,
    ];

    public function performer(): BelongsTo
    {
        return $this->belongsTo(User::class, self::PERFORMER_ID, User::ID);
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class, self::DEVICE_ID);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, self::CUSTOMER_ID);
    }
}
