<?php

namespace App\Http\Controllers\Referrer;

use App\Concerns\Response\ResponseHelper;
use App\Constants\Constants;
use App\Http\Controllers\Controller;
use App\Http\Requests\Referrer\ReferrerContractListRequest;
use App\Http\Requests\Referrer\ReferrerContractListRequestDTO;
use App\Http\Requests\Referrer\ReferrerListRequest;
use App\Http\Requests\Referrer\ReferrerListRequestDTO;
use App\Http\Requests\Referrer\ReferrerRequest;
use App\Http\Requests\Referrer\ReferrerRequestDTO;
use App\Http\Requests\Sale\SaleListRequest;
use App\Http\Requests\Sale\SaleListRequestDTO;
use App\Services\RequestServices\ReferrerRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Customer\Http\Requests\Customer\CustomerListRequestDTO;
use OpenApi\Annotations as OA;

class ReferrerController extends Controller
{
    use ResponseHelper;

    public function __construct(private ReferrerRequestService $requestService) {}

    /**
     * Show Referrer List
     *
     * @OA\Get (
     *     path="/api/referrers",
     *     tags={"Referrer"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="search",
     *        description="Search Referrer by name",
     *        in="query",
     *
     *        @OA\Schema(
     *          type="string"
     *        ),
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
     *      @OA\Parameter (
     *      name="page_size",
     *      description="Per Size",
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
     *      description="Successfull",
     *
     *      @OA\JsonContent(ref="#/components/schemas/ReferrerListResource")
     *    ),
     *
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *      description="Forbidden Error",
     *
     *      @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *    ),
     *
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *      description="Forbidden Error",
     *
     *      @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *    ),
     *
     * )
     */
    public function index(ReferrerListRequest $request): JsonResponse
    {
        $requestDTO = (new ReferrerListRequestDTO(
            search: $request->input('search'),
            pageSize: $request->input('page_size', Constants::DEFAULT_PAGE_SIZE)
        ));

        return $this->responsePaginate($this->requestService->getList($requestDTO));
    }

    /**
     * Show Device dropdown List
     *
     * @OA\Get (
     *     path="/api/dropdown/referrers",
     *     tags={"Dropdown"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull",
     *
     *      @OA\JsonContent(ref="#/components/schemas/ReferrerDropdownResource")
     *    ),
     *
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *      description="Forbidden Error",
     *
     *      @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *    ),
     *
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *      description="Forbidden Error",
     *
     *      @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *    ),
     *
     * )
     */
    public function dropdown(ReferrerListRequest $request): JsonResponse
    {
        return $this->responseOk($this->requestService->getDropdownList());
    }

    /**
     * Create Referrer Api
     *
     * @OA\Post (
     *     path="/api/referrers",
     *     tags={"Referrer"},
     *     security={{"bearer":{}}},
     *
     *     @OA\RequestBody(
     *
     *        @OA\MediaType(
     *          mediaType="multipart/form-data",
     *
     *          @OA\Schema(
     *              required={"first_name", "email", "email", "phone_number", "contract_file", "address", "contract_effective_date", "contract_expiry_date"},
     *
     *              @OA\Property(property="first_name", type="string"),
     *              @OA\Property(property="last_name", type="string"),
     *              @OA\Property(property="email", type="email"),
     *              @OA\Property(property="phone_number", type="string"),
     *              @OA\Property(property="contract_file", type="file"),
     *              @OA\Property(property="address", type="string"),
     *              @OA\Property(property="contract_effective_date", type="date"),
     *              @OA\Property(property="contract_expiry_date", type="date"),
     *          )
     *        )
     *     ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful",
     *
     *      @OA\JsonContent(
     *
     *          @OA\Property (property="status", type="string", description="Status", title="Status"),
     *          @OA\Property (property="message", type="string", description="Message", title="Message"),
     *          @OA\Property (property="data", type="object", ref="#/components/schemas/ReferrerResource")
     *      )
     *    ),
     *
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *      description="Unauthorized Error",
     *
     *      @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *    ),
     *
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_UNPROCESSABLE_ENTITY,
     *      description="Validation failed, unprocessable entity",
     *
     *      @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *    ),
     * )
     */
    public function store(ReferrerRequest $request): JsonResponse
    {
        $requestDto = (new ReferrerRequestDTO)->fromRequest($request);

        return $this->responseCreated(
            $this->requestService->create(
                $requestDto,
                $request->only('first_name', 'last_name', 'email', 'phone_number'),
                $request
            )
        );
    }

