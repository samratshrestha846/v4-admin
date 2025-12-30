<?php

namespace App\Http\Controllers\SiteFollowUp;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\SiteFollowUp\SiteFollowUpRequest;
use App\Http\Requests\SiteFollowUp\SiteFollowUpRequestDTO;
use App\Services\RequestServices\SiteFollowUpRequestService;

class SiteFollowUpController extends Controller
{
    use ResponseHelper;

    public function __construct(protected SiteFollowUpRequestService $siteFollowUpRequestService) {}

    /**
     * Create Site Follow Up Record
     *
     * @OA\POST (
     *     path="/api/site-follow-ups",
     *     tags={"Site Follow Up"},
     *     security={{"bearer":{}}},
     *
     *          @OA\RequestBody(
     *          required=true,
     *
     *          @OA\JsonContent(ref="#/components/schemas/SiteFollowUpRequest")
     *      ),
     *
     *     @OA\Response(
     *          response=\Illuminate\Http\Response::HTTP_CREATED,
     *          description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/SiteFollowUpResources")
     *      ),
     *
     *      @OA\Response(
     *          response=\Illuminate\Http\Response::HTTP_EXPECTATION_FAILED,
     *          description="Validation Error",
     *
     *          @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *      ),
     *
     *      @OA\Response(
     *          response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *          description="Forbidden Error",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *      ),
     *
     *      @OA\Response(
     *          response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *          description="Unauthorized",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *      ),
     *
     *      @OA\Response(
     *          response=\Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR,
     *          description="Internal Server Error"
     *      )
     * )
     */
    public function store(SiteFollowUpRequest $request)
    {
        $requestDTO = (new SiteFollowUpRequestDTO)->fromRequest($request);

        return $this->responseCreated($this->siteFollowUpRequestService->create($requestDTO));
    }

    /**
     * Update Site Follow Up Record
     *
     * @OA\PUT(
     *     path="/api/site-follow-ups/{id}",
     *     tags={"Site Follow Up"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *            name="id",
     *            required=true,
     *            in="path",
     *
     *            @OA\Schema(
     *                type="number",
     *            )
     *        ),
     *
     *     @OA\RequestBody(
     *          request="SiteFollowUp",
     *          description="Site Follow Up object to be updated",
     *
     *         @OA\JsonContent(ref="#/components/schemas/SiteFollowUpRequest")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful",
     *
     *         @OA\JsonContent(ref="#/components/schemas/SiteFollowUpResources")
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Validation Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *     ),
     *
     *     @OA\Response(
     *         response=403,
     *         description="Forbidden Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     *
     *     @OA\Response(
     *         response=401,
     *         description="Unauthorized",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     *
     *     @OA\Response(
     *         response=500,
     *         description="Internal Server Error"
     *     )
     * )
     */
    public function update(SiteFollowUpRequest $request, $id)
    {
        $requestDTO = (new SiteFollowUpRequestDTO)->fromRequest($request);

        return $this->responseCreated($this->siteFollowUpRequestService->update($requestDTO, (int) $id));
    }
}
