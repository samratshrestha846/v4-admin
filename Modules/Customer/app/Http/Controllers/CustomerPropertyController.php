<?php

namespace Modules\Customer\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Customer\Http\Requests\CustomerProperty\CustomerPropertyCreateRequest;
use Modules\Customer\Http\Requests\CustomerProperty\CustomerPropertyListDTO;
use Modules\Customer\Http\Requests\CustomerProperty\CustomerPropertyListRequest;
use Modules\Customer\Http\Requests\CustomerProperty\CustomerPropertyRequestDTO;
use Modules\Customer\Http\Requests\CustomerProperty\CustomerPropertyUpdateRequest;
use Modules\Customer\Http\Responses\CustomerProperty\CustomerPropertyDetailResource;
use Modules\Customer\Services\RequestServices\CustomerPropertyRequestService;
use Modules\Setting\Exports\AgriwebbLivestockReportExport;
use Modules\Setting\Http\Requests\AgriwebbLivestock\AgriwebbLivestockListRequest;
use OpenApi\Attributes as OAA;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

/**
 * @CustomerPropertyController
 */
class CustomerPropertyController extends Controller
{
    use ResponseHelper;

    public function __construct(
        protected CustomerPropertyRequestService $customerPropertyRequestService
    ) {}

    /**
     * Show CustomerProperty List
     *
     * @OA\Get (
     *     path="/api/customer-properties",
     *     tags={"CustomerProperty"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *      name="search",
     *      description="Search CustomerProperty by name",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="string"
     *          ),
     *      ),
     *
     *      @OA\Parameter (
     *      name="sort",
     *      description="Sort CustomerProperty",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="string"
     *          ),
     *      ),
     *
     *      @OA\Parameter (
     *      name="direction",
     *      description="Sorting Direction",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="string"
     *          ),
     *      ),
     *
     *     @OA\Parameter (
     *      name="page",
     *      description="Page Number",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="integer",
     *          minimum=1
     *          ),
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull"
     *    ),
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function index(CustomerPropertyListRequest $request): JsonResponse
    {
        $requestDTO = (new CustomerPropertyListDTO)->fromRequest($request);

        return $this->responsePaginate($this->customerPropertyRequestService->getAllCustomerProperties($requestDTO));
    }

    /**
     * @return CustomerPropertyDetailResource
     *
     * @throws Exception
     */
    /**
     * Create a CustomerProperty
     *
     * @OA\Post(
     *     path="/api/customer-properties",
     *     tags={"CustomerProperty"},
     *     security={{"bearer":{}}},
     *
     *     @OA\RequestBody (
     *         required=true,
     *
     *         @OA\JsonContent(ref="#/components/schemas/CustomerPropertyCreateRequest")
     *     ),
     *
     *     @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_CREATED,
     *      description="Successful",
     *
     *     @OA\JsonContent(ref="#/components/schemas/CustomerPropertyResource")
     *     ),
     *
     *      @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *         description="Unauthorized",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     *
     *      @OA\Response(
     *        response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *        description="Forbidden Error",
     *
     *        @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *      ),
     *
     *      @OA\Response(
     *        response=\Illuminate\Http\Response::HTTP_UNPROCESSABLE_ENTITY,
     *        description="Validation failed which is unprocessable entity",
     *
     *        @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *      ),
     * )
     *
     * @throws CustomException
     */
    public function store(CustomerPropertyCreateRequest $request): JsonResponse
    {
        $requestDTO = (new CustomerPropertyRequestDTO)->fromRequest($request);

        return $this->responseCreated(
            $this->customerPropertyRequestService->create($requestDTO, $request->input('customer_property_managers'), $request->input('territory_managers'))
        );
    }

    /**
     * Show CustomerProperty detail
     *
     * @OA\Get (
     *     path="/api/customer-properties/{id}",
     *     tags={"CustomerProperty"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="id",
     *     in="path",
     *     description="ID of a CustomerProperty",
     *     required=true,
     *
     *      @OA\Schema(
     *          type="integer"
     *      ),
     *     ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull"
     *    ),
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function show(Request $request, int $id): JsonResponse
    {
        return $this->responseOk($this->customerPropertyRequestService->getCustomerDetails($request, $id));
    }

    /**
     * Update CustomerProperty
     *
     * @OA\Put (
     *     path="/api/customer-properties/{id}",
     *     tags={"CustomerProperty"},
     *     security={{"bearer":{}}},
     *
     *    @OA\Parameter (
     *      name="id",
     *      in="path",
     *      description="ID of a CustomerProperty",
     *      required=true,
     *
     *       @OA\Schema(
     *           type="integer"
     *       ),
     *      ),
     *
     *     @OA\RequestBody (
     *     required=true,
     *
     *     @OA\JsonContent(ref="#/components/schemas/CustomerPropertyUpdateRequest")
     *    ),
     *
     *     @OA\Response(
     *     response=\Illuminate\Http\Response::HTTP_OK,
     *     description="Successfull",
     *
     *     @OA\JsonContent(ref="#/components/schemas/CustomerPropertyResource")
     *      ),
     *
     *     @OA\Response(
     *          response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *          description="Unauthorized",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *      ),
     *
     *     @OA\Response(
     *     response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *     description="Forbidden Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNPROCESSABLE_ENTITY,
     *         description="Validation failed which is unprocessable entity",
     *
     *         @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *       ),
     * )
     *
     * @throws CustomException
     */
    public function update(CustomerPropertyUpdateRequest $request, int $id): JsonResponse
    {
        $requestDTO = (new CustomerPropertyRequestDTO)->fromRequest($request);

        return $this->responseUpdated(
            $this->customerPropertyRequestService->update(
                $requestDTO,
                $id,
                $request->input('customer_property_managers'),
                $request->input('territory_managers')
            )
        );
    }

