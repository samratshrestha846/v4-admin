<?php

declare(strict_types=1);

namespace Modules\Auth\Listeners;

use Modules\Auth\Events\UserUpdated;

class UserUpdatedListener
{
    public function __construct() {}

    public function handle(UserUpdated $event): void
    {
        $user = $event->getNewValue();
        $oldValue = $event->getOldValue();
        activity_log('user', $user->id, 'update', $user->refresh(), $oldValue);
    }
}
