<?php

declare(strict_types=1);

namespace Modules\Auth\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use stdClass;

class ForgotPasswordMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public stdClass $passwordReset,
        public string $name
    ) {}

    public function build(): static
    {
        return $this->subject('Password Reset Request')
            ->markdown('emails.passwords.forgot_password');
    }
}
