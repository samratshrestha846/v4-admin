<?php

namespace App\Http\Requests\LabTest;

use App\Constants\Constants;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class LabSampleListRequestDTO
{
    public function __construct(
        public $pageSize = Constants::DEFAULT_PAGE_SIZE,
        public ?int $labSampleTypeId = null,
        public ?int $siteId = null,
        public ?int $customerId = null,
        public ?int $customerPropertyId = null,
        public ?string $search = null,
        public ?int $labReportId = null
    ) {}

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->pageSize = $request->input('page_size', Constants::DEFAULT_PAGE_SIZE);
        $this->labSampleTypeId = $request->input('lab_sample_type_id');
        $this->siteId = $request->input('site_id');
        $this->customerId = $request->input('customer_id') ? (int) $request->input('customer_id') : null;
        $this->customerPropertyId = $request->input('customer_property_id') ? (int) $request->input('customer_property_id') : null;
        $this->search = $request->input('search');
        $this->labReportId = $request->input('lab_report_id') ? (int) $request->input('lab_report_id') : null;

        return $this;
    }
}
