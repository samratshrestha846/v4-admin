<?php

declare(strict_types=1);

namespace Modules\Auth\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\Auth\Models\User;

class UserCreated
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(
        protected User $user,
        protected ?array $roleIds,
        protected string $password,
        protected string $emailToDumpAutomatedMails = ''
    ) {}

    public function getUser(): User
    {
        return $this->user;
    }

    public function getRoleIds(): array
    {
        return $this->roleIds;
    }

    public function getTemporaryPassword(): string
    {
        return $this->password;
    }

    public function getEmailToDumpAutomatedMails(): string
    {
        return $this->emailToDumpAutomatedMails;
    }
}
