<?php

namespace Modules\Horticulture\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Modules\Horticulture\Events\UdoseAgCreated;
use Modules\Horticulture\Events\UdoseAgUpdated;
use Modules\Horticulture\Listeners\UdoseAgCreatedListener;
use Modules\Horticulture\Listeners\UdoseAgUpdatedListener;

class EventServiceProvider extends ServiceProvider
{
    /**
     * Indicates if events should be discovered.
     *
     * @var bool
     */
    protected static $shouldDiscoverEvents = true;

    /**
     * The event handler mappings for the application.
     *
     * @var array<string, array<int, string>>
     */
    protected $listen = [
        UdoseAgCreated::class => [
            UdoseAgCreatedListener::class,
        ],
        UdoseAgUpdated::class => [
            UdoseAgUpdatedListener::class,
        ],
    ];

    /**
     * Configure the proper event listeners for email verification.
     */
    protected function configureEmailVerification(): void {}
}
