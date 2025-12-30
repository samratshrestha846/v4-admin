<?php

namespace App\Jobs\Mail;

use App\Models\Concerns\ColumnConstants\EmailLogColumnConstant;
use App\Models\EmailLog;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendMailJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private string $email,
        private Mailable $mailable,
        private string $cc = ''
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            Mail::to($this->email)
                ->cc($this->cc)
                ->send($this->mailable);
            $this->logEmailActivity(true, 'Sent');
        } catch (Exception $exception) {
            $this->logEmailActivity(false, 'Failed', $exception->getMessage());
        }
    }

    private function logEmailActivity(bool $isSent, string $status, ?string $errorMessage = null): void
    {
        EmailLog::query()->create([
            EmailLogColumnConstant::RECIPIENT => $this->email,
            EmailLogColumnConstant::SUBJECT => $this->mailable->subject,
            EmailLogColumnConstant::IS_SENT => $isSent,
            EmailLogColumnConstant::STATUS => $status,
            EmailLogColumnConstant::ERROR_MESSAGE => $errorMessage,
            EmailLogColumnConstant::SENT_AT => now(),
        ]);
    }
}
