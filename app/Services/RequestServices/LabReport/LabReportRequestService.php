<?php

namespace App\Services\RequestServices\LabReport;

use App\Constants\Constants;
use App\Constants\RoleConstants;
use App\Constants\Status;
use App\Criterias\LabReportCriteria;
use App\Exceptions\CustomException;
use App\Http\Requests\LabReport\LabReportCreateRequestDTO;
use App\Http\Requests\LabReport\LabReportImportRequestDTO;
use App\Http\Requests\LabReport\LabReportListRequestDTO;
use App\Http\Resources\Lab\LabReportResource;
use App\Mail\LabReport\SendLabReport;
use App\Models\Concerns\ColumnConstants\LabReportColumnConstant;
use App\Models\Concerns\ColumnConstants\LabSampleColumnConstant;
use App\Models\Concerns\ColumnConstants\LabTestResultColumnConstant;
use App\Models\LabReport;
use App\Models\LabSample;
use App\Models\LabTestParam;
use App\Repositories\LabReport\LabReportInterface;
use App\Repositories\LabSample\LabSampleInterface;
use App\Repositories\LabTestParam\LabTestParamRepository;
use App\Services\RequestServices\BaseRequestService;
use Carbon\Carbon;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use League\Csv\Exception;
use League\Csv\Reader;
use League\Csv\Statement;
use League\Csv\TabularDataReader;
use Modules\Auth\Models\User;
use Modules\Auth\Repositories\User\UserRepositoryInterface;
use Modules\Site\Repositories\Site\V1\SiteRepository;

class LabReportRequestService extends BaseRequestService
{
    public function __construct(
        private readonly LabTestParamRepository $labTestParamRepository,
        private readonly UserRepositoryInterface $userRepository,
        private readonly SiteRepository $siteRepository,
        private readonly LabReportInterface $labReportInterface,
        private readonly LabSampleInterface $labSampleInterface,
    ) {
        $this->jsonResource = new LabReportResource([]);
    }

    /**
     * @throws Exception
     */
    public function import(LabReportImportRequestDTO $requestDTO): bool
    {
        $reader = $this->readCSV($requestDTO->getFile());
        /** @var LabTestParam $labTestParams */
        $labTestParams = $this->labTestParamRepository->getById($requestDTO->getTestParamId());

        foreach ($reader->getRecords() as $record) {
            $labSampleData = $this->getLabSampleData($record, $labTestParams->lab_sample_type_id);
            $testResultData = $this->getTestResultData($record, $labTestParams);
            $labSample = LabSample::firstOrCreate(['sample_id' => $labSampleData['sample_id']], $labSampleData);
            $labSample->labTestResult()->create($testResultData);
        }

        return true;
    }

    private function readCSV(UploadedFile $uploadedFile): Reader
    {
        $stream = fopen($uploadedFile->path(), 'r');
        $csv = Reader::createFromStream($stream);
        $csv->setDelimiter(',');
        $csv->setHeaderOffset(0);

        return $csv;
    }

    private function getLabSampleData($record, $labSampleTypeId): array
    {
        $udoseSettings = $this->siteRepository->getById($record['site_id'])->load([
            'udoseRecordSettings' => function (Builder $builder) use ($record) {
                $builder->where(
                    'message_date',
                    '<=',
                    date(
                        'Y-m-d H:i:s',
                        strtotime($record['collected_date'].' '.$record['collected_time'])
                    )
                )
                    ->latest();
            },
        ]);

        return [
            LabSampleColumnConstant::SAMPLE_ID => $record['sample_id'],
            LabSampleColumnConstant::LAB_SAMPLE_TYPE_ID => $labSampleTypeId,
            LabSampleColumnConstant::SITE_ID => $record['site_id'],
            LabSampleColumnConstant::SAMPLE_KIND => $record['sample_kind'] ?? null,
            LabSampleColumnConstant::COLLECTED_DATETIME => date(
                'Y-m-d H:i:s',
                strtotime($record['collected_date'].' '.$record['collected_time'])
            ),
            LabSampleColumnConstant::RECEIVED_DATETIME => date(
                'Y-m-d H:i:s',
                strtotime($record['received_datetime']) ?: strtotime(
                    $record['collected_date'].' '.$record['collected_time']
                )
            ),
            LabSampleColumnConstant::SAMPLE_TAKEN_BY => $this->userRepository->getByName(
                $record['sample_taken_by']
            )?->id ?? 125, // 125 is for Sarah Mcilveen
            LabSampleColumnConstant::UDOSE_SETTING_ID => $udoseSettings->id ?? null,
            LabSampleColumnConstant::LATITUDE => $record['latitude'] ?? null,
            LabSampleColumnConstant::LONGITUDE => $record['longitude'] ?? null,
            LabSampleColumnConstant::PADDOCK => $record['paddock'] ?? null,
            LabSampleColumnConstant::GRASS_SPECIES => $record['grass_species'] ?? null,
            LabSampleColumnConstant::ANIMAL_SPECS => $record['animal_specs'] ?? null,

        ];
    }

