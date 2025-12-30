<?php

declare(strict_types=1);

namespace Modules\Auth\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Modules\Auth\Models\User;

class ForceResetPasswordMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public User $user,
        public string $password
    ) {}

    public function build(): static
    {
        return $this->subject('Force Password Reset Request')
            ->markdown('emails.passwords.force_reset');
    }
}
