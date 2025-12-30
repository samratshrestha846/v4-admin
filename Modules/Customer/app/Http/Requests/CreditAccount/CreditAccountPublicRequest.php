<?php

namespace Modules\Customer\Http\Requests\CreditAccount;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Modules\Customer\Models\Concerns\ColumnConstants\CreditAccountColumnConstant;
use Modules\Customer\Models\Concerns\ColumnConstants\CreditAccountContactColumnConstant;
use Modules\Customer\Models\Concerns\ColumnConstants\CreditAccountDirectorColumnConstant;
use Modules\Customer\Models\CreditAccount;
use Symfony\Component\HttpFoundation\Response;

class CreditAccountPublicRequest extends FormRequest
{
    public ?CreditAccount $creditAccount;

    public function authorize(): bool
    {
        $token = $this->route('token');

        $this->creditAccount = CreditAccount::query()
            ->where(CreditAccountColumnConstant::TOKEN, $token)
            ->where(CreditAccountColumnConstant::TOKEN_EXPIRES_AT, '>', now())
            ->first();

        return (bool) $this->creditAccount;
    }

    public function rules(): array
    {
        return [
            // Business Details
            CreditAccountColumnConstant::LEGAL_ENTITY_NAME => ['required', 'string', 'max:255'],
            CreditAccountColumnConstant::TRADING_NAME => ['required', 'string', 'max:255'],
            CreditAccountColumnConstant::ABN => ['required', 'string', 'size:11'],
            CreditAccountColumnConstant::ACN => ['nullable', 'string', 'size:9'],
            CreditAccountColumnConstant::BUSINESS_STRUCTURE => ['required', 'string'],
            CreditAccountColumnConstant::YEAR_OF_INCEPTION => ['required', 'integer', 'max:'.date('Y')],
            CreditAccountColumnConstant::BUSINESS_ADDRESS => ['required', 'string'],
            CreditAccountColumnConstant::BILLING_ADDRESS => ['required', 'string'],
            CreditAccountColumnConstant::IS_THIS_A_TRUST => ['required', 'in:0,1'],

            // Contact Details
            'primary_contact' => ['required', 'array'],
            'primary_contact.'.CreditAccountContactColumnConstant::NAME => ['required', 'string', 'max:255'],
            'primary_contact.'.CreditAccountContactColumnConstant::POSITION => ['required', 'string', 'max:255'],
            'primary_contact.'.CreditAccountContactColumnConstant::EMAIL => ['required', 'email', 'max:255'],
            'primary_contact.'.CreditAccountContactColumnConstant::PHONE => ['required', 'string', 'max:20'],

            'accounts_payable_contact' => ['required', 'array'],
            'accounts_payable_contact.'.CreditAccountContactColumnConstant::NAME => ['required', 'string', 'max:255'],
            'accounts_payable_contact.'.CreditAccountContactColumnConstant::POSITION => ['required', 'string', 'max:255'],
            'accounts_payable_contact.'.CreditAccountContactColumnConstant::EMAIL => ['required', 'email', 'max:255'],
            'accounts_payable_contact.'.CreditAccountContactColumnConstant::PHONE => ['required', 'string', 'max:20'],

            // Directors/Partners Details
            'directors' => [
                'required_if:'.CreditAccountColumnConstant::IS_THIS_A_TRUST.',1',
                'nullable',
                'array',
                'max:3',
            ],
            'directors.*.'.CreditAccountDirectorColumnConstant::NAME => ['required', 'string', 'max:255'],
            'directors.*.'.CreditAccountDirectorColumnConstant::DATE_OF_BIRTH => ['nullable', 'date', 'before:-18 years'],
            'directors.*.'.CreditAccountDirectorColumnConstant::DRIVING_LICENSE_NUMBER => ['nullable', 'string', 'max:50'],
            'directors.*.'.CreditAccountDirectorColumnConstant::POSITION => ['required', 'string', 'max:255'],
            'directors.*.'.CreditAccountDirectorColumnConstant::REGISTERED_ADDRESS => ['required', 'string', 'max:500'],

            // Terms and Conditions
            'signature_file' => [
                'required_without:'.CreditAccountColumnConstant::AUTHORIZED_REPRESENTATIVE_NAME,
                'nullable',
                'file',
                'mimes:png,jpg,jpeg',
                'max:2048',
            ],
            CreditAccountColumnConstant::AUTHORIZED_REPRESENTATIVE_NAME => [
                'required_without:signature_file',
                'nullable',
                'string',
                'max:255',
            ],
        ];
    }

    protected function failedAuthorization(): void
    {
        throw new HttpResponseException(
            response()->json([
                'code' => Response::HTTP_FORBIDDEN,
                'code_context' => 'forbidden',
                'message' => 'Invalid or expired token provided.',
            ],
                status: Response::HTTP_FORBIDDEN,
                options: JSON_PRETTY_PRINT)
        );
    }

    protected function prepareForValidation(): void
    {
        if ($this->has(CreditAccountColumnConstant::ABN)) {
            $this->merge([
                CreditAccountColumnConstant::ABN => preg_replace('/[^0-9]/', '', $this->abn),
            ]);
        }

        if ($this->has(CreditAccountColumnConstant::ACN)) {
            $this->merge([
                CreditAccountColumnConstant::ACN => preg_replace('/[^0-9]/', '', $this->acn),
            ]);
        }

        if ($this->has('directors')) {
            $directors = $this->input('directors');

            if (is_string($directors)) {
                $decoded = json_decode($directors, true);

                if (is_array($decoded)) {
                    $this->merge(['directors' => $decoded]);
                } else {
                    $this->merge(['directors' => []]);
                }
            }

            if ($directors === '') {
                $this->merge(['directors' => []]);
            }
        }
    }
}
