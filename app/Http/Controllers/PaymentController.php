<?php

namespace App\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Exceptions\CustomException;
use App\Http\Requests\Payment\PaymentRequest;
use App\Http\Requests\Payment\PaymentRequestDTO;
use App\Services\RequestServices\PaymentRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Annotations as OA;

class PaymentController extends Controller
{
    use ResponseHelper;

    public function __construct(private PaymentRequestService $paymentRequestService) {}

    /**
     * @OA\Post (
     *     path="/api/payments",
     *     tags={"Payment"},
     *     summary="Create a payment",
     *     security={{"bearer":{}}},
     *
     *     @OA\RequestBody (
     *     required=true,
     *     description="PaymentRequest",
     *
     *     @OA\JsonContent (ref="#/components/schemas/PaymentRequest"),
     *     ),
     *
     *     @OA\Response (
     *     response=Illuminate\Http\Response::HTTP_CREATED,
     *     description="Created",
     *
     *     @OA\JsonContent (ref="#/components/schemas/PaymentResource")
     *     ),
     *
     *     @OA\Response (
     *     response=Illuminate\Http\Response::HTTP_UNPROCESSABLE_ENTITY,
     *     description="Unprocessable Entity",
     *
     *     @OA\JsonContent (ref="#/components/schemas/UnprocessableEntity")
     *    ),
     *
     *     @OA\Response (
     *     response=Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR,
     *     description="Internal Server Error",
     *     ),
     *     @OA\Response (
     *     response=Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *     description="Unauthorized",
     *
     *     @OA\JsonContent (ref="#/components/schemas/Forbidden")
     *  ),
     * )
     *
     * @throws CustomException
     */
    public function store(PaymentRequest $request): JsonResponse
    {
        $requestDTO = (new PaymentRequestDTO)->fromRequest($request);

        return $this->responseCreated($this->paymentRequestService->create($requestDTO));
    }

    /**
     * @OA\Put (
     *    path="/api/payments/{id}",
     *    tags={"Payment"},
     *    summary="Update a payment",
     *    security={{"bearer":{}}},
     *
     *    @OA\Parameter (
     *    name="id",
     *    in="path",
     *    description="Payment id",
     *    required=true,
     *
     *    @OA\Schema (type="integer")
     *    ),
     *
     *    @OA\RequestBody (
     *    required=true,
     *    description="PaymentRequest",
     *
     *    @OA\JsonContent (ref="#/components/schemas/PaymentRequest"),
     *    ),
     *
     *    @OA\Response (
     *    response=Illuminate\Http\Response::HTTP_OK,
     *    description="Updated",
     *
     *    @OA\JsonContent (ref="#/components/schemas/PaymentResource")
     *    ),
     *
     *    @OA\Response (
     *    response=Illuminate\Http\Response::HTTP_UNPROCESSABLE_ENTITY,
     *    description="Unprocessable Entity",
     *
     *    @OA\JsonContent (ref="#/components/schemas/UnprocessableEntity")
     *    ),
     *
     *    @OA\Response (
     *    response=Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *    description="Unauthorized",
     *
     *    @OA\JsonContent (ref="#/components/schemas/Forbidden")
     *    ),
     *
     *    @OA\Response (
     *    response=Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR,
     *    description="Internal Server Error",
     *    ),
     *  )
     *
     * @throws CustomException
     */
    public function update(PaymentRequest $request, $id): JsonResponse
    {
        $requestDTO = (new PaymentRequestDTO)->fromRequest($request);

        return $this->responseUpdated($this->paymentRequestService->update($requestDTO, (int) $id));
    }

    /**
     * @OA\Get(
     *    path="/api/payments/{id}",
     *    tags={"Payment"},
     *    summary="Get Payment Detail",
     *    security={{"bearer":{}}},
     *
     *    @OA\Parameter (
     *    name="id",
     *    in="path",
     *    description="Payment id",
     *    required=true,
     *
     *    @OA\Schema (type="integer")
     *    ),
     *
     *    @OA\Response (
     *    response=Illuminate\Http\Response::HTTP_OK,
     *    description="Updated",
     *
     *    @OA\JsonContent (ref="#/components/schemas/PaymentResource")
     *    ),
     *
     *    @OA\Response (
     *    response=Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *    description="Unauthorized",
     *
     *    @OA\JsonContent (ref="#/components/schemas/Forbidden")
     *    ),
     *
     *    @OA\Response (
     *    response=Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR,
     *    description="Internal Server Error",
     *    ),
     *  )
     *
     * @throws CustomException
     */
    public function show(Request $request, $id): JsonResponse
    {
        return $this->responseOk($this->paymentRequestService->getById((int) $id));
    }

    /**
     * @OA\Delete (
     *     path="/api/payments/{id}",
     *     tags={"Payment"},
     *     summary="Delete a payment",
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="id",
     *     in="path",
     *     description="Payment id",
     *     required=true,
     *
     *     @OA\Schema (type="integer")
     *   ),
     *
     *     @OA\Response (
     *     response=Illuminate\Http\Response::HTTP_NO_CONTENT,
     *     description="No Content"
     *     ),
     *     @OA\Response (
     *     response=Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *     description="Unauthorized",
     *
     *     @OA\JsonContent (ref="#/components/schemas/Forbidden")
     *     ),
     *
     *     @OA\Response (
     *     response=Illuminate\Http\Response::HTTP_NOT_FOUND,
     *     description="Not Found",
     *
     *     @OA\JsonContent (ref="#/components/schemas/NotFound")
     *     ),
     *
     *     @OA\Response (
     *      response=Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR,
     *      description="Internal Server Error"
     *      ),
     * )
     */
    public function destroy(Request $request, $id): JsonResponse
    {
        $this->paymentRequestService->delete($request, $id);

        return $this->responseDeleted();
    }

    /**
     * @OA\Get (
     *     path="/api/payments",
     *     tags={"Payment"},
     *     summary="Get all payments",
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="page",
     *     in="query",
     *     description="Page number",
     *     required=false,
     *     ),
     *     @OA\Parameter (
     *     name="per_page",
     *     in="query",
     *     description="Number of items per page",
     *     required=false,
     *     ),
     *
     *     @OA\Response (
     *     response=Illuminate\Http\Response::HTTP_OK,
     *     description="Successfull",
     *
     *     @OA\JsonContent (ref="#/components/schemas/PaymentListResource")
     *     ),
     *
     *     @OA\Response(
     *       response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *       description="Forbidden Error",
     *
     *       @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     *
     *     @OA\Response(
     *       response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *       description="Forbidden Error",
     *
     *       @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     *
     * )
     */
    public function index(Request $request): JsonResponse
    {
        return $this->responsePaginate($this->paymentRequestService->getPaymentList($request));
    }
}
