<?php

namespace App\Models\Relations;

use App\Models\Concerns\ColumnConstants\SaleColumnConstant;
use App\Models\Referrer;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Customer\Models\Customer;

/**
 * Trait SaleRelations
 */
trait SaleRelations
{
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, SaleColumnConstant::CUSTOMER_ID, 'id');
    }

    public function referrer(): BelongsTo
    {
        return $this->belongsTo(Referrer::class, SaleColumnConstant::REFERRER_ID, 'id');
    }
}