    /**
     * Update CustomerProperty
     *
     * @OA\Post (
     *     path="/api/customer-properties/{id}/ceres-tag-settings",
     *     tags={"CustomerProperty"},
     *     security={{"bearer":{}}},
     *
     *    @OA\Parameter (
     *      name="id",
     *      in="path",
     *      description="ID of a CustomerProperty",
     *      required=true,
     *
     *       @OA\Schema(
     *           type="integer"
     *       ),
     *      ),
     *
     *     @OA\RequestBody (
     *     required=true,
     *
     *     @OA\JsonContent(ref="#/components/schemas/CustomerPropertyUpdateRequest")
     *    ),
     *
     *     @OA\Response(
     *     response=\Illuminate\Http\Response::HTTP_OK,
     *     description="Successfull",
     *
     *     @OA\JsonContent(ref="#/components/schemas/CustomerPropertyResource")
     *      ),
     *
     *     @OA\Response(
     *          response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *          description="Unauthorized",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *      ),
     *
     *     @OA\Response(
     *     response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *     description="Forbidden Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNPROCESSABLE_ENTITY,
     *         description="Validation failed which is unprocessable entity",
     *
     *         @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *       ),
     * )
     *
     * @throws CustomException
     */
    public function updateCeresTagSettings(CustomerPropertyUpdateRequest $request, int $id): JsonResponse
    {
        return $this->responseOk($this->customerPropertyRequestService->updateCeresTagSettings($request, $id, $request->input('settings')));
    }

    /**
     * Get CustomerProperty Setting Key
     *
     * @OA\Get (
     *     path="/api/customer-properties-setting-key",
     *     tags={"CustomerProperty"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Response(
     *     response=200,
     *     description="Successfull"
     *   ),
     *     @OA\Response(
     *     response=500,
     *     description="Server Error"
     *  ),
     * )
     */
    public function getSettingKey(Request $request): array
    {
        return $this->customerPropertyRequestService->getSettingKey($request);
    }

    /**
     * Show CustomerProperty List
     *
     * @OA\Get (
     *     path="/api/dropdown/customer-properties",
     *     tags={"Dropdown"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *       name="customer_id",
     *       in="query",
     *       description="ID of a Customer",
     *
     *        @OA\Schema(
     *            type="integer"
     *        ),
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull"
     *    ),
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function dropdown(Request $request): JsonResponse
    {
        $customerPropertyRequestDTO = (new CustomerPropertyListDTO)->fromRequest($request);

        return $this->responseOk($this->customerPropertyRequestService->getAllCustomerPropertyDropdown($customerPropertyRequestDTO));
    }

    /**
     * Show CustomerProperty wise sites List
     *
     * @OA\Get (
     *     path="/api/dropdown/customer-properties/{id}/sites",
     *     tags={"Dropdown"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *       name="id",
     *       in="path",
     *       description="ID of a CustomerProperty",
     *       required=true,
     *
     *        @OA\Schema(
     *            type="integer"
     *        ),
     *       ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull"
     *    ),
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function customerPropertySitesDropdown(Request $request, $customerPropertyId)
    {
        return $this->responseOk($this->customerPropertyRequestService->getCustomerPropertySites($customerPropertyId));
    }

    /**
     * Show CustomerProperty List
     *
     * @OA\Get (
     *     path="/api/customer-properties/{id}/geo-locations",
     *     tags={"CustomerProperty"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *       name="id",
     *       in="path",
     *       description="ID of a CustomerProperty",
     *       required=true,
     *
     *        @OA\Schema(
     *            type="integer"
     *        ),
     *       ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull"
     *    ),
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function geoLocation(Request $request, $customerPropertyId)
    {
        return $this->responseOk($this->customerPropertyRequestService->getSiteGeoLocations($customerPropertyId));
    }

    public function labResultList(Request $request, $id): JsonResponse
    {
        return $this->responseOk($this->customerPropertyRequestService->getLabResultList($request, $id));
    }

    /**
     * @OA\Get(
     *     path="/api/cerestag/account-identifiers",
     *     tags={"Authentication"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Response(
     *      response=200,
     *      description="Success - get the list of customer properties",
     *
     *      @OA\JsonContent(
     *          type="array",items=@OA\Items(type="object",ref="#/components/schemas/CustomerPropertyCeresTagIdentifierResource")
     *       ),
     *     ),
     *
     *      @OA\Response(
     *         response=401,
     *         description="Unauthorized"
     *     ),
     * )
     */
    public function getCeresTagListByUser(): JsonResponse
    {
        return response()->json($this->customerPropertyRequestService->getCeresTagIdentifiersByCustomerId(auth()->user()->{'customer_id'}));
    }

