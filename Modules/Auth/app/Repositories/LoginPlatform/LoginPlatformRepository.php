<?php

declare(strict_types=1);

namespace Modules\Auth\Repositories\LoginPlatform;

use App\Repositories\BaseDBRepository;
use Illuminate\Database\Eloquent\Model;
use Modules\Auth\Models\LoginPlatform;

class LoginPlatformRepository extends BaseDBRepository implements LoginPlatformRepositoryInterface
{
    public function findOneWhere(array $attributes): Model|LoginPlatform|null
    {
        $query = $this->model()->newQuery();

        foreach ($attributes as $key => $attribute) {
            $query->where($key, $attribute);
        }

        return $query->orderByDesc('id')->first();
    }

    protected function model(): LoginPlatform
    {
        return new LoginPlatform;
    }
}
