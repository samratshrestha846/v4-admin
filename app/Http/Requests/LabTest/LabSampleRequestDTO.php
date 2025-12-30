<?php

namespace App\Http\Requests\LabTest;

use App\Concerns\DTO\RequestDTO;
use App\Models\Concerns\ColumnConstants\LabSampleColumnConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class LabSampleRequestDTO implements RequestDTO
{
    public int $labSampleTypeId;

    public ?int $labTestParamId;

    public ?int $siteId;

    public ?int $customerPropertyId;

    public int $sampleTakenBy;

    public ?string $file;

    public ?string $sampleId;

    public ?string $sampleKind;

    public string $collectedDatetime;

    public string $receivedDatetime;

    public ?string $latitude;

    public ?string $longitude;

    public ?string $animalSpecs;

    public ?string $paddock;

    public ?string $grassSpecies;

    public ?string $comments;

    public ?array $defaultTestParameters;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->labSampleTypeId = $request->input(LabSampleColumnConstant::LAB_SAMPLE_TYPE_ID);
        $this->labTestParamId = $request->input(LabSampleColumnConstant::LAB_TEST_PARAM_ID);
        $this->siteId = $request->input(LabSampleColumnConstant::SITE_ID);
        $this->customerPropertyId = $request->input(LabSampleColumnConstant::CUSTOMER_PROPERTY_ID) ? (int) $request->input(LabSampleColumnConstant::CUSTOMER_PROPERTY_ID) : null;
        $this->sampleTakenBy = $request->input(LabSampleColumnConstant::SAMPLE_TAKEN_BY);
        $this->file = $request->input(LabSampleColumnConstant::FILE);
        $this->sampleId = $request->input(LabSampleColumnConstant::SAMPLE_ID);
        $this->sampleKind = $request->input(LabSampleColumnConstant::SAMPLE_KIND);
        $this->collectedDatetime = $request->input(LabSampleColumnConstant::COLLECTED_DATETIME);
        $this->receivedDatetime = $request->input(LabSampleColumnConstant::RECEIVED_DATETIME);
        $this->latitude = $request->input(LabSampleColumnConstant::LATITUDE);
        $this->longitude = $request->input(LabSampleColumnConstant::LONGITUDE);
        $this->animalSpecs = ucfirst((string) $request->input(LabSampleColumnConstant::ANIMAL_SPECS));
        $this->paddock = ucfirst((string) $request->input(LabSampleColumnConstant::PADDOCK));
        $this->grassSpecies = $request->input(LabSampleColumnConstant::GRASS_SPECIES);
        $this->comments = $request->input(LabSampleColumnConstant::COMMENTS);
        $this->defaultTestParameters = (array) $request->input(LabSampleColumnConstant::DEFAULT_TEST_PARAMETERS);

        return $this;
    }

    public function toArray(): array
    {
        $arrayValues = [
            LabSampleColumnConstant::LAB_SAMPLE_TYPE_ID => $this->labSampleTypeId,
            LabSampleColumnConstant::LAB_TEST_PARAM_ID => $this->labTestParamId,
            LabSampleColumnConstant::SITE_ID => $this->siteId,
            LabSampleColumnConstant::CUSTOMER_PROPERTY_ID => $this->customerPropertyId,
            LabSampleColumnConstant::SAMPLE_TAKEN_BY => $this->sampleTakenBy,
            LabSampleColumnConstant::SAMPLE_ID => $this->sampleId,
            LabSampleColumnConstant::SAMPLE_KIND => $this->sampleKind,
            LabSampleColumnConstant::COLLECTED_DATETIME => $this->collectedDatetime,
            LabSampleColumnConstant::RECEIVED_DATETIME => $this->receivedDatetime,
            LabSampleColumnConstant::LATITUDE => $this->latitude,
            LabSampleColumnConstant::LONGITUDE => $this->longitude,
            LabSampleColumnConstant::ANIMAL_SPECS => $this->animalSpecs,
            LabSampleColumnConstant::PADDOCK => $this->paddock,
            LabSampleColumnConstant::GRASS_SPECIES => $this->grassSpecies,
            LabSampleColumnConstant::COMMENTS => $this->comments,
            LabSampleColumnConstant::DEFAULT_TEST_PARAMETERS => $this->defaultTestParameters,
        ];

        if ($this->file) {
            $arrayValues[LabSampleColumnConstant::FILE] = $this->file;
        }

        return $arrayValues;
    }

    public function setLabSampleFile(string $filePath): void
    {
        $this->file = $filePath;
    }
}
