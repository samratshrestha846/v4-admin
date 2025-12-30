<?php

namespace Modules\Auth\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Modules\Auth\Events\ForcePasswordReset;
use Modules\Auth\Events\ForgotPassword;
use Modules\Auth\Events\UserCreated;
use Modules\Auth\Events\UserUpdated;
use Modules\Auth\Listeners\ForcePasswordResetListener;
use Modules\Auth\Listeners\ForgotPasswordListener;
use Modules\Auth\Listeners\UserCreatedListener;
use Modules\Auth\Listeners\UserUpdatedListener;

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
        UserCreated::class => [
            UserCreatedListener::class,
        ],
        UserUpdated::class => [
            UserUpdatedListener::class,
        ],
        ForgotPassword::class => [
            ForgotPasswordListener::class,
        ],
        ForcePasswordReset::class => [
            ForcePasswordResetListener::class,
        ],
    ];

    /**
     * Configure the proper event listeners for email verification.
     */
    protected function configureEmailVerification(): void {}
}
