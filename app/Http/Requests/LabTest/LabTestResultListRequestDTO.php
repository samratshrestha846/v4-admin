<?php

namespace App\Http\Requests\LabTest;

use App\Constants\Constants;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class LabTestResultListRequestDTO
{
    public function __construct(
        public ?int $pageSize = Constants::DEFAULT_PAGE_SIZE,
        public ?int $labSampleId = null,
    ) {}

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->pageSize = $request->input('page_size', Constants::DEFAULT_PAGE_SIZE);
        $this->labSampleId = $request->input('lab_sample_id');

        return $this;
    }
}
