<?php

declare(strict_types=1);

namespace Modules\Auth\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Modules\Auth\Models\User;

class OnboardingEmail extends Mailable
{
    use Queueable;
    use SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public User $user,
        public string $password,
        public string $emailToDumpAutomatedMails = '',
    ) {
        logger("Onboarding email to : $this->emailToDumpAutomatedMails".($this->emailToDumpAutomatedMails
                ? "for user: {$this->user->email}"
                : '')
        );
    }

    /**
     * Build the message.
     */
    public function build(): static
    {
        return $this->subject('Welcome to uHUB, '.$this->user->first_name.'!')
            ->attachFromStorageDisk(
                's3',
                'email/uHUB_Dashboard_Manual.pdf',
                'uHUB Dashboard Manual'
            )
            ->attachFromStorageDisk(
                's3',
                'email/Water_Supplementing_for_Ruminants_2023.pdf',
                'Water Supplementing for Ruminants 2023'
            )
            ->markdown('emails.passwords.onboarding');
    }
}
