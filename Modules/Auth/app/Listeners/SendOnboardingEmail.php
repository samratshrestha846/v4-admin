<?php

declare(strict_types=1);

namespace Modules\Auth\Listeners;

use App\Jobs\Mail\SendMailJob;
use Modules\Auth\Emails\OnboardingEmail;
use Modules\Auth\Events\UserCreated;

class SendOnboardingEmail
{
    /**
     * Create the event listener.
     */
    public function __construct() {}

    /**
     * Handle the event.
     */
    public function handle(UserCreated $event): void
    {
        $user = $event->getUser();
        $tempPassword = $event->getTemporaryPassword();
        $emailToDumpAutomatedMails = $event->getEmailToDumpAutomatedMails();

        SendMailJob::dispatch($emailToDumpAutomatedMails ?: $user->email, new OnboardingEmail(user: $user, password: $tempPassword, emailToDumpAutomatedMails: $emailToDumpAutomatedMails),
            config('mail.cc'));
    }
}
