<?php

namespace App\Http\Requests\CeresTag;

use App\Constants\Constants;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class CeresTagObservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation()
    {
        //        if (!$this->input('as_of_date_to'))
        //        {
        //            $this->merge(['as_of_date_to' => Carbon::now()->subDays(7)->format('Y-m-d')]);
        //        }
    }

    public function rules(): array
    {
        return [
            'as_of_date_from' => ['date_format:Y-m-d H:i:s'],
            'as_of_date_to' => ['date_format:Y-m-d H:i:s'],
            'ceres_tag_id' => ['nullable', 'numeric'],
            'customer_property_id' => ['nullable', 'numeric'],
        ];
    }

    public function toDTO(): CeresTagObservationRequestDTO
    {
        return new CeresTagObservationRequestDTO(
            asOfDateFrom: $this->input('as_of_date_from'),
            asOfDateTo: $this->input('as_of_date_to'),
            ceresTagId: $this->input('ceres_tag_id'),
            customerPropertyId: $this->input('customer_property_id'),
            pageSize: $this->input('page_size', Constants::DEFAULT_PAGE_SIZE),
        );
    }
}
