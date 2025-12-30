<?php

namespace App\Models\Relations;

use App\Models\Concerns\ColumnConstants\ReferrerColumnConstant;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Auth\Models\Concerns\ColumnConstants\UserColumnConstant;
use Modules\Auth\Models\User;

/**
 * Trait ReferrerRelations
 */
trait ReferrerRelations
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, ReferrerColumnConstant::USER_ID, UserColumnConstant::ID);
    }
}
