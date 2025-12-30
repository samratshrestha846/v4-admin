<?php

declare(strict_types=1);

namespace Modules\Auth\Listeners;

use App\Jobs\Mail\SendMailJob;
use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\Auth\Emails\ForgotPasswordMail;
use Modules\Auth\Events\ForgotPassword;

class ForgotPasswordListener implements ShouldQueue
{
    public function __construct() {}

    public function handle(ForgotPassword $event): void
    {
        $passwordReset = $event->getPasswordReset();
        $name = $event->getName();
        SendMailJob::dispatch($passwordReset->email, new ForgotPasswordMail($passwordReset, $name), config('mail.cc'));
    }
}
