<?php

namespace App\Jobs;

use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Site\Exports\UdoseReportExportChunk;
use Modules\Site\Http\Requests\UDoseSite\UdoseReportRequestDTO;

class UDoseReportExportJob implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private UdoseReportRequestDTO $udoseReportRequestDTO;

    private $fileName;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(UdoseReportRequestDTO $udoseReportRequestDTO, string $fileName)
    {
        $this->fileName = $fileName;
        $this->udoseReportRequestDTO = $udoseReportRequestDTO;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Excel::store(new UdoseReportExportChunk($this->udoseReportRequestDTO, $this->udoseReportRequestDTO->columns), $this->fileName, 's3');
    }
}