    #[
        OAA\Get(
            path: '/api/customer-properties/{id}/agriwebb-livestocks',
            summary: 'Get list of Agriwebb Livestocks',
            security: [['bearer' => []]],
            tags: ['Agriwebb Livestocks'],
        ),
        OAA\Parameter(
            name: 'id',
            description: 'ID of the customer property',
            in: 'path',
            schema: new OAA\Schema(type: 'int', format: 'int64'),
        ),
        OAA\Parameter(
            name: 'date_form',
            description: 'Start Date',
            in: 'query',
            schema: new OAA\Schema(type: 'string'),
        ),
        OAA\Parameter(
            name: 'date_to',
            description: 'End Date',
            in: 'query',
            schema: new OAA\Schema(type: 'string', format: 'int64'),
        ),
        OAA\Response(
            response: ResponseAlias::HTTP_OK,
            description: 'Successful operation',
            content: new OAA\JsonContent(
                properties: [
                    new OAA\Property(property: 'status', type: 'string', example: 'Ok'),
                    new OAA\Property(property: 'message', type: 'string', example: 'Operation completed successfully.'),
                    new OAA\Property(property: 'body', type: 'array', items: new OAA\Items(ref: '#/components/schemas/AgriwebbLivestockResource')),

                ]
            ),
        ),
        OAA\Response(
            response: ResponseAlias::HTTP_UNAUTHORIZED,
            description: 'Unauthenticated',
            content: new OAA\JsonContent(ref: '#/components/schemas/Unauthenticated'),
        ),
        OAA\Response(
            response: ResponseAlias::HTTP_FORBIDDEN,
            description: 'Forbidden',
            content: new OAA\JsonContent(ref: '#/components/schemas/Forbidden'),
        )
    ]
    public function getAgriWebbLivestocks(AgriwebbLivestockListRequest $request, int $id): JsonResponse
    {
        return $this->responsePaginate($this->customerPropertyRequestService->getAgriWebbLivestockList($request->toDto(), $id));
    }

    /**
     * @throws \PhpOffice\PhpSpreadsheet\Exception
     * @throws \PhpOffice\PhpSpreadsheet\Writer\Exception
     */
    #[
        OAA\Get(
            path: '/api/export/customer-properties/{id}/agriwebb-livestocks',
            summary: 'Export Agri Webb Livestock Data',
            security: [['bearer' => []]],
            tags: ['Export'],
        ),
        OAA\Parameter(
            name: 'id',
            description: 'ID of the customer property',
            in: 'path',
            schema: new OAA\Schema(type: 'int', format: 'int64'),
        ),
        OAA\Parameter(
            name: 'date_form',
            description: 'Start Date',
            in: 'query',
            schema: new OAA\Schema(type: 'string'),
        ),
        OAA\Parameter(
            name: 'date_to',
            description: 'End Date',
            in: 'query',
            schema: new OAA\Schema(type: 'string', format: 'int64'),
        ),
        OAA\Response(
            response: ResponseAlias::HTTP_OK,
            description: 'Resource fetched successfully',
            content: new OAA\Attachable,
        ),
        OAA\Response(
            response: ResponseAlias::HTTP_UNAUTHORIZED,
            description: 'Unauthenticated',
            content: new OAA\JsonContent(ref: '#/components/schemas/Unauthenticated'),
        ),
        OAA\Response(
            response: ResponseAlias::HTTP_FORBIDDEN,
            description: 'Forbidden',
            content: new OAA\JsonContent(ref: '#/components/schemas/Forbidden'),
        )
    ]
    public function exportAgriWebbLivestocks(AgriwebbLivestockListRequest $request, int $id): BinaryFileResponse
    {
        $exportable = $this->customerPropertyRequestService->getExportData($request->toDto(), $id);

        return Excel::download(new AgriwebbLivestockReportExport($exportable),
            fileName: 'agri-webb-livestock-report.xlsx',
            writerType: \Maatwebsite\Excel\Excel::XLSX
        );
    }
}
