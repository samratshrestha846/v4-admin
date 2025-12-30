<?php

namespace App\Models\CeresTag;

use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use App\Observers\CeresTag\CeresTagAlertObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Customer\Models\CustomerProperty;

/**
 * @CeresTagAlert
 */
class CeresTagAlert extends Model
{
    protected $table = DBTables::CERESTAG_ALERTS;

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $fillable = [
        'esn',
        'customer_property_id',
        'alert_type',
        'alert_timestamp',
        'latitude',
        'longitude',
    ];

    public static function boot(): void
    {
        parent::boot();
        CeresTagAlert::observe(CeresTagAlertObserver::class);
    }

    public function customerProperty(): BelongsTo
    {
        return $this->belongsTo(CustomerProperty::class, 'customer_property_id', 'id');
    }

    public function ceresTag(): BelongsTo
    {
        return $this->belongsTo(CeresTagDetail::class, 'esn', CeresTagDetail::ESN);
    }
}
