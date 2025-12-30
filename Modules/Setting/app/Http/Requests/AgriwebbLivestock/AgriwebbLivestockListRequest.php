<?php

namespace Modules\Setting\Http\Requests\AgriwebbLivestock;

use App\Constants\Constants;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerPropertyColumnConstant;
use Modules\Customer\Models\CustomerProperty;

class AgriwebbLivestockListRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'page_size' => ['nullable'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date'],
            'search' => ['nullable'],
        ];
    }

    public function toDto(): AgriwebbLivestockListDTO
    {
        return new AgriwebbLivestockListDTO(
            pageSize: $this->input('page_size', Constants::DEFAULT_PAGE_SIZE),
            dateFrom: $this->input('date_from'),
            dateTo: $this->input('date_to'),
            search: $this->input('search'),
        );
    }

    protected function prepareForValidation(): void
    {
        if ($this->route('id')) {
            $this->merge([CustomerPropertyColumnConstant::ID => CustomerProperty::findOrFail($this->route('id'))]);
        }
    }
}
