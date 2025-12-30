<?php

namespace Modules\Horticulture\Models\Concerns\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Modules\Horticulture\Models\UDoseAg;

class UDoseAgScope implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        $user = auth()?->user();
        if (auth()->id() && ! $user?->isDITMember()) {
            $udoseAgIds = UDoseAg::where(
                UdoseAg::CUSTOMER_ID, $user->customer_id
            )->pluck('id')->toArray();

            $builder->whereIn('udose_ag_id', $udoseAgIds);

        }
    }
}
