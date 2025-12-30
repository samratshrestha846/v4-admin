<?php

namespace App\Http\Controllers\Supplement;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Supplement\SupplementNutrientRequest;
use App\Http\Requests\Supplement\SupplementNutrientRequestDTO;
use App\Models\Supplement;
use App\Services\RequestServices\Supplement\SupplementNutrientRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Annotations as OA;

/**
 * @SupplementController
 */
class SupplementNutrientController extends Controller
{
    use ResponseHelper;

    public function __construct(private SupplementNutrientRequestService $requestService) {}

    /**
     * Get Supplement Nutrients Api
     *
     * @OA\Get (
     *     path="/api/supplement-nutrients",
     *     tags={"Supplement Nutrients"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful",
     *
     *      @OA\JsonContent(
     *
     *            @OA\Property (property="status", type="string", description="Status", title="Status"),
     *            @OA\Property (property="message", type="string", description="Message", title="Message"),
     *            @OA\Property (property="body", type="array", @OA\Items(ref="#/components/schemas/SupplementNutrientResource"))
     *        )
     *
     *    ),
     *
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function index(Request $request): JsonResponse
    {
        return $this->responseOk($this->requestService->list());
    }

    /**
     * Get Supplement Nutrients - Non Methane Reducers Api
     *
     * @OA\Get (
     *     path="/api/supplement-nutrients/non-methane-reducers",
     *     tags={"Supplement Nutrients"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful",
     *
     *      @OA\JsonContent(
     *
     *            @OA\Property (property="status", type="string", description="Status", title="Status"),
     *            @OA\Property (property="message", type="string", description="Message", title="Message"),
     *            @OA\Property (property="body", type="array", @OA\Items(ref="#/components/schemas/SupplementNutrientResource"))
     *        )
     *
     *    ),
     *
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function nonMethaneReducer(Request $request): JsonResponse
    {
        return $this->responseOk($this->requestService->nonMethaneReducerList());
    }

    /**
     * Get Supplement Nutrients - Methane Reducers Api
     *
     * @OA\Get (
     *     path="/api/supplement-nutrients/methane-reducers",
     *     tags={"Supplement Nutrients"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful",
     *
     *      @OA\JsonContent(
     *
     *            @OA\Property (property="status", type="string", description="Status", title="Status"),
     *            @OA\Property (property="message", type="string", description="Message", title="Message"),
     *            @OA\Property (property="body", type="array", @OA\Items(ref="#/components/schemas/SupplementNutrientResource"))
     *        )
     *
     *    ),
     *
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function methaneReducer(Request $request): JsonResponse
    {
        return $this->responseOk($this->requestService->methaneReducerList());
    }

    /**
     * Create Supplements Nutrient Api
     *
     * @OA\Post (
     *     path="/api/supplement-nutrients",
     *     tags={"Supplement Nutrients"},
     *     security={{"bearer":{}}},
     *
     *     @OA\RequestBody(
     *         request="AddSupplementNutrient",
     *         description="Supplement Nutrient object to be stored",
     *
     *         @OA\JsonContent(ref="#/components/schemas/SupplementNutrientRequest")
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
     *          @OA\Property (property="body", type="object", ref="#/components/schemas/SupplementNutrientResource")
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
    public function store(SupplementNutrientRequest $request): JsonResponse
    {
        $requestDTO = (new SupplementNutrientRequestDTO)->fromRequest($request);

        return $this->responseCreated(
            $this->requestService->create($requestDTO),
            'Supplement nutrient created successfully'
        );
    }

    /**
     * Show Supplement Nutrient Detail Api
     *
     * @OA\Get (
     *     path="/api/supplement-nutrients/{id}",
     *     tags={"Supplement Nutrients"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *        name="id",
     *        in="path",
     *        description="ID of a Supplement Nutrient",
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
     *          @OA\Property (property="body", type="object", ref="#/components/schemas/SupplementNutrientResource")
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
     * Show Supplement Nutrient Detail Api
     *
     * @OA\Put (
     *     path="/api/supplement-nutrients/{id}",
     *     tags={"Supplement Nutrients"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *        name="id",
     *        in="path",
     *        description="ID of a Supplement Nutrient",
     *        required=true,
     *
     *        @OA\Schema(
     *           type="integer"
     *        ),
     *     ),
     *
     *     @OA\RequestBody(
     *         request="UpdateSupplementNutrientRequest",
     *         description="Supplement Nutrient object to be updated",
     *
     *         @OA\JsonContent(ref="#/components/schemas/SupplementNutrientRequest")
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
     *          @OA\Property (property="body", type="object", ref="#/components/schemas/SupplementNutrientResource")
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
    public function update(SupplementNutrientRequest $request, int $id): JsonResponse
    {
        $requestDTO = (new SupplementNutrientRequestDTO)->fromRequest($request);

        return $this->responseOk(
            $this->requestService->update($requestDTO, $id),
            'Supplement nutrient has been updated successfully'
        );
    }

    /**
     * Delete Supplement Nutrient
     *
     * @OA\Delete(
     *     path="/api/supplement-nutrients/{id}",
     *     tags={"Supplement Nutrients"},
     *     security={{ "bearerAuth": {} }},
     *
     *     @OA\Parameter (
     *     name="id",
     *     in="path",
     *     description="ID of a Supplement Nutrient",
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
     *     ),
     *      @OA\Response(
     *         response=401,
     *         description="Unauthorized"
     *     ),
     * )
     */
    public function delete(Request $request, int $id): JsonResponse
    {
        $this->requestService->delete($id);

        return $this->responseOk([], 'Supplement Nutrient has been deleted successfully');
    }
}
