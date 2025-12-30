<?php

namespace App\Mail\Cerestag;

use App\Models\CeresTag\CeresTagAlert;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Modules\Auth\Models\User;

class AlertMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public User $user;

    public CeresTagAlert $ceresTagAlert;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(User $user, CeresTagAlert $ceresTagAlert)
    {
        $this->user = $user;
        $this->ceresTagAlert = $ceresTagAlert;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build(): static
    {
        return $this
            ->from(config('mail.from'))
            ->subject('Alert message from Cerestag')
            ->markdown('emails.Cerestag.alert-message')
            ->with([
                'name' => $this->user->first_name.' '.$this->user->last_name,
                'alert' => $this->ceresTagAlert,
            ]);
    }
}
