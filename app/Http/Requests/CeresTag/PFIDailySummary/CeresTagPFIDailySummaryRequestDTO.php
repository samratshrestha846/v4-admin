<?php

namespace App\Http\Requests\CeresTag\PFIDailySummary;

use App\Concerns\DTO\RequestDTO;
use App\Models\Concerns\ColumnConstants\CeresTag\CeresTagPFIDailySummaryColumnConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class CeresTagPFIDailySummaryRequestDTO implements RequestDTO
{
    public ?string $esn;

    public ?string $observationDateUTC;

    public ?array $data = [];

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->esn = $request->input(CeresTagPFIDailySummaryColumnConstant::ESN);
        $this->observationDateUTC = $request->input('observationDateUTC');
        $this->data = $request->input(CeresTagPFIDailySummaryColumnConstant::DATA);

        return $this;
    }

    public function toArray(): array
    {
        return [
            CeresTagPFIDailySummaryColumnConstant::ESN => $this->esn,
            CeresTagPFIDailySummaryColumnConstant::OBSERVATION_DATE => $this->observationDateUTC,
            CeresTagPFIDailySummaryColumnConstant::DATA => $this->data,
        ];
    }
}
