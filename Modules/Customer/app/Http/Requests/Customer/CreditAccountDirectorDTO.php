<?php

declare(strict_types=1);

namespace Modules\Customer\Http\Requests\Customer;

use Modules\Customer\Models\Concerns\ColumnConstants\CreditAccountDirectorColumnConstant;

class CreditAccountDirectorDTO
{
    public string $name;

    public ?string $dateOfBirth;

    public ?string $drivingLicenseNumber;

    public string $position;

    public string $registeredAddress;

    public function fromRequest(array $data): self
    {
        $this->name = $data[CreditAccountDirectorColumnConstant::NAME];
        $this->dateOfBirth = $this->nullIfEmpty($data[CreditAccountDirectorColumnConstant::DATE_OF_BIRTH] ?? null);
        $this->drivingLicenseNumber = $this->nullIfEmpty($data[CreditAccountDirectorColumnConstant::DRIVING_LICENSE_NUMBER] ?? null);
        $this->position = $data[CreditAccountDirectorColumnConstant::POSITION];
        $this->registeredAddress = $data[CreditAccountDirectorColumnConstant::REGISTERED_ADDRESS];

        return $this;
    }

    private function nullIfEmpty(?string $value): ?string
    {
        return isset($value) && trim($value) === '' ? null : $value;
    }

    public function toArray(): array
    {
        return [
            CreditAccountDirectorColumnConstant::NAME => $this->name,
            CreditAccountDirectorColumnConstant::DATE_OF_BIRTH => $this->dateOfBirth,
            CreditAccountDirectorColumnConstant::DRIVING_LICENSE_NUMBER => $this->drivingLicenseNumber,
            CreditAccountDirectorColumnConstant::POSITION => $this->position,
            CreditAccountDirectorColumnConstant::REGISTERED_ADDRESS => $this->registeredAddress,
        ];
    }
}
