<?php

declare(strict_types=1);

namespace Modules\Customer\Http\Requests\Customer;

use Modules\Customer\Models\Concerns\ColumnConstants\CreditAccountContactColumnConstant;

class CreditAccountContactDTO
{
    public string $name;

    public string $position;

    public string $email;

    public string $phone;

    public function fromRequest(array $data): self
    {
        $this->name = (string) ($data[CreditAccountContactColumnConstant::NAME]);
        $this->position = (string) ($data[CreditAccountContactColumnConstant::POSITION]);
        $this->email = (string) ($data[CreditAccountContactColumnConstant::EMAIL]);
        $this->phone = (string) ($data[CreditAccountContactColumnConstant::PHONE]);

        return $this;
    }

    public function toArray(): array
    {
        return [
            CreditAccountContactColumnConstant::NAME => $this->name,
            CreditAccountContactColumnConstant::POSITION => $this->position,
            CreditAccountContactColumnConstant::EMAIL => $this->email,
            CreditAccountContactColumnConstant::PHONE => $this->phone,
        ];
    }
}
