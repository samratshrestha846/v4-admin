<?php

declare(strict_types=1);

namespace Modules\Auth\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use stdClass;

class ForgotPassword
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public function __construct(
        public stdClass $passwordReset,
        public string $name
    ) {}

    public function getPasswordReset(): stdClass
    {
        return $this->passwordReset;
    }

    public function getName(): string
    {
        return $this->name;
    }
}
