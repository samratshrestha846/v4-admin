<?php

namespace Modules\Auth\Models\Concerns\Scopes;

use App\Constants\Status;
use App\Enums\DatabaseConnection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Modules\Auth\Enums\Platform;
use Modules\Auth\Models\Concerns\ColumnConstants\UserColumnConstant;
use Modules\DITConnect\Model\Staff;

trait UserScopes
{
    public function scopeUserId(Builder $query, ?int $userId = null): Builder
    {
        if (! is_null($userId)) {
            return $query->where(UserColumnConstant::ID, $userId);
        }

        return $query;
    }

    public function scopeCustomerId(Builder $query, ?int $customerId = null): Builder
    {
        if (! is_null($customerId)) {
            return $query->where(UserColumnConstant::CUSTOMER_ID, $customerId);
        }

        return $query;
    }

    public function scopeCustomerPropertyId(Builder $query, ?int $customerPropertyId = null): Builder
    {
        if (! is_null($customerPropertyId)) {
            return $query->whereHas('customer.customerProperties', function (Builder $query) use ($customerPropertyId) {
                $query->where('id', $customerPropertyId);
            });
        }

        return $query;
    }

    public function scopeRoleName(Builder $query, ?array $roleId = null): Builder
    {
        if (! is_null($roleId)) {
            $roleUserIds = DB::connection(DatabaseConnection::AUTH_DB->value)
                ->table('model_has_roles')
                ->whereIn('role_id', $roleId)
                ->pluck('model_id');

            $query->whereIn('id', $roleUserIds);
        }

        return $query;
    }

    public function scopeSearch(Builder $query, ?string $search = null): Builder
    {
        if (! is_null($search)) {
            $query->where(UserColumnConstant::EMAIL, 'like', "%$search%")
                ->orWhere(UserColumnConstant::FIRST_NAME, 'like', "%$search%")
                ->orWhere(UserColumnConstant::LAST_NAME, 'like', "%$search%");
        }

        return $query;
    }

    public function scopeStatus(Builder $query, ?int $status = null): Builder
    {
        if (! is_null($status)) {
            return $query->where(UserColumnConstant::STATUS, $status);
        }

        return $query;
    }

    public function scopePlatform(Builder $query, ?Platform $platform = null): Builder
    {
        return $query->when($platform !== null, function ($query) use ($platform) {
            $query->whereJsonContains(UserColumnConstant::PLATFORMS, $platform->value);
            if ($platform === Platform::DIT_CONNECT) {
                /** @var array<int,int> $userIds */
                $userIds = Staff::query()
                    ->where('status', Status::ACTIVE)
                    ->pluck('user_id')
                    ->toArray();

                $query->whereIn('id', $userIds);
            }
        });
    }
}
