<?php

declare(strict_types=1);

namespace Modules\Auth\Repositories\User;

use App\Repositories\BaseDBRepositoryInterface;
use Modules\Auth\Models\User;

interface UserRepositoryInterface extends BaseDBRepositoryInterface
{
    public function getByName(string $name): ?User;
}
