<?php

namespace Modules\Customer\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\Customer\Http\Requests\CreditAccount\CreditAccountResendLinkRequest;
use Modules\Customer\Http\Requests\CreditAccount\CreditAccountSendLinkRequest;
use Modules\Customer\Http\Requests\CreditAccount\CreditAccountUpdateRequest;
use Modules\Customer\Http\Responses\CreditAccount\CreditAccountResource;
use Modules\Customer\Services\RequestServices\CreditAccountRequestService;

class CreditAccountController extends Controller
{
    use ResponseHelper;

    public function __construct(
        protected CreditAccountRequestService $service
    ) {}

    /**
     * @return CreditAccountResource
     */
    /**
     * Show Credit Account detail
     *
     * @OA\Get(
     *     path="/api/customers//{id}/credit-accounts",
     *     tags={"Credit Account"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID of a Customer",
     *         required=true,
     *
     *         @OA\Schema(
     *             type="integer",
     *             example=1
     *         ),
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_OK,
     *         description="Successful",
     *
     *         @OA\JsonContent(ref="#/components/schemas/CreditAccountResource")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *         description="Forbidden Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *         description="Unauthorized Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNPROCESSABLE_ENTITY,
     *         description="Validation failed, unprocessable entity",
     *
     *         @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *     ),
     * )
     */
    public function show(int $id): JsonResponse
    {
        return $this->responseOk($this->service->getDetails($id));
    }

    /**
     * Send Credit Account Link
     *
     * @OA\Get (
     *     path="/api/customers/{id}/credit-accounts/send-link",
     *     tags={"Credit Account"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *          name="id",
     *          in="path",
     *          description="ID of a Customer",
     *          required=true,
     *
     *          @OA\Schema(
     *              type="integer",
     *              example=1
     *          ),
     *      ),
     *
     *     @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_OK,
     *      description="Successfull",
     *    ),
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *      description="Forbidden Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *    ),
     *
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *      description="Forbidden Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *    ),
     * )
     */
    /**
     * @throws CustomException
     */
    public function sendLink(CreditAccountSendLinkRequest $request, int $id): JsonResponse
    {
        return $this->responseOk($this->service->sendCreditAccountLink($id));
    }

    /**
     * Resend Credit Account Link
     *
     * @OA\Get (
     *     path="/api/credit-accounts/{id}/resend-link",
     *     tags={"Credit Account"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *          name="id",
     *          in="path",
     *          description="ID of a Credit Account",
     *          required=true,
     *
     *          @OA\Schema(
     *              type="integer",
     *              example=1
     *          ),
     *      ),
     *
     *     @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_OK,
     *      description="Successfull",
     *    ),
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *      description="Forbidden Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *    ),
     *
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *      description="Forbidden Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *    ),
     * )
     */
    /**
     * /**
     * @throws CustomException
     */
    public function resendLink(CreditAccountResendLinkRequest $request, int $id): JsonResponse
    {
        return $this->responseOk($this->service->resendCreditAccountLink($id));
    }

    /**
     * @throws CustomException
     */
    public function update(CreditAccountUpdateRequest $request, int $id): JsonResponse
    {
        return $this->responseUpdated($this->service->update($request, $id));
    }
}