    private function getTestResultData($record, LabTestParam $labTestParam): array
    {
        return [
            LabTestResultColumnConstant::ANALYSED_BY => $this->userRepository->getByName(
                $record['analysed_by']
            )->id ?? 125, // 125 is for Sarah Mcilveen
            LabTestResultColumnConstant::RESULTS => $this->mapTestParamsToResultSet($record, $labTestParam->params),
            LabTestResultColumnConstant::ANALYSED_DATE_TIME => date(
                'Y-m-d H:i:s',
                strtotime($record['analysed_date'] ?? '2024-01-01 12:00:00')
            ),
            LabTestResultColumnConstant::COMMENTS => $record['test_comments'] ?? '',
        ];
    }

    private function mapTestParamsToResultSet($record, $labTestParams)
    {
        foreach ($labTestParams as &$param) {
            if (isset($param['sub_params'])) {
                foreach ($param['sub_params'] as &$sub_param) {
                    $sub_param['result'] = $record[$sub_param['key']] ?? null;
                }
            } else {
                $param['result'] = $record[$param['key']] ?? null;
            }
        }

        return $labTestParams;
    }

    /**
     * @throws CustomException
     */
    public function create(
        LabReportCreateRequestDTO $labReportRequestDTO,
        array $labSampleIds
    ) {
        return $this->dbTransaction(
            function () use ($labSampleIds, $labReportRequestDTO) {
                $labReport = $this->labReportInterface->create($labReportRequestDTO->toArray());
                $this->associatedLabSamples($labReport, $labSampleIds);

                return $labReport;
            }
        );
    }

    protected function associatedLabSamples(LabReport $labReport, array $labSampleIds): void
    {
        $labSamples = $this->labSampleInterface->findById($labSampleIds);
        $labReport->labSamples()->saveMany($labSamples);
    }

    public function getLabReportList(LabReportListRequestDTO $labReportListRequestDTO): LengthAwarePaginator
    {
        return $this->paginationToResource(
            $this->labReportInterface->getPaginated(
                $labReportListRequestDTO->pageSize,
                closure: function (EloquentBuilder $builder) {
                    $builder->with(['labSamples.site', 'labSamples.labSampleType', 'customerProperty.customer'])
                        ->orderBy('id', 'desc');
                },
                criteria: new LabReportCriteria($labReportListRequestDTO)
            )
        );
    }

    public function getDetail(Request $request, int $id): Model|JsonResource
    {
        return $this->toJsonResource(
            $this->labReportInterface->getFirstByKey(
                key: 'id',
                value: $id,
                closure: function (EloquentBuilder $builder) {
                    $builder->with([
                        'labSamples.labTestResult',
                        'labSamples.udoseSetting.supplement',
                        'labSamples.labSampleType' => function ($query) {
                            $query->select('id', 'name');
                        },

                    ]);
                }
            )
        );
    }

    public function download(Request $request, int $id): Model|JsonResource
    {
        return $this->toJsonResource(
            $this->labReportInterface->getFirstByKey(
                key: 'id',
                value: $id,
                closure: function (EloquentBuilder $builder) {
                    $builder->with([
                        'labSamples' => function ($query) {
                            $query->select([
                                'id',
                                'sample_id',
                                'lab_report_id',
                                'udose_setting_id',
                                'collected_datetime',
                                'received_datetime',
                                'latitude',
                                'longitude',
                                'grass_species',
                                'animal_specs',
                                'lab_sample_type_id',
                                'paddock',
                                'sample_kind',
                            ])
                                ->with([
                                    'labTestResult',
                                    'udoseSetting' => function ($query) {
                                        $query->select(
                                            'id',
                                            'target_dose',
                                            'trigger_point',
                                            'external_device_id',
                                            'supplement_id'
                                        )
                                            ->with(['supplement:id,name']);
                                    },
                                    'labSampleType' => function ($query) {
                                        $query->select('id', 'name');
                                    },
                                ]);
                        },
                    ]);
                }
            )
        );
    }

    public function getPublishedLabReportList(Request $request): LengthAwarePaginator
    {
        $pageSize = $request->input('pageSize', Constants::DEFAULT_PAGE_SIZE);

        return $this->labReportInterface->getPaginated(
            $pageSize,
            function (EloquentBuilder $builder) {
                $builder->where(LabReportColumnConstant::STATUS, Status::STATUS_PUBLISHED)
                    ->whereHas('labSamples', function ($builder) {
                        $builder->whereNotNull(LabSampleColumnConstant::LAB_REPORT_ID);
                    })->with(['labSamples.labSampleType'])
                    ->orderByDesc('id');
            }
        );
    }

