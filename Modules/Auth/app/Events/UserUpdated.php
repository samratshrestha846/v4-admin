<?php

declare(strict_types=1);

namespace Modules\Auth\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\Auth\Models\User;

class UserUpdated
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(
        protected User $newValue,
        protected User $oldValue
    ) {}

    public function getNewValue(): User
    {
        return $this->newValue;
    }

    public function getOldValue(): User
    {
        return $this->oldValue;
    }
}
