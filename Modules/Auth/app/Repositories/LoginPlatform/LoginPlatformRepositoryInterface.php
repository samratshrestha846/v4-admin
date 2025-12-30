<?php

declare(strict_types=1);

namespace Modules\Auth\Repositories\LoginPlatform;

use App\Repositories\BaseDBRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Modules\Auth\Models\LoginPlatform;

interface LoginPlatformRepositoryInterface extends BaseDBRepositoryInterface
{
    public function findOneWhere(array $attributes): Model|LoginPlatform|null;
}
