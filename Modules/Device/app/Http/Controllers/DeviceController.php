<?php

declare(strict_types=1);

namespace Modules\Device\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Device\SiteLocationListRequest;
use App\Http\Requests\Device\SiteLocationListRequestDTO;
use App\Models\Concerns\ColumnConstants\SiteLocationColumnConstant;
use App\Services\RequestServices\SiteLocationRequestService;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use JsonException;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Device\Exports\DeviceExport;
use Modules\Device\Exports\DeviceFreshInstallationExport;
use Modules\Device\Exports\DeviceSwapOverExport;
use Modules\Device\Http\Requests\Device\DeviceExportFreshInstallationRequest;
use Modules\Device\Http\Requests\Device\DeviceExportFreshInstallationRequestDTO;
use Modules\Device\Http\Requests\Device\DeviceExportReportRequest;
use Modules\Device\Http\Requests\Device\DeviceListRequest;
use Modules\Device\Http\Requests\Device\DeviceListRequestDTO;
use Modules\Device\Http\Requests\Device\DeviceRequest;
use Modules\Device\Http\Requests\Device\DeviceRequestDTO;
use Modules\Device\Http\Requests\Device\DeviceStockRequest;
use Modules\Device\Http\Requests\Device\DeviceStockRequestDTO;
use Modules\Device\Services\DeviceConfigurationRequestService;
use Modules\Device\Services\DeviceRequestService;
use Modules\Site\Services\RequestServices\UDoseSiteService;
use OpenApi\Attributes as OAA;
use OpenApi\Attributes\JsonContent;
use PhpOffice\PhpSpreadsheet\Exception;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

/**
 * @DeviceController
 */
class DeviceController extends Controller
{
    use ResponseHelper;

    public function __construct(
        protected DeviceRequestService $deviceRequestService,
        protected DeviceConfigurationRequestService $deviceConfigurationRequestService,
        protected UDoseSiteService $doseSiteService,
        protected SiteLocationRequestService $siteLocationRequestService,
    ) {}

