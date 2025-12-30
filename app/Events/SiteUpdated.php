<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\Site\Models\Site;

/**
 * @SiteUpdated
 */
class SiteUpdated
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(protected Site $site, protected Site $oldValue, protected Authenticatable $user) {}

    public function getSite(): Site
    {
        return $this->site;
    }

    public function getOldSiteValue(): Site
    {
        return $this->oldValue;
    }

    public function getUser(): Authenticatable
    {
        return $this->user;
    }
}
