<?php

declare(strict_types=1);

namespace Modules\Auth\Repositories\UserVerification;

use App\Repositories\BaseDBRepository;
use Illuminate\Database\Eloquent\Model;
use Modules\Auth\Models\UserVerification;

/**
 * @UserVerificationRepository
 */
class UserVerificationRepository extends BaseDBRepository
{
    public function create(array $data): UserVerification|Model
    {
        return $this->model()->newQuery()->create($data);
    }

    protected function model(): UserVerification
    {
        return new UserVerification;
    }

    public function findOneWhere(array $attributes): UserVerification|Model|null
    {
        $model = $this->model();
        foreach ($attributes as $column => $attribute) {
            $model = $model->where($column, $attribute);
        }

        return $model->newQuery()->orderByDesc('id')->first();
    }
}
