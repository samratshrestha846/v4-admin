<?php

declare(strict_types=1);

namespace Modules\Auth\Concern\Logout;

use Modules\Auth\Models\User;

trait ExpireTokens
{
    public function expireTokens(User $user): void
    {
        $user->tokens()->delete();
    }
}
