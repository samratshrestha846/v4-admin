<?php

namespace App\Mail\LabReport;

use App\Models\LabReport;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class SendLabReport extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(protected LabReport $labReport) {}

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build(): static
    {
        $signedUrl = URL::signedRoute('lab-report.download', ['id' => $this->labReport->id]);

        return $this->markdown('emails.LabReport.lab-report')
            ->subject('Your Lab Report: Detailed Results and Analysis')
            ->with([
                'date' => $this->labReport->report_date,
                'signedUrl' => $signedUrl,
                'name' => $this->labReport->customer_snapshot->name ?? 'Customer',
            ]);
    }
}
