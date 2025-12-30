<?php

declare(strict_types=1);

namespace Modules\Site\Http\Requests\UDoseSite;

use App\Constants\Constants;
use Illuminate\Foundation\Http\FormRequest;

class UDoseSiteDashboardListRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'search' => [''],
            'filter' => ['nullable', 'array'],
            'assigned_to_me' => [],
            'region_id' => [],
            'customer_property_id' => [],
            'sort' => [],
        ];
    }

    public function toDTO(): UDoseSiteDashboardListRequestDTO
    {
        return new UDoseSiteDashboardListRequestDTO(
            search: $this->input('search'),
            pageSize: $this->input('page_size', Constants::DEFAULT_PAGE_SIZE),
            assignedToMe: $this->has('assigned_to_me'),
            filters: (array) $this->input('filters', []),
            customerPropertyId: $this->input('customer_property_id'),
            regionId: $this->input('region_id'),
            sortBy: $this->input('sort_by'),
            sortDirection: $this->input('sort_direction')
        );
    }
}