    /**
     * Update Referrer Api
     *
     * @OA\Put(
     *     path="/api/referrers/{id}",
     *     tags={"Referrer"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *           name="id",
     *           required=true,
     *           description="Enter referrer id Eg:1",
     *           in="path",
     *
     *           @OA\Schema(
     *               type="number",
     *           )
     *       ),
     *
     *     @OA\RequestBody(
     *
     *        @OA\MediaType(
     *          mediaType="multipart/form-data",
     *
     *          @OA\Schema(
     *              required={"first_name", "email", "email", "phone_number", "address", "contract_effective_date", "contract_expiry_date"},
     *
     *              @OA\Property(property="first_name", type="string"),
     *              @OA\Property(property="last_name", type="string"),
     *              @OA\Property(property="email", type="email"),
     *              @OA\Property(property="phone_number", type="string"),
     *              @OA\Property(property="contract_file", type="file"),
     *              @OA\Property(property="address", type="string"),
     *              @OA\Property(property="contract_effective_date", type="date"),
     *              @OA\Property(property="contract_expiry_date", type="date"),
     *          )
     *        )
     *     ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful",
     *
     *      @OA\JsonContent(
     *
     *           @OA\Property (property="status", type="string", description="Status", title="Status"),
     *           @OA\Property (property="message", type="string", description="Message", title="Message"),
     *           @OA\Property (property="data", type="object", ref="#/components/schemas/ReferrerResource")
     *       )
     *    ),
     *
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *      description="Unauthorized Error",
     *
     *      @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *    ),
     *
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_UNPROCESSABLE_ENTITY,
     *      description="Validation failed, unprocessable entity",
     *
     *      @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *    ),
     * )
     */
    public function update(ReferrerRequest $request, int $id): JsonResponse
    {
        $requestDto = (new ReferrerRequestDTO)->fromRequest($request);

        return $this->responseUpdated(
            $this->requestService->update(
                $requestDto,
                $request->only('first_name', 'last_name', 'email', 'phone_number'),
                $request,
                $id
            )
        );
    }

    /**
     * Show Referrer Detail
     *
     * @OA\Get (
     *     path="/api/referrers/{id}",
     *     tags={"Referrer"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="id",
     *        description="Get referrer by id",
     *        in="path",
     *        required=true,
     *
     *        @OA\Schema(
     *          type="number"
     *        ),
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull",
     *
     *      @OA\JsonContent(
     *
     *          @OA\Property (property="status", type="string", description="Status", title="Status"),
     *          @OA\Property (property="message", type="string", description="Message", title="Message"),
     *          @OA\Property (property="data", type="object", ref="#/components/schemas/ReferrerResource")
     *      )
     *    ),
     *
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *      description="Forbidden Error",
     *
     *      @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *    ),
     *
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *      description="Forbidden Error",
     *
     *      @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *    ),
     *
     * )
     */
    public function show(Request $request, $id): JsonResponse
    {
        return $this->responseOk($this->requestService->getDetail($id));
    }

