<?php

declare(strict_types=1);

namespace Modules\Device\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\Device\Models\DoserUsage;

class DoserUsageUpdated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(
        protected DoserUsage $doserUsage,
        protected DoserUsage $oldValue
    ) {}

    public function getDoserUsage(): DoserUsage
    {
        return $this->doserUsage;
    }

    public function getOldDoserUsageValue(): DoserUsage
    {
        return $this->oldValue;
    }
}
