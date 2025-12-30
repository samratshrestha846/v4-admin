<?php

namespace Modules\Customer\Http\Requests\CreditAccount;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Customer\Models\CreditAccount;
use Override;

class CreditAccountResendLinkRequest extends FormRequest
{
    public ?CreditAccount $creditAccount = null;

    public function authorize(): bool
    {
        return true;
    }

    #[Override]
    protected function prepareForValidation(): void
    {
        $id = $this->route('id');

        $this->creditAccount = CreditAccount::find($id);

        if (! $this->creditAccount) {
            throw new AuthorizationException('Credit Account not found');
        }
    }

    public function rules(): array
    {
        return [];
    }
}
