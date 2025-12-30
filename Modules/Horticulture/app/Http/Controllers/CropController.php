<?php

namespace Modules\Horticulture\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Services\RequestServices\Horticulture\CropRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Horticulture\Http\Requests\Crop\CropRequest;
use Modules\Horticulture\Http\Requests\Crop\CropRequestDTO;
use OpenApi\Annotations as OA;

class CropController extends Controller
{
    use ResponseHelper;

    public function __construct(protected CropRequestService $cropRequestService) {}

    /**
     * Display a listing of the resource.
     *
     * @OA\Get (
     *      path="/api/crops",
     *      tags={"Crop"},
     *      description="Display a listing of the Crop resource.",
     *      security={{"bearer":{}}},
     *
     *      @OA\Response(
     *       response=\Illuminate\Http\Response::HTTP_OK,
     *       description="Successfull",
     *
     *       @OA\JsonContent(ref="#/components/schemas/CropListResource")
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
        return $this->responsePaginate($this->cropRequestService->getList($request));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @OA\POST (
     *      path="/api/crops",
     *      tags={"Crop"},
     *      description="Create crop",
     *      security={{"bearer":{}}},
     *
     *      @OA\RequestBody (
     *          required=true,
     *
     *          @OA\JsonContent(ref="#/components/schemas/CropRequest")
     *      ),
     *
     *      @OA\Response (
     *          response=\Illuminate\Http\Response::HTTP_CREATED,
     *          description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/CropResource")
     *      ),
     *
     *      @OA\Response (
     *          response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *          description="Forbidden Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *      ),
     *
     *      @OA\Response (
     *          response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *          description="Unauthorized Error",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *      ),
     *  )
     */
    public function store(CropRequest $request): JsonResponse
    {
        $cropRequestDTO = (new CropRequestDTO)->fromRequest($request);

        return $this->responseCreated($this->cropRequestService->store($cropRequestDTO));
    }

    /**
     * Display the specified resource.
     *
     * @OA\Get(
     *      path="/api/crops/{id}",
     *      tags={"Crop"},
     *      security={{"bearer":{}}},
     *
     *       @OA\Parameter (
     *         name="id",
     *         description="Crop Id",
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
     *           @OA\Property (property="message", type="string", description="Message",example="Operation Successful",),
     *           @OA\Property (property="body", type="body",ref="#/components/schemas/CropResource"),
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
    public function show(Request $request, $id): JsonResponse
    {
        return $this->responseOk($this->cropRequestService->getDetail($request, (int) $id));
    }

    /**
     * Update the specified resource in storage.
     *
     * @OA\Put(
     *      path="/api/crops/{id}",
     *      tags={"Crop"},
     *      security={{"bearer":{}}},
     *
     *       @OA\Parameter (
     *         name="id",
     *         description="Crop Id",
     *         in="path",
     *         required = true,
     *
     *         @OA\Schema(
     *           type="integer"
     *         ),
     *       ),
     *
     *       @OA\RequestBody(
     *            required=true,
     *
     *           @OA\JsonContent(ref="#/components/schemas/CropRequest")
     *       ),
     *
     *      @OA\Response(
     *       response=200,
     *       description="Successfull",
     *
     *       @OA\JsonContent(
     *
     *           @OA\Property (property="status", type="string", description="Status",example="ok",),
     *           @OA\Property (property="message", type="string", description="Message",example="Operation Successful",),
     *           @OA\Property (property="body", type="body",ref="#/components/schemas/CropResource"),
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
     */
    public function update(CropRequest $request, $id): JsonResponse
    {
        $cropRequestDTO = (new CropRequestDTO)->fromRequest($request);

        return $this->responseUpdated($this->cropRequestService->update($cropRequestDTO, (int) $id));
    }
}