    /**
     * Show Referrer Contract List
     *
     * @OA\Get (
     *     path="/api/referrers/{id}/contracts",
     *     tags={"Referrer"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="id",
     *        description="Get referrer by id",
     *        in="path",
     *        required=false,
     *
     *        @OA\Schema(
     *          type="number"
     *        ),
     *      ),
     *
     *      @OA\Parameter (
     *        name="contract_effective_date_from",
     *        description="contract effective date from",
     *        in="path",
     *        required=false,
     *
     *        @OA\Schema(
     *          type="date"
     *        ),
     *      ),
     **
     *      @OA\Parameter (
     *        name="contract_effective_date_to",
     *        description="Contract effective date to",
     *        in="path",
     *        required=false,
     *
     *        @OA\Schema(
     *          type="date"
     *        ),
     *      ),
     *
     *      @OA\Parameter (
     *        name="contract_expiry_date_from",
     *        description="Contract expiry date from",
     *        in="path",
     *        required=false,
     *
     *        @OA\Schema(
     *          type="date"
     *        ),
     *      ),
     *
     *      @OA\Parameter (
     *        name="contract_expiry_date_to",
     *        description="contract expiry date to",
     *        in="path",
     *        required=false,
     *
     *        @OA\Schema(
     *          type="date"
     *        ),
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull",
     *
     *      @OA\JsonContent(ref="#/components/schemas/ReferrerResource")
     *    ),
     *
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *      description="Forbidden Error",
     *
     *      @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *    ),
     *
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *      description="Forbidden Error",
     *
     *      @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *    ),
     *
     * )
     */
    public function contractList(ReferrerContractListRequest $request, $id): JsonResponse
    {
        $referrerContractListRequest = new ReferrerContractListRequestDTO(
            referrerId: $request->input('referrer_id'),
            effectiveDateFrom: $request->input('contract_effective_date_from'),
            effectiveDateTo: $request->input('contract_effective_date_to'),
            expiryDateFrom: $request->input('contract_expiry_date_from'),
            expiryDateTo: $request->input('contract_expiry_date_to'),
            pageSize: $request->input('page_size', Constants::DEFAULT_PAGE_SIZE)
        );

        return $this->responsePaginate(
            $this->requestService->getContractHistoryByReferrerId($referrerContractListRequest)
        );
    }

    /**
     * Show Referrer List
     *
     * @OA\Get (
     *     path="/api/kpi/referrers/{id}/customer-counts",
     *     tags={"KPI"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *        name="id",
     *        description="Referrer id",
     *        in="path",
     *
     *        @OA\Schema(
     *          type="int"
     *        ),
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull",
     *
     *      @OA\JsonContent(
     *
     *       @OA\Property(property="data", type="object",
     *          @OA\Property(property="active_customer", type="int", format="int64"),
     *          @OA\Property(property="inactive_customer", type="int", format="int64")
     *       )
     *      )
     *    ),
     *
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *      description="Forbidden Error",
     *
     *      @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *    ),
     *
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *      description="Forbidden Error",
     *
     *      @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *    ),
     *
     * )
     */
    public function customerCount(Request $request, int $id): JsonResponse
    {
        return $this->responseOk($this->requestService->getCustomerCount($id));
    }

    /**
     * Get Referrer Sale List
     *
     * @OA\GET (
     *     path="/api/referrers/{id}/sales",
     *     tags={"Referrer"},
     *     description="Get Referrer Sale List",
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="id",
     *     description="Referrer Id",
     *     in="path",
     *     required=true,
     *
     *     @OA\Schema(
     *     type="integer"
     *    ),
     *   ),
     *
     *     @OA\Parameter (
     *     name="page",
     *     description="Page Number",
     *     in="query",
     *
     *     @OA\Schema(
     *     type="integer",
     *     ),
     *     ),
     *
     *     @OA\Parameter (
     *     name="page_size",
     *     description="Page Size",
     *     in="query",
     *
     *     @OA\Schema(
     *     type="integer",
     *     ),
     *     ),
     *
     *     @OA\Response(
     *     response=\Illuminate\Http\Response::HTTP_OK,
     *     description="Successfull",
     *
     *     @OA\JsonContent(ref="#/components/schemas/SaleResource")
     *   ),
     *
     *     @OA\Response(
     *     response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *     description="Unauthorized Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *  ),
     *
     *     @OA\Response(
     *     response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *     description="Forbidden Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     *
     *     @OA\Response(
     *     response=\Illuminate\Http\Response::HTTP_NOT_FOUND,
     *     description="Not Found Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/NotFound")
     *     ),
     *
     * )
     */
    public function saleList(SaleListRequest $request, $id): JsonResponse
    {
        $requestDTO = (new SaleListRequestDTO(
            customerId: $request->input('customer_id'),
            referrerId: $request->input('referrer_id'),
            search: $request->input('search'),
            pageSize: $request->input('page_size', Constants::DEFAULT_PAGE_SIZE)
        ));

        return $this->responsePaginate($this->requestService->getSaleList($requestDTO, (int) $id));
    }

