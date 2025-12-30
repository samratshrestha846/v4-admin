<?php

namespace App\Models\CeresTag;

use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Customer\Models\CustomerProperty;

class CeresTagObservation extends Model
{
    protected $table = DBTables::CERESTAG_OBSERVATIONS;

    protected $connection = DatabaseConnection::MYSQL->value;

    protected $casts = ['data' => 'array'];

    public function customerProperty(): BelongsTo
    {
        return $this->belongsTo(CustomerProperty::class, 'customer_property_id', 'id');
    }

    public function ceresTag(): BelongsTo
    {
        return $this->belongsTo(CeresTagDetail::class, 'esn', CeresTagDetail::ESN);
    }
}
