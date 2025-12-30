<?php

namespace App\Services\RequestServices\Lab;

use App\Constants\Constants;
use App\Criterias\LabSampleListCriteria;
use App\Exceptions\CustomException;
use App\Http\Requests\LabTest\LabSampleListRequestDTO;
use App\Http\Requests\LabTest\LabSampleRequestDTO;
use App\Http\Resources\Lab\LabSampleResource;
use App\Models\Concerns\ColumnConstants\LabSampleColumnConstant;
use App\Models\Concerns\ColumnConstants\LabTestResultColumnConstant;
use App\Repositories\LabSample\LabSampleInterface;
use App\Services\RequestServices\BaseRequestService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use Modules\Site\Repositories\Site\UDoseSiteRepositoryInterface;

class LabSampleRequestService extends BaseRequestService
{
    public function __construct(private LabSampleInterface $labSampleInterface,
        protected UDoseSiteRepositoryInterface $udoseSiteRepositoryInterface)
    {
        $this->jsonResource = new LabSampleResource([]);
    }

    public function getList(LabSampleListRequestDTO $requestDTO): LengthAwarePaginator
    {
        return $this->paginationToResource(
            $this->labSampleInterface->getPaginated(
                $requestDTO->pageSize,
                function (Builder $builder) {
                    $builder->with(['site:id,name', 'labSampleType:id,name', 'sampleTakenBy:id,first_name,last_name', 'labTestParam:id,test_type'])
                        ->orderByDesc('id');
                },
                new LabSampleListCriteria($requestDTO)
            )
        );
    }

    /**
     * @throws CustomException
     */
    public function update(LabSampleRequestDTO $labSampleRequestDTO, Request $request, int $id): Model|JsonResource
    {
        $attributes = $this->processLabSampleRequest($labSampleRequestDTO, $request);

        return $this->jsonResource->make($this->dbTransaction(function () use ($attributes, $id) {
            return $this->labSampleInterface->update($attributes, $id);
        }));
    }

    protected function processLabSampleRequest(LabSampleRequestDTO $labSampleRequestDTO, Request $request): array
    {
        $labSampleRequestDTO->setLabSampleFile($this->fileUploadInS3($request));

        $attributes = $labSampleRequestDTO->toArray();

        if (! empty($attributes['site_id'])) {
            $site = $this->udoseSiteRepositoryInterface->getFirstByKey('id', $attributes['site_id'], function (Builder $builder) {
                $builder->with(['latestSetting']);
            });

            if (! empty($site->latestSetting)) {
                $attributes['udose_setting_id'] = $site->latestSetting->id;
            }
        }

        return $attributes;
    }

    public function fileUploadInS3(Request $request): string
    {
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time().$file->getClientOriginalName();
            $filePath = 'LabSample/'.$filename;
            Storage::disk('s3')->put($filePath, file_get_contents((string) $file));

            return $filePath;
        }

        return '';
    }

    /**
     * @throws CustomException
     */
    public function create(LabSampleRequestDTO $labSampleRequestDTO, Request $request): Model|JsonResource
    {
        $attributes = $this->processLabSampleRequest($labSampleRequestDTO, $request);

        return $this->jsonResource->make($this->dbTransaction(function () use ($attributes) {
            return $this->labSampleInterface->create($attributes);
        }));
    }

    public function getDetail(int $id): Model|JsonResource
    {
        return $this->toJsonResource(
            $this->labSampleInterface->getFirstByKey(
                'id',
                $id,
                function (Builder $builder) {
                    $builder->with([
                        'site:id,name',
                        'labSampleType:id,name',
                        'sampleTakenBy:id,first_name,last_name',
                        'labTestParam:id,test_type',
                        'customerProperty.customer',
                        'labTestResults',
                    ]);
                }
            )
        );
    }

    public function getLabSampleList(Request $request): LengthAwarePaginator
    {
        $pageSize = $request->input('pageSize', Constants::DEFAULT_PAGE_SIZE);

        return $this->labSampleInterface->getPaginated(
            $pageSize,
            function (Builder $builder) {
                $builder->with(['labSampleType', 'labTestResult'])
                    ->whereHas('labTestResult', function ($query) {
                        $query->where(LabTestResultColumnConstant::IS_PUBLISHED, true);
                    })->forRole()
                    ->orderByDesc('id');
            }

        );
    }

    public function getLabSampleDetails(Request $request, int $id): Model|JsonResource
    {
        return $this->labSampleInterface->getFirstByKey('id', $id, function (Builder $builder) {
            $builder->with(['labSampleType', 'labTestParam:id,test_type', 'labTestResult' => function ($query) {
                $query->where(LabTestResultColumnConstant::IS_PUBLISHED, true);
            }])->forRole();
        });
    }

    public function dropDown(LabSampleListRequestDTO $requestDTO): LengthAwarePaginator
    {
        return $this->paginationToResource(
            $this->labSampleInterface->getPaginated(
                $requestDTO->pageSize,
                function (Builder $builder) {
                    $builder->where(LabSampleColumnConstant::LAB_REPORT_ID, '=', null)
                        ->with(['site:id,name', 'labSampleType:id,name', 'sampleTakenBy:id,first_name,last_name', 'customerProperty.customer'])
                        ->orderByDesc('id');
                },
                new LabSampleListCriteria($requestDTO)
            )
        );
    }
}
