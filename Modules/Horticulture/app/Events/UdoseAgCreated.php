<?php

namespace Modules\Horticulture\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\Horticulture\Models\UDoseAg;

class UdoseAgCreated
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(protected UdoseAg $udoseAg, protected Authenticatable $user)
    {
        //
    }

    public function getUdoseAg(): UdoseAg
    {
        return $this->udoseAg;
    }

    public function getUser(): Authenticatable
    {
        return $this->user;
    }
}
