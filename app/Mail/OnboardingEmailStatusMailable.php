<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OnboardingEmailStatusMailable extends Mailable
{
    use Queueable;
    use SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public array $userSnapshot,
        public array $deliveryResults,
        public string $customerBusinessName,
    ) {
        $this->subject = "Onboarding Email Status for {$this->customerBusinessName}";
    }

    public function build(): static
    {
        return $this->subject($this->subject)
            ->markdown('emails.onboarding.onboarding_status', [
                'userSnapshot' => $this->userSnapshot,
                'deliveryResults' => $this->deliveryResults,
                'customerBusinessName' => $this->customerBusinessName,
            ]);
    }
}
