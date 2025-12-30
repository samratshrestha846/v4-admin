<?php

namespace App\Http\Requests\LabTest;

use App\Concerns\DTO\RequestDTO;
use App\Models\Concerns\ColumnConstants\LabTestResultColumnConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class LabTestResultRequestDTO implements RequestDTO
{
    public int $labSampleId;

    public int $analysedBy;

    public string $analysedDateTime;

    public array $results;

    public ?string $comments;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->labSampleId = $request->input(LabTestResultColumnConstant::LAB_SAMPLE_ID);
        $this->analysedBy = $request->input(LabTestResultColumnConstant::ANALYSED_BY);
        $this->analysedDateTime = $request->input(LabTestResultColumnConstant::ANALYSED_DATE_TIME);
        $this->results = $request->input(LabTestResultColumnConstant::RESULTS);
        $this->comments = $request->input(LabTestResultColumnConstant::COMMENTS);

        return $this;
    }

    public function toArray(): array
    {
        return [
            LabTestResultColumnConstant::LAB_SAMPLE_ID => $this->labSampleId,
            LabTestResultColumnConstant::ANALYSED_BY => $this->analysedBy,
            LabTestResultColumnConstant::ANALYSED_DATE_TIME => $this->analysedDateTime,
            LabTestResultColumnConstant::RESULTS => $this->results,
            LabTestResultColumnConstant::COMMENTS => $this->comments,
        ];
    }
}
