<?php

namespace Modules\Site\Services\RequestServices;

use App\Constants\Constants;
use App\Constants\Status;
use App\Criterias\UdoseReportExportCriteria;
use App\Repositories\Reports\UhubReport\UhubReportInterface;
use App\Services\RequestServices\BaseRequestService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Modules\Site\Http\Requests\UDoseSite\UdoseReportRequestDTO;

class UdoseReportExportRequestService extends BaseRequestService
{
    public function __construct(protected UhubReportInterface $uhubReportRepository) {}

    public function exportReport(UdoseReportRequestDTO $requestDTO): Builder
    {
        $mappedColumns = $this->mappedColumns($requestDTO->columns);

        return $this->uhubReportRepository->exportReport(
            function ($builder) use ($mappedColumns) {
                $builder->where('sites.status', '!=', Status::TEST_SITE)
                    ->where('sites.installation_type', Constants::CONFIGURATION_UDOSE)
                    ->orderBy('udose_record_twenty_four_hours.id')
                    ->select(
                        'sites.name',
                        'sites.site_number',
                        'udose_record_twenty_four_hours.message_date',
                        'udose_record_twenty_four_hours.site_supplement_id',
                        'udose_record_twenty_four_hours.water_flow',
                        'udose_record_twenty_four_hours.nutrient_flow',
                        'udose_record_settings.target_dose',
                        'udose_record_settings.trigger_point',
                        'sites.latitude',
                        'sites.longitude',
                    )
                    ->addSelect(
                        DB::raw(
                            'CASE
                        WHEN sites.credit_type="fsm" THEN "FSM"
                        WHEN sites.credit_type="research_and_development" THEN "Research and Development"
                        WHEN sites.credit_type="proof_of_concept" THEN "Proof of Concept"
                        WHEN sites.credit_type="business_classic" THEN "Business Classic"
                        WHEN sites.credit_type="rental" THEN "Rental"
                        ELSE sites.credit_type END as credit_type
                        '
                        )
                    )
                    ->addSelect($mappedColumns);
            },
            new UdoseReportExportCriteria($requestDTO)
        );
    }

    public function mappedColumns(array $columns): array
    {
        $mappedColumns = [];
        foreach ($columns as $column) {
            $col = match ($column) {
                'supplement_name' => 'supplements.name as supplement_name',
                'customer' => 'customers.business_name as customer',
                'property' => 'customer_properties.name as property',
                'identifier' => 'customer_properties.identifier as identifier',
                'rainfall' => 'udose_record_twenty_four_hours.rainfall as rainfall',
                'region' => 'regions.name as region',
                default => []
            };
            $mappedColumns[] = $col;
        }

        return $mappedColumns;
    }
}
