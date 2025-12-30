<?php

namespace App\Models\Scopes;

use App\Enums\DatabaseConnection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\DB;
use Modules\Auth\Models\User;
use Modules\Customer\Models\CustomerProperty;

class CustomerScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     *
     * @return void
     */
    public function apply(Builder $builder, Model $model)
    {
        $user = auth()?->user();
        if (auth()->id() && ! $user?->isDITMember() && ! is_null($user->customer_id)) {
            $customerPropertyIds = DB::connection(DatabaseConnection::AUTH_DB->value)->table('customer_property_users')->where(
                'user_id',
                auth()->id()
            )->pluck('customer_property_id')->toArray();

            if ($user?->isStationManager()) {
                if ($model instanceof CustomerProperty) {
                    $builder->whereIn('customer_properties.id', $customerPropertyIds);

                    return;
                }
                if ($model instanceof User) {
                    $userIds = DB::connection(DatabaseConnection::AUTH_DB->value)->table('customer_property_users')->where(
                        'user_id',
                        auth()->id()
                    )->pluck('user_id')->toArray();
                    $builder->whereIn('users.id', $userIds);
                }

                return;
            }
            $builder->where('customer_id', auth()->user()->customer_id);
        }
    }
}
