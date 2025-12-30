<?php

namespace App\Providers;

use App\Events\SiteCreated;
use App\Events\SiteUpdated;
use App\Listeners\SiteCreatedListener;
use App\Listeners\SiteUpdatedListener;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        SiteCreated::class => [
            SiteCreatedListener::class,
        ],
        SiteUpdated::class => [
            SiteUpdatedListener::class,
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot() {}
}
