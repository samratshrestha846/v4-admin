<?php

namespace App\Http\Controllers\EmailLog;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Services\RequestServices\EmailLogRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EmailLogController extends Controller
{
    use ResponseHelper;

    public function __construct(
        protected EmailLogRequestService $requestService,
    ) {}

    /**
     * Display a listing of the resource.
     *
     * @OA\GET (
     *      path="/api/email-logs",
     *      tags={"Email Log"},
     *      description="Display a listing of the Email Log resource.",
     *      security={{"bearer":{}}},
     *
     *      @OA\Response(
     *       response=\Illuminate\Http\Response::HTTP_OK,
     *       description="Successfull",
     *
     *       @OA\JsonContent(ref="#/components/schemas/EmailLogListResource")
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
     *  )
     */
    public function index(Request $request): JsonResponse
    {
        return $this->responsePaginate($this->requestService->getPaginatedList($request));
    }

    /**
     * Display the specified resource.
     *
     * @OA\Get(
     *      path="/api/email-logs/{id}",
     *      tags={"Email Log"},
     *      security={{"bearer":{}}},
     *
     *       @OA\Parameter (
     *         name="id",
     *         description="Email Log Id",
     *         in="path",
     *         required = true,
     *
     *         @OA\Schema(
     *           type="integer"
     *         ),
     *       ),
     *
     *      @OA\Response(
     *       response=200,
     *       description="Successfull",
     *
     *       @OA\JsonContent(
     *
     *           @OA\Property (property="status", type="string", description="Status",example="ok",),
     *           @OA\Property (property="message", type="string", description="Message",example="Operation Successful"),
     *           @OA\Property (property="body", type="body",ref="#/components/schemas/EmailLogResource"),
     *       )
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
     *  )
     * /
     */
    public function show(Request $request, int $id): JsonResponse
    {
        return $this->responseOk($this->requestService->getDetail($id));
    }

    /**
     * Display a listing of the email logs for onboarding type by customer id.
     *
     * @OA\GET (
     *      path="/api/email-logs/onboarding/{customerId}",
     *      tags={"Email Log"},
     *      description="Display a listing of the email logs for onboarding type by customer id.",
     *      security={{"bearer":{}}},
     *
     *       @OA\Parameter (
     *          name="customerId",
     *          description="Customer Id",
     *          in="path",
     *          required = true,
     *
     *          @OA\Schema(
     *            type="integer"
     *          ),
     *        ),
     *
     *      @OA\Response(
     *       response=\Illuminate\Http\Response::HTTP_OK,
     *       description="Successfull",
     *
     *       @OA\JsonContent(ref="#/components/schemas/EmailLogListResource")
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
     *  )
     */
    public function listByCustomerId(int $customerId): JsonResponse
    {
        return $this->responseOk($this->requestService->getListByCustomerId($customerId));
    }
}
