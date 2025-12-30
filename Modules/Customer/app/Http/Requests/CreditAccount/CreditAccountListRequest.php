<?php

namespace Modules\Customer\Http\Requests\CreditAccount;

use App\Constants\Constants;
use App\Constants\DBTables;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreditAccountListRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'page_size' => ['nullable'],
            'search' => ['nullable', 'string'],
            'customer_id' => ['nullable', 'integer', Rule::exists(DBTables::CUSTOMERS, 'id')],
        ];
    }

    public function toDto(): CreditAccountListDTO
    {
        return new CreditAccountListDTO(
            pageSize: $this->input('page_size', Constants::DEFAULT_PAGE_SIZE),
            search: $this->input('search'),
            customerId: $this->input('customer_id'),
        );
    }
}
