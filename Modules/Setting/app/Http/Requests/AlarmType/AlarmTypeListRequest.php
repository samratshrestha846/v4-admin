<?php

declare(strict_types=1);

namespace Modules\Setting\Http\Requests\AlarmType;

use Illuminate\Foundation\Http\FormRequest;

class AlarmTypeListRequest extends FormRequest
{
    public function rules(): array
    {
        return [
        ];
    }

    public function toDto(): AlarmTypeListDTO
    {
        return new AlarmTypeListDTO(
            severityLevel: $this->input('severity_level'),
            status: ! is_null($this->input('status')) ? (bool) $this->input('status') : null,
            visibleToCustomer: ! is_null($this->input('visible_to_customers')) ? (bool) $this->input('visible_to_customers') : null,
            sortBy: $this->input('sort_by'),
            sortOrder: $this->input('sorting_order')
        );
    }
}
