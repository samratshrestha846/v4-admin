<?php

namespace Modules\Customer\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Modules\Customer\Events\CustomerCreated;
use Modules\Customer\Events\CustomerUpdated;
use Modules\Customer\Listeners\CustomerCreatedListener;
use Modules\Customer\Listeners\CustomerUpdatedListener;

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
        CustomerCreated::class => [CustomerCreatedListener::class],
        CustomerUpdated::class => [CustomerUpdatedListener::class],
    ];

    /**
     * Configure the proper event listeners for email verification.
     */
    protected function configureEmailVerification(): void {}
}
