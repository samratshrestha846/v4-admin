<?php

namespace Modules\Customer\Http\Requests\CreditAccount;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Customer\Models\Customer;

class CreditAccountSendLinkRequest extends FormRequest
{
    public ?Customer $customer = null;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $id = $this->route('id');

        $this->customer = Customer::find($id);

        if (! $this->customer) {
            throw new AuthorizationException('Customer Not Found');
        }

        if ($this->customer->creditAccount) {
            throw new AuthorizationException('Credit Account already exists for this customer. Please use resend link');
        }
    }

    public function rules(): array
    {
        return [];
    }
}
