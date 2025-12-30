<?php

namespace App\Http\Requests\LabReport;

use App\Concerns\DTO\RequestDTO;
use App\Constants\Status;
use App\Models\Concerns\ColumnConstants\LabReportColumnConstant;
use App\Models\LabReport;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Auth\Models\User;

class LabReportCreateRequestDTO implements RequestDTO
{
    public ?string $summary = null;

    public ?string $recommendation = null;

    public array $analysedBy = [];

    public string $status = Status::STATUS_CREATED;

    public array $customerSnapshot = [];

    public int $noOfSampleReceived;

    public int $noOfSampleAnalyzed;

    public string $reportDate;

    public string $jobReference;

    public ?string $jobDescription;

    public ?string $sampleCondition;

    public ?int $customerId = null;

    public ?int $customerPropertyId = null;

    public ?array $settings = null;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->summary = (string) $request->input(LabReportColumnConstant::SUMMARY);
        $this->recommendation = (string) $request->input(LabReportColumnConstant::RECOMMENDATION);
        $this->noOfSampleReceived = (int) $request->input(LabReportColumnConstant::NO_OF_SAMPLE_RECEIVED);
        $this->noOfSampleAnalyzed = (int) $request->input(LabReportColumnConstant::NO_OF_SAMPLE_ANALYSED);
        $this->reportDate = $request->input(LabReportColumnConstant::REPORT_DATE, Carbon::now()->format('Y-m-d'));
        $this->jobReference = (string) $request->input(LabReportColumnConstant::JOB_REFERENCE,
            $this->generateJobReference());
        $this->customerId = $request->input(LabReportColumnConstant::CUSTOMER_ID) ? (int) $request->input(LabReportColumnConstant::CUSTOMER_ID) : null;
        $this->customerPropertyId = $request->input(LabReportColumnConstant::CUSTOMER_PROPERTY_ID) ? (int) $request->input(LabReportColumnConstant::CUSTOMER_PROPERTY_ID) : null;
        $this->jobDescription = (string) $request->input(LabReportColumnConstant::JOB_DESCRIPTION);
        $this->sampleCondition = (string) $request->input(LabReportColumnConstant::SAMPLE_CONDITION);
        $this->customerSnapshot = $request->input(LabReportColumnConstant::CUSTOMER_SNAPSHOT);
        $this->settings = $request->input(LabReportColumnConstant::SETTINGS);

        /** @var User $user */
        $user = Auth::user();
        $this->analysedBy = [
            'id' => $user->id,
            'name' => $user->first_name.' '.$user->last_name,
            'email' => $user->email,
        ];

        return $this;
    }

    private function generateJobReference(): string
    {
        $date = Carbon::now()->format('ymd');

        $latestLabReport = LabReport::latest()->whereNotNull(LabReportColumnConstant::JOB_REFERENCE)->first();

        if (! $latestLabReport) {
            return $date.'-0001';
        }

        $latestJobReference = $latestLabReport->job_reference;
        $lastJobReferenceNumber = (int) (substr($latestJobReference, -4));
        $lastJobReferenceNumber = $lastJobReferenceNumber ? ++$lastJobReferenceNumber : 1;
        $lastCode = str_pad((string) $lastJobReferenceNumber, 4, '0', STR_PAD_LEFT);

        return $date.'-'.$lastCode;
    }

    public function toArray(): array
    {
        return [
            LabReportColumnConstant::SUMMARY => $this->summary,
            LabReportColumnConstant::RECOMMENDATION => $this->recommendation,
            LabReportColumnConstant::STATUS => $this->status,
            LabReportColumnConstant::ANALYSED_BY => $this->analysedBy,
            LabReportColumnConstant::CUSTOMER_SNAPSHOT => $this->customerSnapshot,
            LabReportColumnConstant::NO_OF_SAMPLE_RECEIVED => $this->noOfSampleReceived,
            LabReportColumnConstant::NO_OF_SAMPLE_ANALYSED => $this->noOfSampleAnalyzed,
            LabReportColumnConstant::REPORT_DATE => $this->reportDate,
            LabReportColumnConstant::JOB_REFERENCE => $this->jobReference,
            LabReportColumnConstant::JOB_DESCRIPTION => $this->jobDescription,
            LabReportColumnConstant::SAMPLE_CONDITION => $this->sampleCondition,
            LabReportColumnConstant::CUSTOMER_PROPERTY_ID => $this->customerPropertyId,
            LabReportColumnConstant::CUSTOMER_ID => $this->customerId,
            LabReportColumnConstant::SETTINGS => $this->settings,
        ];
    }
}
