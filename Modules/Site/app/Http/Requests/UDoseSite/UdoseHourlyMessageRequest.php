<?php

declare(strict_types=1);

namespace Modules\Site\Http\Requests\UDoseSite;

use App\Constants\Constants;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;

class UdoseHourlyMessageRequest extends FormRequest
{
    public function prepareForValidation()
    {
        $this->merge(['timezone' => $this->input('timezone') ?: $this->header('x-timezone', Constants::DEFAULT_EXPORT_TIMEZONE)]);
    }

    public function rules(): array
    {
        return [
            'site_ids' => ['nullable', 'array'],
            'customer_property_ids' => ['nullable', 'array'],
            'date_from' => ['required', 'date'],
            'date_to' => ['required', 'date', 'after:date_from', 'before_or_equal:'.Carbon::createFromDate($this->input('date_from'))->addYear(1)->format('Y-m-d')],
            'timezone' => ['nullable', 'string'],
        ];
    }

    public function toDto(): UdoseHourlyMessageRequestDTO
    {
        return (new UdoseHourlyMessageRequestDTO)->fromRequest($this);
    }
}