    public function getPublishedLabReportDetail(Request $request, int $id): Model|JsonResource
    {
        /** @var LabReport $labReport */
        $labReport = $this->labReportInterface->getFirstByKey(
            key: 'id',
            value: $id,
            closure: function (EloquentBuilder $builder) {
                $builder->where(LabReportColumnConstant::STATUS, Status::STATUS_PUBLISHED)
                    ->whereHas('labSamples', function ($builder) {
                        $builder->whereNotNull(LabSampleColumnConstant::LAB_REPORT_ID);
                    })->with([
                        'labSamples.labTestResult',
                        'labSamples.udoseSetting',
                        'labSamples.labSampleType' => function ($query) {
                            $query->select('id', 'name');
                        },
                    ]);
            }
        );

        $this->updateReadReport($id, $labReport);

        return $this->toJsonResource($labReport);
    }

    protected function updateReadReport(int $id, LabReport $labReport): void
    {
        /** @var User $user */
        $user = Auth::user();

        if (! $user->hasAnyRole(RoleConstants::ROLE_CUSTOMER, RoleConstants::ROLE_STATION_MANAGER)) {
            return;
        }

        if (is_null($labReport->read_at)) {
            $this->labReportInterface->update(
                data: [
                    LabReportColumnConstant::READ_AT => Carbon::now(),
                    LabReportColumnConstant::READ_BY => $this->getChangedByUserDetail(),
                ],
                id: $id
            );
        }
    }

    /**
     * @throws CustomException
     */
    public function update(int $id, LabReportCreateRequestDTO $labReportRequestDTO, array $labSampleIds)
    {
        return $this->dbTransaction(
            function () use ($labSampleIds, $labReportRequestDTO, $id) {
                /** @var LabReport $labReport */
                $labReport = $this->labReportInterface->update($labReportRequestDTO->toArray(), $id);
                $this->syncLabSamples($labReport, $labSampleIds);
                $labReport->refresh();

                return $labReport;
            }
        );
    }

    protected function syncLabSamples(LabReport $labReport, array $labSampleIds): void
    {
        $existingLabSampleIds = $labReport->labSamples()->pluck('id')->toArray();
        $labSampleIdsMakeNull = array_diff($existingLabSampleIds, $labSampleIds);
        $this->makeLabReportIdNull($labSampleIdsMakeNull);
        $newLabSampleIds = array_diff($labSampleIds, array_intersect($existingLabSampleIds, $labSampleIds));
        $this->associatedLabSamples($labReport, $newLabSampleIds);
    }

    protected function makeLabReportIdNull(array $labSampleIds): void
    {
        if (empty($labSampleIds)) {
            return;
        }
        $this->labSampleInterface->updatePatch([LabSampleColumnConstant::LAB_REPORT_ID => null], $labSampleIds);
    }

    public function updatePatch($id, Request $request): Model|JsonResource
    {
        $status = $request->input(LabReportColumnConstant::STATUS);

        $publishedBy = $this->getChangedByUserDetail();

        /** @var LabReport $labReport */
        $labReport = $this->labReportInterface->update(
            data: [LabReportColumnConstant::STATUS => $status, LabReportColumnConstant::PUBLISHED_BY => $publishedBy],
            id: $id
        );

        //        $this->sendEmailNotification($labReport);

        return $this->toJsonResource($labReport);
    }

    private function getChangedByUserDetail(): array
    {
        /** @var User $user */
        $user = Auth::user();

        return [
            'id' => $user->id,
            'name' => $user->first_name.' '.$user->last_name,
            'email' => $user->email,
        ];
    }

    public function getUnreadNotification(Request $request): array
    {
        $count = $this->labReportInterface->getAll(
            closure: function (EloquentBuilder $builder) {
                $builder->where(LabReportColumnConstant::STATUS, Status::STATUS_PUBLISHED)
                    ->whereNull(LabReportColumnConstant::READ_AT);
            }
        )->count();

        return ['unread_lab_report_count' => $count];
    }

    private function fetchRecords(Reader $reader, int $from, int $limit): TabularDataReader
    {
        $statement = Statement::create()
            ->offset($from)
            ->limit($limit);

        return $statement->process($reader);
    }

    private function sendEmailNotification(LabReport $labReport): void
    {
        if ($labReport->status !== Status::STATUS_PUBLISHED) {
            return;
        }

        $customerSnapshot = $labReport->customer_snapshot;

        if (! is_object($customerSnapshot) || empty($customerSnapshot->email)) {
            return;
        }

        Mail::to($customerSnapshot->email)
            ->send((new SendLabReport($labReport))->afterCommit());
    }
}
