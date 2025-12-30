<?php

namespace App\Http\Controllers\Supplement;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Supplement\SupplementRequest;
use App\Http\Requests\Supplement\SupplementRequestDTO;
use App\Services\RequestServices\Supplement\SupplementRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Annotations as OA;
use OpenApi\Attributes as OAA;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

/**
 * @SupplementController
 */
class SupplementController extends Controller
{
    use ResponseHelper;

    public function __construct(private readonly SupplementRequestService $requestService) {}

    #[
        OAA\Get(
            path: '/api/supplements',
            summary: 'Get list of Supplements',
            security: [['bearer' => []]],
            tags: ['Supplements'],
        ),
        OAA\Parameter(
            name: 'per_page',
            description: 'Page Size',
            in: 'query',
            schema: new OAA\Schema(type: 'int', format: 'int64'),
        ),
        OAA\Response(
            response: ResponseAlias::HTTP_OK,
            description: 'Successful operation',
            content: new OAA\JsonContent(
                properties: [
                    new OAA\Property(property: 'status', type: 'string', example: 'Ok'),
                    new OAA\Property(property: 'message', type: 'string', example: 'Operation completed successfully.'),
                    new OAA\Property(property: 'data', type: 'array', items: new OAA\Items(ref: '#/components/schemas/SupplementResource')),
                    new OAA\Property(property: 'meta_data', type: 'array', items: new OAA\Items(ref: '#/components/schemas/Pagination')),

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
    public function index(Request $request): JsonResponse
    {
        return $this->responsePaginate($this->requestService->getList($request));
    }

    /**
     * Get Supplements for Screen App
     *
     * @OA\Get (
     *     path="/api/supplements/all/YECQRGGrYw7pkHn6",
     *     tags={"Supplements"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful"
     *    ),
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function getSupplementsForScreenApp(Request $request): JsonResponse
    {
        return $this->responseOk($this->requestService->getSupplementsForScreenApp($request));
    }

    /**
     * Create Supplements Api
     *
     * @OA\Post (
     *     path="/api/supplements",
     *     tags={"Supplements"},
     *     security={{"bearer":{}}},
     *
     *     @OA\RequestBody(
     *         request="AddSupplement",
     *         description="Supplement object to be stored",
     *
     *         @OA\JsonContent(ref="#/components/schemas/SupplementRequest")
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
     *          @OA\Property (property="body", type="object", ref="#/components/schemas/SupplementResource")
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
    public function store(SupplementRequest $request): JsonResponse
    {
        $requestDTO = (new SupplementRequestDTO)->fromRequest($request);

        return $this->responseCreated($this->requestService->create($requestDTO), 'Supplement created successfully');
    }

    /**
     * Show Supplements Detail Api
     *
     * @OA\Get (
     *     path="/api/supplements/{id}",
     *     tags={"Supplements"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *        name="id",
     *        in="path",
     *        description="ID of a Supplement",
     *        required=true,
     *
     *        @OA\Schema(
     *           type="integer"
     *        ),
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
     *          @OA\Property (property="body", type="object", ref="#/components/schemas/SupplementResource")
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
     *
     * )
     */
    public function show(Request $request, int $id): JsonResponse
    {
        return $this->responseOk($this->requestService->getById($id), 'Supplement fetched successfully');
    }

    /**
     * Update Supplements Api
     *
     * @OA\Put (
     *     path="/api/supplements/{id}",
     *     tags={"Supplements"},
     *     security={{"bearer":{}}},
     *
     *     @OA\RequestBody(
     *         request="UpdateSupplement",
     *         description="Supplement object to be updated",
     *
     *         @OA\JsonContent(ref="#/components/schemas/SupplementRequest")
     *     ),
     *
     *     @OA\Parameter (
     *         name="id",
     *         in="path",
     *         description="ID of a Supplement",
     *         required=true,
     *
     *         @OA\Schema(
     *            type="integer"
     *         ),
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful",
     *
     *      @OA\JsonContent(
     *
     *          @OA\Property (property="status", type="string", description="Status", title="Status"),
     *          @OA\Property (property="message", type="string", description="Message", title="Message"),
     *          @OA\Property (property="body", type="object", ref="#/components/schemas/SupplementResource")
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
    public function update(SupplementRequest $request, $id): JsonResponse
    {
        $requestDTO = (new SupplementRequestDTO)->fromRequest($request);

        return $this->responseOk($this->requestService->update($requestDTO, $id), 'Supplement updated successfully');
    }

    #[OAA\Get(
        path: '/api/dropdown/supplements',
        summary: 'Get dropdown list of Supplements',
        security: [['bearer' => []]],
        tags: ['Dropdown'],
    ),
        OAA\Response(
            response: ResponseAlias::HTTP_OK,
            description: 'Successful operation',
            content: new OAA\JsonContent(
                properties: [
                    new OAA\Property(property: 'status', type: 'string', example: 'Ok'),
                    new OAA\Property(property: 'message', type: 'string', example: 'Operation completed successfully.'),
                    new OAA\Property(property: 'data', type: 'array', items: new OAA\Items(
                        properties: [
                            new OAA\Property(property: 'id', type: 'int', format: 'int64', example: 1),
                            new OAA\Property(property: 'external_device_id', type: 'int', format: 'int64', example: 1),
                            new OAA\Property(property: 'name', type: 'string', example: 'uPro Orange'),
                        ]
                    )),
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
    public function dropdown(Request $request): JsonResponse
    {
        return $this->responseOk($this->requestService->getDropdown($request));
    }
}
