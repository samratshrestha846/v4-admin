<?php

namespace Modules\Setting\Models;

use App\Enums\DatabaseConnection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Customer\Models\CustomerProperty;
use Modules\Setting\Models\Concerns\ColumnConstants\AgriwebbLivestockColumnConstants;

class AgriwebbLivestock extends Model implements AgriwebbLivestockColumnConstants
{
    protected $connection = DatabaseConnection::MYSQL->value;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        self::FARM_ID,
        self::CUSTOMER_PROPERTY_ID,
        self::BREED,
        self::AGE_CLASS,
        self::TAG_COLOUR,
        self::MANAGEMENT_TAG,
        self::NAME,
        self::HEAD,
        self::WEIGHT_KG_HEAD,
        self::LOAD_AE,
        self::LOAD_AE_PER_HEAD,
        self::REPORTED_PADDOCK_ID,
        self::REPORTED_PADDOCK_NAME,
    ];

    public function customerProperty(): BelongsTo
    {
        return $this->belongsTo(CustomerProperty::class, self::CUSTOMER_PROPERTY_ID, self::ID);
    }
}
