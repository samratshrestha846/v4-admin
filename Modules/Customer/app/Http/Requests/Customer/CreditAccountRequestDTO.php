<?php

declare(strict_types=1);

namespace Modules\Customer\Http\Requests\Customer;

use App\Concerns\DTO\RequestDTO;
use Illuminate\Http\Request;
use Modules\Customer\Models\Concerns\ColumnConstants\CreditAccountColumnConstant;

class CreditAccountRequestDTO implements RequestDTO
{
    public string $legalEntityName;

    public string $tradingName;

    public string $abn;

    public string $acn;

    public string $businessStructure;

    public int $yearOfInception;

    public string $businessAddress;

    public string $billingAddress;

    public bool $isThisATrust;

    public CreditAccountContactDTO $primaryContact;

    public CreditAccountContactDTO $accountsPayableContact;

    /** @var CreditAccountDirectorDTO[] */
    public array $directors = [];

    public function fromRequest(Request $request): CreditAccountRequestDTO
    {
        $this->legalEntityName = (string) $request->input(CreditAccountColumnConstant::LEGAL_ENTITY_NAME);
        $this->tradingName = (string) $request->input(CreditAccountColumnConstant::TRADING_NAME);
        $this->abn = (string) $request->input(CreditAccountColumnConstant::ABN);
        $this->acn = (string) $request->input(CreditAccountColumnConstant::ACN);
        $this->businessStructure = (string) $request->input(CreditAccountColumnConstant::BUSINESS_STRUCTURE);
        $this->yearOfInception = (int) $request->input(CreditAccountColumnConstant::YEAR_OF_INCEPTION);
        $this->businessAddress = (string) $request->input(CreditAccountColumnConstant::BUSINESS_ADDRESS);
        $this->billingAddress = (string) $request->input(CreditAccountColumnConstant::BILLING_ADDRESS);
        $this->isThisATrust = (bool) $request->input(CreditAccountColumnConstant::IS_THIS_A_TRUST);

        $this->primaryContact = (new CreditAccountContactDTO)->fromRequest($request->input('primary_contact', []));
        $this->accountsPayableContact = (new CreditAccountContactDTO)->fromRequest($request->input('accounts_payable_contact', []));

        $directorsInput = $request->input('directors', []);

        if (is_string($directorsInput)) {
            $decoded = json_decode($directorsInput, true);
            $directorsInput = is_array($decoded) ? $decoded : [];
        }

        $this->directors = collect($directorsInput)
            ->map(fn ($directorData) => (new CreditAccountDirectorDTO)->fromRequest($directorData))
            ->all();

        return $this;
    }

    public function toArray(): array
    {
        return [
            CreditAccountColumnConstant::LEGAL_ENTITY_NAME => $this->legalEntityName,
            CreditAccountColumnConstant::TRADING_NAME => $this->tradingName,
            CreditAccountColumnConstant::ABN => $this->abn,
            CreditAccountColumnConstant::ACN => $this->acn,
            CreditAccountColumnConstant::BUSINESS_STRUCTURE => $this->businessStructure,
            CreditAccountColumnConstant::YEAR_OF_INCEPTION => $this->yearOfInception,
            CreditAccountColumnConstant::BUSINESS_ADDRESS => $this->businessAddress,
            CreditAccountColumnConstant::BILLING_ADDRESS => $this->billingAddress,
            CreditAccountColumnConstant::IS_THIS_A_TRUST => $this->isThisATrust,

            'primary_contact' => $this->primaryContact->toArray(),
            'accounts_payable_contact' => $this->accountsPayableContact->toArray(),
            'directors' => array_map(fn ($director) => $director->toArray(), $this->directors),
        ];
    }
}
