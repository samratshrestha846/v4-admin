<?php

namespace Modules\Horticulture\Http\Requests\UdoseAgSessionSummary;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @UdoseAgSessionSummaryListRequest
 */
class UdoseAgSessionSummaryListRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'from_date' => 'date',
            'to_date' => 'date',
            'page' => 'integer',
            'per_page' => 'integer',
        ];
    }
}
