<?php

namespace Modules\Horticulture\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\Horticulture\Models\UDoseAg;

class UdoseAgUpdated
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(
        protected UDoseAg $uDoseAg,
        protected UDoseAg $oldValue,
        protected Authenticatable $user
    ) {}

    public function getUdoseAg(): UDoseAg
    {
        return $this->uDoseAg;
    }

    public function getOldUdoseAg(): UDoseAg
    {
        return $this->oldValue;
    }

    public function getUser(): Authenticatable
    {
        return $this->user;
    }
}
