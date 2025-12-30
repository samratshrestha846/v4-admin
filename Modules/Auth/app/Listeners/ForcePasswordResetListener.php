<?php

declare(strict_types=1);

namespace Modules\Auth\Listeners;

use App\Jobs\Mail\SendMailJob;
use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\Auth\Emails\ForceResetPasswordMail;
use Modules\Auth\Events\ForcePasswordReset;

class ForcePasswordResetListener implements ShouldQueue
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct() {}

    /**
     * Handle the event.
     */
    public function handle(ForcePasswordReset $event): void
    {
        $user = $event->getUser();
        $password = $event->getPassword();
        SendMailJob::dispatch($user->email, new ForceResetPasswordMail($user, $password), config('mail.cc'));
    }
}
