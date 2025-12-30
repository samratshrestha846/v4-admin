<?php

declare(strict_types=1);

namespace Modules\Auth\Repositories\User;

use App\Constants\Status;
use App\Exceptions\BadCredentialException;
use App\Repositories\BaseDBRepository;
use Illuminate\Database\Eloquent\Builder;
use Modules\Auth\Models\User;

class UserRepository extends BaseDBRepository implements UserRepositoryInterface
{
    public function getAuthenticatingUser(string $username): User
    {
        $user = $this->model()->where(function (Builder $builder) use ($username) {
            $builder->where('email', $username)
                ->orWhere('email2', $username);
        })->where('status', Status::ACTIVE)->first();

        if (! $user) {
            throw new BadCredentialException(trans('auth.incorrect_credential'));
        }

        return $user->load(['roles.permissions', 'permissions', 'customer', 'preferences', 'customerProperties']);
    }

    protected function model(): User
    {
        return new User;
    }

    public function getByName(string $name): ?User
    {
        return $this->model()->whereRaw(
            "CONCAT(`first_name`,' ', `last_name`) = ?",
            [sprintf('%s', $name)]
        )->first();
    }
}
