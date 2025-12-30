<?php

namespace App\Http\Controllers\Sale;

use App\Concerns\Response\ResponseHelper;
use App\Constants\Constants;
use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Sale\SaleListRequest;
use App\Http\Requests\Sale\SaleListRequestDTO;
use App\Http\Requests\Sale\SaleRequest;
use App\Http\Requests\Sale\SaleRequestDTO;
use App\Services\RequestServices\SaleRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Annotations as OA;

class SaleController extends Controller
{
    use ResponseHelper;

    public function __construct(protected SaleRequestService $saleRequestService) {}

    /**
     * @OA\POST (
     *     path="/api/sales",
     *     tags={"Sales"},
     *     summary="Create a sale",
     *     security={{"bearer":{}}},
     *
     *     @OA\RequestBody (
     *     required=true,
     *     description="Sale Create Request",
     *
     *     @OA\JsonContent(ref="#/components/schemas/SaleRequest")
     *    ),
     *
     *     @OA\Response (
     *     response=\Illuminate\Http\Response::HTTP_CREATED,
     *     description="Sale created successfully",
     *
     *     @OA\JsonContent(ref="#/components/schemas/SaleResource")
     *    ),
     *
     *     @OA\Response (
     *     response=\Illuminate\Http\Response::HTTP_EXPECTATION_FAILED,
     *     description="Validation Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *     ),
     *
     *     @OA\Response(
     *     response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *     description="Forbidden Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     *
     *     @OA\Response (
     *     response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *     description="Unauthorized",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Unauthenticated"),
     *     ),
     *
     *     @OA\Response (
     *     response=\Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR,
     *     description="Internal Server Error",
     *     ),
     *
     * )
     *
     * @throws CustomException
     */
    public function store(SaleRequest $request): JsonResponse
    {
        $requestDTO = (new SaleRequestDTO)->fromRequest($request);

        return $this->responseCreated($this->saleRequestService->create($requestDTO));
    }

    /**
     * @OA\Get (
     *     path="/api/sales/{id}",
     *     tags={"Sales"},
     *     summary="Show a sale detail",
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="id",
     *     in="path",
     *     description="Sale ID",
     *     required=true,
     *     ),
     *
     *     @OA\Response (
     *     response=\Illuminate\Http\Response::HTTP_OK,
     *     description="Sale updated successfully",
     *
     *     @OA\JsonContent(ref="#/components/schemas/SaleResource")
     *     ),
     *
     *     @OA\Response (
     *     response=\Illuminate\Http\Response::HTTP_EXPECTATION_FAILED,
     *     description="Validation Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *    ),
     *
     *     @OA\Response(
     *     response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *     description="Forbidden Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     *
     *     @OA\Response (
     *     response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *     description="Unauthorized",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Unauthenticated"),
     *     ),
     *
     *     @OA\Response (
     *     response=\Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR,
     *     description="Internal Server Error",
     *     ),
     * )
     *
     * @throws CustomException
     */
    public function show(Request $request, $id): JsonResponse
    {
        return $this->responseOk($this->saleRequestService->getByID((int) $id));
    }

    /**
     * @OA\PUT (
     *     path="/api/sales/{id}",
     *     tags={"Sales"},
     *     summary="Update a sale",
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="id",
     *     in="path",
     *     description="Sale ID",
     *     required=true,
     *     ),
     *
     *     @OA\RequestBody (
     *     required=true,
     *     description="Sale Update Request",
     *
     *     @OA\JsonContent(ref="#/components/schemas/SaleRequest")
     *     ),
     *
     *     @OA\Response (
     *     response=\Illuminate\Http\Response::HTTP_OK,
     *     description="Sale updated successfully",
     *
     *     @OA\JsonContent(ref="#/components/schemas/SaleResource")
     *     ),
     *
     *     @OA\Response (
     *     response=\Illuminate\Http\Response::HTTP_EXPECTATION_FAILED,
     *     description="Validation Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *    ),
     *
     *     @OA\Response(
     *     response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *     description="Forbidden Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     *
     *     @OA\Response (
     *     response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *     description="Unauthorized",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Unauthenticated"),
     *     ),
     *
     *     @OA\Response (
     *     response=\Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR,
     *     description="Internal Server Error",
     *     ),
     * )
     *
     * @throws CustomException
     */
    public function update(SaleRequest $request, $id): JsonResponse
    {
        $requestDTO = (new SaleRequestDTO)->fromRequest($request);

        return $this->responseUpdated($this->saleRequestService->update($requestDTO, (int) $id));
    }

    /**
     * @OA\GET (
     *     path="/api/sales",
     *     tags={"Sales"},
     *     summary="Get all sales",
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="customer_id",
     *     in="query",
     *     description="Filter by customer id",
     *     required=false,
     *     ),
     *     @OA\Parameter (
     *     name="referrer_id",
     *     in="query",
     *     description="Filter by referrer id",
     *     required=false,
     *     ),
     *      @OA\Parameter (
     *      name="search",
     *      in="query",
     *      description="Filter by product detail",
     *      required=false,
     *      ),
     *
     *     @OA\Response (
     *     response=\Illuminate\Http\Response::HTTP_OK,
     *     description="Sales retrieved successfully",
     *
     *     @OA\JsonContent(ref="#/components/schemas/SaleResource")
     *    ),
     *
     *     @OA\Response (
     *     response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *     description="Unauthorized",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Unauthenticated"),
     *     ),
     *
     *     @OA\Response (
     *     response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *     description="Forbidden Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     *
     *     @OA\Response (
     *     response=\Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR,
     *     description="Internal Server Error",
     *     ),
     *     ),
     * )
     */
    public function index(SaleListRequest $request): JsonResponse
    {
        $requestDTO = (new SaleListRequestDTO(
            customerId: $request->input('customer_id'),
            referrerId: $request->input('referrer_id'),
            search: $request->input('search'),
            pageSize: $request->input('page_size', Constants::DEFAULT_PAGE_SIZE)
        ));

        return $this->responsePaginate($this->saleRequestService->getList($requestDTO));
    }
}
