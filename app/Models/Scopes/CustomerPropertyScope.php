<?php

namespace App\Models\Scopes;

use App\Enums\DatabaseConnection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\DB;
use Modules\Customer\Models\CustomerProperty;

class CustomerPropertyScope implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        $user = auth()?->user();
        if (auth()->id() && ! $user?->isDITMember()) {
            $customerPropertyIds = DB::connection(DatabaseConnection::AUTH_DB->value)->table('customer_property_users')->where(
                'user_id',
                auth()->id()
            )->pluck('customer_property_id')->toArray();
            if ($user?->isStationManager()) {
                $builder->whereIn('customer_property_id', $customerPropertyIds);

                return;
            }
            $customerPropertyIds = CustomerProperty::where('customer_id', auth()->user()->customer_id)->get()->pluck('id')->toArray();
            $builder->whereIn('customer_property_id', $customerPropertyIds);

        }
    }
}