    #[OAA\Get(
        path: '/api/devices',
        security: [['bearer' => []]],
        tags: ['Device'],
        parameters: [
            new OAA\Parameter(
                name: 'search',
                description: 'Search Device by name',
                in: 'query',
                schema: new OAA\Schema(type: 'string')
            ),
            new OAA\Parameter(
                name: 'type',
                description: 'Device Type',
                in: 'query',
                schema: new OAA\Schema(type: 'string')
            ),
            new OAA\Parameter(
                name: 'telemetry',
                description: 'Device Telemetry',
                in: 'query',
                schema: new OAA\Schema(type: 'string')
            ),
            new OAA\Parameter(
                name: 'stock_type_id',
                description: 'Stock Type Id',
                in: 'query',
                schema: new OAA\Schema(type: 'integer')
            ),
            new OAA\Parameter(
                name: 'config',
                description: 'Device Configuration Id',
                in: 'query',
                schema: new OAA\Schema(type: 'integer')
            ),
            new OAA\Parameter(
                name: 'query_type',
                description: 'Fetch device list by query type: dropdown (for dropdown values in form)',
                in: 'query',
                schema: new OAA\Schema(type: 'string')
            ),
            new OAA\Parameter(
                name: 'action',
                description: 'Query type: dropdown (for dropdown values in form), Action: add, edit, filter',
                in: 'query',
                schema: new OAA\Schema(type: 'string')
            ),
            new OAA\Parameter(
                name: 'device_id',
                description: 'Query type: action, Attach the id on edit',
                in: 'query',
                schema: new OAA\Schema(type: 'integer', minimum: 1)
            ),
            new OAA\Parameter(
                name: 'tag_ids',
                description: 'Enter Tag Ids Eg: [1,2]',
                in: 'query',
                schema: new OAA\Schema(type: 'string')
            ),
            new OAA\Parameter(
                name: 'page',
                description: 'Page Number',
                in: 'query',
                schema: new OAA\Schema(type: 'integer', minimum: 1)
            ),
            new OAA\Parameter(
                name: 'paginate',
                description: 'Per Page',
                in: 'query',
                schema: new OAA\Schema(type: 'integer', minimum: 1)
            ),
        ],
        responses: [
            new OAA\Response(
                response: ResponseAlias::HTTP_OK,
                description: 'Successful',
                content: [new JsonContent(ref: '#/components/schemas/DeviceListResource')]
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_FORBIDDEN,
                description: 'Forbidden Error',
                content: [new JsonContent(ref: '#/components/schemas/Forbidden')]
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized Error',
                content: [new JsonContent(ref: '#/components/schemas/Unauthenticated')]
            ),
        ]
    )]
    public function index(DeviceListRequest $request): JsonResponse
    {
        $deviceListRequestDTO = (new DeviceListRequestDTO)->fromRequest($request);

        return $this->responsePaginate($this->deviceRequestService->getList($deviceListRequestDTO));
    }

    /**
     * @throws Exception
     * @throws \PhpOffice\PhpSpreadsheet\Writer\Exception
     */
    #[OAA\Get(
        path: '/api/export/devices/fresh-installations',
        security: [['bearer' => []]],
        tags: ['Export'],
        parameters: [
            new OAA\Parameter(
                name: 'as_of_date_from',
                description: 'Date from',
                in: 'query',
                required: true,
                schema: new OAA\Schema(type: 'string', format: 'date')
            ),
            new OAA\Parameter(
                name: 'as_of_date_to',
                description: 'Date to',
                in: 'query',
                required: true,
                schema: new OAA\Schema(type: 'string', format: 'date')
            ),
        ],
        responses: [
            new OAA\Response(
                response: ResponseAlias::HTTP_OK,
                description: 'Successful',
                content: new OAA\Attachable(properties: [])
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_FORBIDDEN,
                description: 'Forbidden Error',
                content: new JsonContent(ref: '#/components/schemas/Forbidden')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized Error',
                content: new JsonContent(ref: '#/components/schemas/Unauthenticated')
            ),
        ]
    )]
    public function exportFreshInstallations(DeviceExportFreshInstallationRequest $request): BinaryFileResponse
    {
        $requestDTO = new DeviceExportFreshInstallationRequestDTO(
            $request->input('as_of_date_from'),
            $request->input('as_of_date_to')
        );
        $exportable = $this->doseSiteService->getSiteFreshInstallation($requestDTO);

        return Excel::download(
            new DeviceFreshInstallationExport($exportable),
            'device-fresh-installation.xlsx',
            \Maatwebsite\Excel\Excel::XLSX
        );
    }

    /**
     * @throws Exception
     * @throws \PhpOffice\PhpSpreadsheet\Writer\Exception
     */
    #[OAA\Get(
        path: '/api/export/devices/swap-overs',
        security: [['bearer' => []]],
        tags: ['Export'],
        parameters: [
            new OAA\Parameter(
                name: 'as_of_date_from',
                description: 'Date from',
                in: 'query',
                required: true,
                schema: new OAA\Schema(type: 'string', format: 'date')
            ),
            new OAA\Parameter(
                name: 'as_of_date_to',
                description: 'Date to',
                in: 'query',
                required: true,
                schema: new OAA\Schema(type: 'string', format: 'date')
            ),
        ],
        responses: [
            new OAA\Response(
                response: ResponseAlias::HTTP_OK,
                description: 'Successful',
                content: new OAA\Attachable(properties: [])
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_FORBIDDEN,
                description: 'Forbidden Error',
                content: new JsonContent(ref: '#/components/schemas/Forbidden')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized Error',
                content: new JsonContent(ref: '#/components/schemas/Unauthenticated')
            ),
        ]
    )]
    public function exportSwapOvers(DeviceExportFreshInstallationRequest $request): BinaryFileResponse
    {
        $requestDTO = new DeviceExportFreshInstallationRequestDTO(
            $request->input('as_of_date_from'),
            $request->input('as_of_date_to')
        );

        $exportable = $this->deviceRequestService->siteLocationSwapOverQuery($requestDTO);

        return Excel::download(
            new DeviceSwapOverExport($exportable),
            'device-swap-overs.xlsx',
            \Maatwebsite\Excel\Excel::XLSX
        );
    }

    /**
     * @throws CustomException
     */
    #[OAA\Post(
        path: '/api/devices',
        security: [['bearer' => []]],
        requestBody: new OAA\RequestBody(
            request: 'AddDevice',
            description: 'Device object to be stored',
            content: new JsonContent(ref: '#/components/schemas/DeviceRequest')
        ),
        tags: ['Device'],
        responses: [
            new OAA\Response(
                response: ResponseAlias::HTTP_CREATED,
                description: 'Created Successfully',
                content: new JsonContent(ref: '#/components/schemas/DeviceResource')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_FORBIDDEN,
                description: 'Forbidden Error',
                content: new JsonContent(ref: '#/components/schemas/Forbidden')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized Error',
                content: new JsonContent(ref: '#/components/schemas/Unauthenticated')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNPROCESSABLE_ENTITY,
                description: 'Validation failed which is unprocessable entity',
                content: new JsonContent(ref: '#/components/schemas/UnprocessableEntity')
            ),
        ]
    )]
    public function store(DeviceRequest $request): JsonResponse
    {
        $deviceCreateRequestDTO = (new DeviceRequestDTO)->fromRequest($request);
        $tagIds = json_decode($request->input('tag_ids'));

        return $this->responseCreated($this->deviceRequestService->create($deviceCreateRequestDTO, $tagIds));
    }

    #[OAA\Get(
        path: '/api/devices/{id}',
        security: [['bearer' => []]],
        tags: ['Device'],
        parameters: [
            new OAA\Parameter(
                name: 'id',
                description: 'ID of a Device',
                in: 'path',
                required: true,
                schema: new OAA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OAA\Response(
                response: ResponseAlias::HTTP_OK,
                description: 'Successful',
                content: new JsonContent(ref: '#/components/schemas/DeviceResource')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_FORBIDDEN,
                description: 'Forbidden Error',
                content: new JsonContent(ref: '#/components/schemas/Forbidden')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized',
                content: new JsonContent(ref: '#/components/schemas/Unauthenticated')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNPROCESSABLE_ENTITY,
                description: 'Validation failed which is unprocessable entity',
                content: new JsonContent(ref: '#/components/schemas/UnprocessableEntity')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_INTERNAL_SERVER_ERROR,
                description: 'Server Error'
            ),
        ]
    )]
    public function show(Request $request, $id): JsonResponse
    {
        return $this->responseOk($this->deviceRequestService->getDetail((int) $id));
    }

    /**
     * @throws CustomException
     * @throws JsonException
     */
    #[OAA\Put(
        path: '/api/devices/{id}',
        security: [['bearer' => []]],
        requestBody: new OAA\RequestBody(
            request: 'UpdateDevice',
            description: 'Device object to be updated',
            content: new JsonContent(ref: '#/components/schemas/DeviceRequest')
        ),
        tags: ['Device'],
        parameters: [
            new OAA\Parameter(
                name: 'id',
                description: 'ID of a Device',
                in: 'path',
                required: true,
                schema: new OAA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OAA\Response(
                response: ResponseAlias::HTTP_OK,
                description: 'Successful',
                content: new JsonContent(ref: '#/components/schemas/DeviceResource')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_FORBIDDEN,
                description: 'Forbidden Error',
                content: new JsonContent(ref: '#/components/schemas/Forbidden')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized',
                content: new JsonContent(ref: '#/components/schemas/Unauthenticated')
            ),
        ]
    )]
    public function update(DeviceRequest $request, $id): JsonResponse
    {
        $deviceCreateRequestDTO = (new DeviceRequestDTO)->fromRequest($request);
        $tagIds = (array) json_decode($request->input('tag_ids'), false, 512, JSON_THROW_ON_ERROR);

        return $this->responseUpdated($this->deviceRequestService->update($deviceCreateRequestDTO, $tagIds, (int) $id));
    }

    #[OAA\Get(
        path: '/api/device-configurations',
        security: [['bearer' => []]],
        tags: ['Device'],
        responses: [
            new OAA\Response(
                response: ResponseAlias::HTTP_OK,
                description: 'Successful',
                content: new JsonContent(ref: '#/components/schemas/DeviceConfigurationResource')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_FORBIDDEN,
                description: 'Forbidden Error',
                content: new JsonContent(ref: '#/components/schemas/Forbidden')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized',
                content: new JsonContent(ref: '#/components/schemas/Unauthenticated')
            ),
        ]
    )]
    public function configuration(Request $request): JsonResponse
    {
        return $this->responseOk($this->deviceConfigurationRequestService->getDeviceConfigurations($request));
    }

    /**
     * @throws CustomException
     */
    #[OAA\Post(
        path: '/api/devices/{id}/stock-types',
        security: [['bearer' => []]],
        requestBody: new OAA\RequestBody(
            request: 'UpdateStockType',
            description: 'Device Stock Type',
            content: new JsonContent(ref: '#/components/schemas/DeviceStockRequest')
        ),
        tags: ['Device'],
        parameters: [
            new OAA\Parameter(
                name: 'id',
                description: 'ID of a Device',
                in: 'path',
                required: true,
                schema: new OAA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OAA\Response(
                response: ResponseAlias::HTTP_OK,
                description: 'Successful'
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized',
                content: new JsonContent(ref: '#/components/schemas/Unauthenticated')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_FORBIDDEN,
                description: 'Forbidden Error',
                content: new JsonContent(ref: '#/components/schemas/Forbidden')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNPROCESSABLE_ENTITY,
                description: 'Validation failed which is unprocessable entity',
                content: new JsonContent(ref: '#/components/schemas/UnprocessableEntity')
            ),
        ]
    )]
    public function updateStock(DeviceStockRequest $request, $id): JsonResponse
    {
        $deviceStockRequestDTO = (new DeviceStockRequestDTO)->fromRequest($request);

        return $this->responseOk($this->deviceRequestService->updateStock($deviceStockRequestDTO, (int) $id));
    }

    /**
     * @throws Exception
     * @throws \PhpOffice\PhpSpreadsheet\Writer\Exception
     */
    #[OAA\Get(
        path: '/api/export/devices',
        security: [['bearer' => []]],
        tags: ['Export'],
        parameters: [
            new OAA\Parameter(
                name: 'search',
                description: 'Search Device by name',
                in: 'query',
                schema: new OAA\Schema(type: 'string')
            ),
            new OAA\Parameter(
                name: 'type',
                description: 'Device Type',
                in: 'query',
                schema: new OAA\Schema(type: 'string')
            ),
            new OAA\Parameter(
                name: 'telemetry',
                description: 'Device Telemetry',
                in: 'query',
                schema: new OAA\Schema(type: 'string')
            ),
            new OAA\Parameter(
                name: 'stock_type_id',
                description: 'Stock Type Id',
                in: 'query',
                schema: new OAA\Schema(type: 'integer')
            ),
            new OAA\Parameter(
                name: 'config',
                description: 'Device Configuration Id',
                in: 'query',
                schema: new OAA\Schema(type: 'integer')
            ),
            new OAA\Parameter(
                name: 'device_id',
                description: 'Query type: action, Attach the id on edit',
                in: 'query',
                schema: new OAA\Schema(
                    type: 'integer',
                    minimum: 1
                )
            ),
            new OAA\Parameter(
                name: 'tag_ids',
                description: 'Enter Tag Ids Eg: [1,2]',
                in: 'query',
                schema: new OAA\Schema(type: 'string')
            ),
            new OAA\Parameter(
                name: 'as_of_date',
                description: 'date',
                in: 'query',
                schema: new OAA\Schema(
                    type: 'string',
                    format: 'date'
                )
            ),
        ],
        responses: [
            new OAA\Response(
                response: ResponseAlias::HTTP_OK,
                description: 'Successful'
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_FORBIDDEN,
                description: 'Forbidden Error',
                content: new JsonContent(ref: '#/components/schemas/Forbidden')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Forbidden Error',
                content: new JsonContent(ref: '#/components/schemas/Unauthenticated')
            ),
        ]
    )]
    public function export(DeviceExportReportRequest $request): BinaryFileResponse
    {
        $requestDTO = (new DeviceListRequestDTO)->fromRequest($request);

        $exportable = $this->deviceRequestService->getExportData($requestDTO);

        return Excel::download(new DeviceExport($exportable), 'device.xlsx', \Maatwebsite\Excel\Excel::XLSX);
    }

    #[OAA\Get(
        path: '/api/dropdown/devices',
        security: [['bearer' => []]],
        tags: ['Dropdown'],
        parameters: [
            new OAA\Parameter(
                name: 'device_type',
                description: 'Device configuration type',
                in: 'query',
                schema: new OAA\Schema(type: 'string')
            ),
            new OAA\Parameter(
                name: 'action',
                description: 'Query action: form, filter',
                in: 'query',
                schema: new OAA\Schema(type: 'string')
            ),
            new OAA\Parameter(
                name: 'device_id',
                description: 'Query type: action, Attach the id on edit',
                in: 'query',
                schema: new OAA\Schema(
                    type: 'integer',
                    minimum: 1
                )
            ),
            new OAA\Parameter(
                name: 'is_test_site',
                description: 'Is Test Site',
                in: 'query',
                schema: new OAA\Schema(
                    type: 'boolean',
                    example: false
                )
            ),
        ],
        responses: [
            new OAA\Response(
                response: ResponseAlias::HTTP_OK,
                description: 'Successful',
                content: new OAA\JsonContent(ref: '#/components/schemas/DeviceShortResources')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_FORBIDDEN,
                description: 'Forbidden Error',
                content: new OAA\JsonContent(ref: '#/components/schemas/Forbidden')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized',
                content: new OAA\JsonContent(ref: '#/components/schemas/Unauthenticated')
            ),
        ]
    )]
    public function dropdown(Request $request): JsonResponse
    {
        $deviceListRequestDTO = (new DeviceListRequestDTO)->fromRequest($request);

        return $this->responseOk($this->deviceRequestService->getDeviceListForDropdown($deviceListRequestDTO));
    }

    /**
     * @throws BindingResolutionException
     */
    #[OAA\Post(
        path: '/api/devices/{id}/locations',
        security: [['bearer' => []]],
        tags: ['Device'],
        parameters: [
            new OAA\Parameter(
                name: 'id',
                description: 'Device id',
                in: 'path',
                required: true,
                schema: new OAA\Schema(type: 'string')
            ),
        ],
        responses: [
            new OAA\Response(
                response: ResponseAlias::HTTP_OK,
                description: 'Successful'
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_FORBIDDEN,
                description: 'Forbidden Error',
                content: new OAA\JsonContent(ref: '#/components/schemas/Forbidden')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized',
                content: new OAA\JsonContent(ref: '#/components/schemas/Unauthenticated')
            ),
        ]
    )]
    public function updateLocation(Request $request, $id): JsonResponse
    {
        $this->deviceRequestService->updateLocation((int) $id);

        return $this->responseOk([], 'Site Location update has been submitted successfully');
    }

    #[OAA\Get(
        path: '/api/device-counts',
        security: [['bearer' => []]],
        tags: ['Device'],
        responses: [
            new OAA\Response(
                response: ResponseAlias::HTTP_OK,
                description: 'Successful',
                content: new OAA\JsonContent(
                    properties: [
                        new OAA\Property(
                            property: 'message',
                            title: 'Message Code',
                            description: 'Message',
                            type: 'string'
                        ),
                        new OAA\Property(
                            property: 'token',
                            title: 'Random token',
                            description: 'Random token',
                            type: 'string'
                        ),
                        new OAA\Property(
                            property: 'body',
                            type: 'array',
                            items: new OAA\Items(
                                properties: [
                                    new OAA\Property(
                                        property: 'device_count',
                                        type: 'integer',
                                        example: 23
                                    ),
                                    new OAA\Property(
                                        property: 'stock_type_id',
                                        type: 'integer',
                                        example: 1
                                    ),
                                    new OAA\Property(
                                        property: 'stock_type',
                                        properties: [
                                            new OAA\Property(
                                                property: 'id',
                                                type: 'integer',
                                                example: 1
                                            ),
                                            new OAA\Property(
                                                property: 'name',
                                                type: 'string',
                                                example: 'Installed'
                                            ),
                                            new OAA\Property(
                                                property: 'slug',
                                                type: 'string',
                                                example: 'production'
                                            ),
                                        ],
                                        type: 'object'
                                    ),
                                ],
                                type: 'object'
                            )
                        ),
                    ]
                )
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_FORBIDDEN,
                description: 'Forbidden Error',
                content: new OAA\JsonContent(ref: '#/components/schemas/Forbidden')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized',
                content: new OAA\JsonContent(ref: '#/components/schemas/Unauthenticated')
            ),
        ]
    )]
    public function deviceCountByStockType(Request $request): JsonResponse
    {
        return $this->responseOk($this->deviceRequestService->countByStockType());
    }

    #[OAA\Get(
        path: '/api/device-logs',
        security: [['bearer' => []]],
        tags: ['Device'],
        parameters: [
            new OAA\Parameter(
                name: 'device_id',
                description: 'Device id',
                in: 'query',
                required: false,
                schema: new OAA\Schema(type: 'integer')
            ),
            new OAA\Parameter(
                name: 'site_id',
                description: 'Site id',
                in: 'query',
                required: false,
                schema: new OAA\Schema(type: 'integer')
            ),
            new OAA\Parameter(
                name: 'date_from',
                description: 'Date from',
                in: 'query',
                required: false,
                schema: new OAA\Schema(
                    type: 'string',
                    format: 'date'
                )
            ),
            new OAA\Parameter(
                name: 'date_to',
                description: 'Date to',
                in: 'query',
                required: false,
                schema: new OAA\Schema(
                    type: 'string',
                    format: 'date'
                )
            ),
            new OAA\Parameter(
                name: 'action_type',
                description: 'Action Type',
                in: 'query',
                required: false,
                schema: new OAA\Schema(
                    type: 'string',
                    enum: SiteLocationColumnConstant::ACTION_TYPES
                )
            ),
            new OAA\Parameter(
                name: 'sort_by',
                description: 'Sort By',
                in: 'query',
                required: false,
                schema: new OAA\Schema(
                    type: 'string',
                    enum: SiteLocationColumnConstant::ALLOWED_SORTING_KEYS
                )
            ),
            new OAA\Parameter(
                name: 'sort_direction',
                description: 'Sort Direction',
                in: 'query',
                required: false,
                schema: new OAA\Schema(
                    type: 'string',
                    enum: ['ASC', 'DESC']
                )
            ),
        ],
        responses: [
            new OAA\Response(
                response: ResponseAlias::HTTP_OK,
                description: 'Successful',
                content: new OAA\JsonContent(
                    properties: [
                        new OAA\Property(
                            property: 'message',
                            title: 'Message Code',
                            description: 'Message',
                            type: 'string'
                        ),
                        new OAA\Property(
                            property: 'token',
                            title: 'Random token',
                            description: 'Random token',
                            type: 'string'
                        ),
                        new OAA\Property(
                            property: 'body',
                            ref: '#/components/schemas/SiteLocationListResource'
                        ),
                    ]
                )
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_FORBIDDEN,
                description: 'Forbidden Error',
                content: new OAA\JsonContent(ref: '#/components/schemas/Forbidden')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized',
                content: new OAA\JsonContent(ref: '#/components/schemas/Unauthenticated')
            ),
        ]
    )]
    public function deviceLogs(SiteLocationListRequest $siteLocationListRequest): JsonResponse
    {
        $siteLocationListRequestDTO = (new SiteLocationListRequestDTO)->fromRequest($siteLocationListRequest);

        return $this->responsePaginate($this->siteLocationRequestService->getList($siteLocationListRequestDTO));
    }

    #[OAA\Get(
        path: '/api/devices/{id}/locations',
        security: [['bearer' => []]],
        tags: ['Device'],
        parameters: [
            new OAA\Parameter(
                name: 'id',
                description: 'ID of a Device',
                in: 'path',
                required: true,
                schema: new OAA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OAA\Response(
                response: ResponseAlias::HTTP_OK,
                description: 'Successful',
                content: new OAA\JsonContent(
                    properties: [
                        new OAA\Property(
                            property: 'message',
                            title: 'Message Code',
                            description: 'Message',
                            type: 'string'
                        ),
                        new OAA\Property(
                            property: 'token',
                            title: 'Random token',
                            description: 'Random token',
                            type: 'string'
                        ),
                        new OAA\Property(
                            property: 'body',
                            ref: '#/components/schemas/SiteLocationListResource'
                        ),
                    ]
                )
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_FORBIDDEN,
                description: 'Forbidden Error',
                content: new JsonContent(ref: '#/components/schemas/Forbidden')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized',
                content: new JsonContent(ref: '#/components/schemas/Unauthenticated')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNPROCESSABLE_ENTITY,
                description: 'Validation failed which is unprocessable entity',
                content: new JsonContent(ref: '#/components/schemas/UnprocessableEntity')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_INTERNAL_SERVER_ERROR,
                description: 'Server Error'
            ),
        ]
    )]
    public function getDeviceLocationHistoryList(int $id): JsonResponse
    {
        return $this->responsePaginate($this->siteLocationRequestService->getDeviceHistoryListById($id));
    }
}
