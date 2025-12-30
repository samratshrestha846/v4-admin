<?php

namespace App\Criterias;

use App\Repositories\CriteriaInterface;
use Illuminate\Database\Eloquent\Builder;
use Modules\Site\Http\Requests\UDoseSite\UdoseReportRequestDTO;

class UdoseReportExportCriteria implements CriteriaInterface
{
    public function __construct(protected UdoseReportRequestDTO $requestDTO) {}

    public function apply(Builder $builder): Builder
    {
        $builder->join('sites', 'udose_record_twenty_four_hours.site_id', '=', 'sites.id')
            ->join('udose_record_settings', 'udose_record_twenty_four_hours.udose_record_setting_id', '=', 'udose_record_settings.id')
            ->whereBetween('udose_record_twenty_four_hours.message_date', [$this->requestDTO->startDate, $this->requestDTO->endDate]);

        if ($this->requestDTO->dosingMode) {
            $builder->where('udose_record_settings.dosing_mode', $this->requestDTO->dosingMode);
        }

        if ($this->requestDTO->siteId) {
            $builder->whereIn('sites.id', $this->requestDTO->siteId);
        }

        if ($this->requestDTO->creditType) {
            $builder->where('sites.credit_type', $this->requestDTO->creditType);
        }

        if ($this->requestDTO->supplementId || in_array('supplement_name', $this->requestDTO->columns, true)) {
            $builder->join('supplements', 'udose_record_settings.supplement_id', '=', 'supplements.id');
            if ($this->requestDTO->supplementId) {
                $builder->where('supplements.id', $this->requestDTO->supplementId);
            }
        }

        if (
            $this->requestDTO->customerId ||
            in_array('customer', $this->requestDTO->columns, true) ||
            $this->requestDTO->propertyId ||
            in_array('property', $this->requestDTO->columns, true) ||
            in_array('identifier', $this->requestDTO->columns, true)
        ) {
            $builder->join('customer_properties', 'sites.customer_property_id', '=', 'customer_properties.id')
                ->join('customers', 'customer_properties.customer_id', '=', 'customers.id')
                ->join('regions', 'customer_properties.region_id', '=', 'regions.id');

            if ($this->requestDTO->customerId) {
                $builder->where('customers.id', $this->requestDTO->customerId);
            }

            if ($this->requestDTO->propertyId) {
                $builder->whereIn('customer_properties.id', $this->requestDTO->propertyId);
            }
        }

        return $builder;
    }
}
