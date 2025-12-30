<?php

declare(strict_types=1);

namespace Modules\Device\Listeners;

use Modules\Device\Events\DoserUsageUpdated;

class DoserUsageUpdatedListener
{
    public function __construct()
    {
        // Implement constructor logic here if necessary.
    }

    public function handle(DoserUsageUpdated $event): void
    {
        $doserUsage = $event->getDoserUsage();
        $oldValue = $event->getOldDoserUsageValue();
        activity_log('doserUsage', $doserUsage->id, 'update', $doserUsage, $oldValue);
    }
}
