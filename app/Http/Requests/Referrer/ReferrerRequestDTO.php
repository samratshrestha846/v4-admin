<?php

namespace App\Http\Requests\Referrer;

use App\Concerns\DTO\RequestDTO;
use App\Models\Concerns\ColumnConstants\ReferrerColumnConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class ReferrerRequestDTO implements RequestDTO
{
    public string $address;

    public ?string $contractFile;

    public string $contractEffectiveDate;

    public string $contractExpiryDate;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->address = (string) $request->input(ReferrerColumnConstant::ADDRESS);
        $this->contractFile = $request->input(ReferrerColumnConstant::USER_ID) ? (int) $request->input(ReferrerColumnConstant::USER_ID) : null;
        $this->contractEffectiveDate = $request->input(ReferrerColumnConstant::CONTRACT_EFFECTIVE_DATE);
        $this->contractExpiryDate = $request->input(ReferrerColumnConstant::CONTRACT_EXPIRY_DATE);

        return $this;
    }

    public function toArray(): array
    {
        $arrayValues = [
            ReferrerColumnConstant::ADDRESS => $this->address,
            ReferrerColumnConstant::CONTRACT_EFFECTIVE_DATE => $this->contractEffectiveDate,
            ReferrerColumnConstant::CONTRACT_EXPIRY_DATE => $this->contractExpiryDate,
        ];

        if ($this->contractFile) {
            $arrayValues[ReferrerColumnConstant::CONTRACT_FILE] = $this->contractFile;
        }

        return $arrayValues;
    }

    public function setContractFile(string $filePath): void
    {
        $this->contractFile = $filePath;
    }
}
