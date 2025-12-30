<?php

namespace App\Http\Requests\LabReport;

use App\Concerns\DTO\RequestDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class LabReportImportRequestDTO implements RequestDTO
{
    private ?int $labParamsId;

    private ?UploadedFile $file = null;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->labParamsId = $request->input('lab_test_param_id');
        $this->file = $request->file('file');

        return $this;
    }

    public function toArray(): array
    {
        return [
            'lab_params_id' => $this->labParamsId,
            'file' => $this->file,
        ];
    }

    public function getFile(): UploadedFile
    {
        return $this->file;
    }

    public function getTestParamId(): int
    {
        return $this->labParamsId;
    }
}
