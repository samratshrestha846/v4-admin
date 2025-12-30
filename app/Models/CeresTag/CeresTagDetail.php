<?php

namespace App\Models\CeresTag;

use App\Concerns\Database\Customer\HasCustomerPropertyScope;
use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use App\Models\Concerns\ColumnConstants\CeresTag\CeresTagColumnConstant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Customer\Models\CustomerProperty;

/**
 * @CeresTagDetail
 */
class CeresTagDetail extends Model implements CeresTagColumnConstant
{
    use HasCustomerPropertyScope;

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = DBTables::CERESTAG_DETAILS;

    protected $fillable = [
        self::CUSTOMER_PROPERTY_ID,
        self::ESN,
        self::VID,
        self::RFID,
        self::BT_MAC,
        self::BRAND,
        self::CHARGE_TYPE,
        self::LINKED_DATE,
        self::FIRST_DATE,
        self::FIRMWARE_VERSION,
        self::LAST_ANIMAL_UPDATED_AT,
        self::LAST_ANIMAL_TAKEN_OFF_AT,
        self::LAST_COMMUNICATED_AT,
    ];

    public function customerProperty(): BelongsTo
    {
        return $this->belongsTo(CustomerProperty::class, self::CUSTOMER_PROPERTY_ID, 'id');
    }

    public function animalUpdates(): HasMany
    {
        return $this->hasMany(CeresTagAnimalUpdate::class, 'ceres_tag_id', 'id');
    }
}
