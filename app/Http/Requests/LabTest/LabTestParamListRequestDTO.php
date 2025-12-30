<?php

namespace App\Http\Requests\LabTest;

class LabTestParamListRequestDTO
{
    public function __construct(
        public ?int $labSampleTypeId,
        public ?string $testType
    ) {}
}