    /**
     * Get Referrer Customer List
     *
     * @OA\GET (
     *     path="/api/referrers/{id}/customers",
     *     tags={"Referrer"},
     *     description="Get Customer List",
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="id",
     *     description="Referrer Id",
     *     in="path",
     *     required=true,
     *
     *     @OA\Schema(
     *     type="integer"
     *    ),
     *   ),
     *
     *     @OA\Parameter (
     *     name="page",
     *     description="Page Number",
     *     in="query",
     *
     *     @OA\Schema(
     *     type="integer",
     *     ),
     *     ),
     *
     *     @OA\Parameter (
     *     name="page_size",
     *     description="Page Size",
     *     in="query",
     *
     *     @OA\Schema(
     *     type="integer",
     *     ),
     *     ),
     *
     *     @OA\Response(
     *     response=\Illuminate\Http\Response::HTTP_OK,
     *     description="Successfull",
     *
     *     @OA\JsonContent(ref="#/components/schemas/ReferrerResource")
     *   ),
     *
     *     @OA\Response(
     *     response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *     description="Unauthorized Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *  ),
     *
     *     @OA\Response(
     *     response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *     description="Forbidden Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     *
     *     @OA\Response(
     *     response=\Illuminate\Http\Response::HTTP_NOT_FOUND,
     *     description="Not Found Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/NotFound")
     *     ),
     *
     * )
     */
    public function customerList(Request $request, $id): JsonResponse
    {
        $requestDTO = (new CustomerListRequestDTO)->fromRequest($request);

        return $this->responsePaginate($this->requestService->getCustomerByReferrerId($requestDTO, (int) $id));
    }

    /**
     * Get Referrer Payment List
     *
     * @OA\GET (
     *     path="/api/referrers/{id}/payments",
     *     tags={"Referrer"},
     *     description="Get Payment List",
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="id",
     *     description="Referrer Id",
     *     in="path",
     *     required=true,
     *
     *     @OA\Schema(
     *     type="integer"
     *    ),
     *   ),
     *
     *     @OA\Parameter (
     *     name="page",
     *     description="Page Number",
     *     in="query",
     *
     *     @OA\Schema(
     *     type="integer",
     *     ),
     *     ),
     *
     *     @OA\Parameter (
     *     name="page_size",
     *     description="Page Size",
     *     in="query",
     *
     *     @OA\Schema(
     *     type="integer",
     *     ),
     *     ),
     *
     *     @OA\Response(
     *     response=\Illuminate\Http\Response::HTTP_OK,
     *     description="Successfull",
     *
     *     @OA\JsonContent(ref="#/components/schemas/PaymentListResource")
     *   ),
     *
     *     @OA\Response(
     *     response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *     description="Unauthorized Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *  ),
     *
     *     @OA\Response(
     *     response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *     description="Forbidden Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     *
     *     @OA\Response(
     *     response=\Illuminate\Http\Response::HTTP_NOT_FOUND,
     *     description="Not Found Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/NotFound")
     *     ),
     *
     * )
     */
    public function paymentList(Request $request, $id): JsonResponse
    {
        return $this->responsePaginate($this->requestService->getPaymentList($request, (int) $id));
    }
}
