<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Modules\Customer\Models\Customer;

class CreditAccountLinkMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public Customer $customer,
        public string $shortUrl,
    ) {}

    public function build(): self
    {
        return $this
            ->subject('Link for Account Application')
            ->markdown('emails.credit-account-link')
            ->with([
                'customer' => $this->customer,
                'shortUrl' => $this->shortUrl,
            ]);
    }
}
