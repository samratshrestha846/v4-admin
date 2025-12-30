<?php

namespace App\Services\RequestServices\Lab;

use App\Criterias\LabTestResultListCriteria;
use App\Http\Requests\LabTest\LabTestResultListRequestDTO;
use App\Http\Requests\LabTest\LabTestResultRequestDTO;
use App\Http\Resources\Lab\LabSampleResource;
use App\Http\Resources\Lab\LabTestResultResource;
use App\Models\LabTestResult;
use App\Repositories\LabSample\LabSampleInterface;
use App\Repositories\LabTestResult\LabTestResultInterface;
use App\Services\RequestServices\BaseRequestService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Auth\Models\User;

class LabTestResultRequestService extends BaseRequestService
{
    public function __construct(
        protected LabTestResultInterface $labTestResultInterface,
        protected LabSampleInterface $labSampleInterface
    ) {
        $this->jsonResource = new LabTestResultResource([]);
    }

    public function create(LabTestResultRequestDTO $labTestResultRequestDTO): Model|JsonResource
    {
        return $this->toJsonResource($this->labTestResultInterface->create($labTestResultRequestDTO->toArray()));
    }

    public function getDetail(int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->labTestResultInterface->getFirstByKey(
            'id',
            $id,
            function ($builder) {
                $builder->with(['labSample', 'analysedBy']);
            }
        ));
    }

    public function export(Request $request): Builder
    {
        return $this->labTestResultInterface->exportLabReport(
            function ($builder) use ($request) {
                $builder->whereRelation('labSample', 'lab_sample_type_id', '=', $request->input('lab_sample_type_id'))
                    ->with([
                        'labSample:id,site_id,sample_id,lab_sample_type_id,sample_kind,collected_datetime,received_datetime,udose_setting_id,latitude,longitude,animal_specs,paddock,grass_species,file,sample_taken_by',
                        'analysedBy:id,first_name,last_name',
                        'labSample.sampleTakenBy:id,first_name,last_name',
                        'labSample.site:id,name,device_id,customer_property_id',
                        'labSample.site.device:id,serial_number',
                        'labSample.site.customerProperty:id,name,customer_id,region_id',
                        'labSample.site.customerProperty.customer:id,business_name',
                        'labSample.site.customerProperty.region:id,name',
                        'labSample.udoseSetting:id,site_id,supplement_id,target_dose,trigger_point',
                        'labSample.udoseSetting.supplement:id,name',
                        'labSample.labSampleType:id,name',
                    ]);
            }
        );
    }

    public function publishLabResult(Request $request, $id): Model
    {
        /** @var LabTestResult $labTestResult */
        $labTestResult = $this->labTestResultInterface->getById($id);
        $labTestResult->is_published = $request->boolean('is_published');
        $labTestResult->published_by = $this->publishedBy();

        return $this->labTestResultInterface->update($labTestResult->toArray(), $id);
    }

    protected function publishedBy(): array
    {
        /** @var User $authUser */
        $authUser = auth()->user();

        return [
            'id' => $authUser->id,
            'first_name' => $authUser->first_name,
            'last_name' => $authUser->last_name,
            'email' => $authUser->email,
        ];
    }

    public function update(LabTestResultRequestDTO $labTestResultRequestDTO, int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->labTestResultInterface->update($labTestResultRequestDTO->toArray(), $id));
    }

    public function getPaginatedList(LabTestResultListRequestDTO $labTestResultListRequestDTO): LengthAwarePaginator
    {
        $labSamples = $this->labSampleInterface->getPaginated(
            $labTestResultListRequestDTO->pageSize,
            function ($builder) {
                $builder->with('labSampleType:id,name', 'labTestResult.analysedBy')
                    ->orderByDesc('id');
            },
            new LabTestResultListCriteria($labTestResultListRequestDTO)
        );

        return $labSamples->setCollection($this->paginationItemsToResource(
            $labSamples->items(),
            new LabSampleResource([])
        ));
    }
}
