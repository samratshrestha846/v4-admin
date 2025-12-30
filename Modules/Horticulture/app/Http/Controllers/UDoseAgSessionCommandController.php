<?php

namespace Modules\Horticulture\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Constants\Constants;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Horticulture\Http\Requests\UDoseAgSessionCommand\UDoseAgSessionCommandRequest;
use Modules\Horticulture\Http\Requests\UDoseAgSessionCommand\UDoseAgSessionCommandRequestDTO;
use Modules\Horticulture\Services\UDoseAgSessionCommandRequestService;
use OpenApi\Annotations as OA;

/**
 * @UDoseAgSessionCommandController
 */
class UDoseAgSessionCommandController extends Controller
{
    use ResponseHelper;

    public function __construct(private UDoseAgSessionCommandRequestService $requestService) {}

    /**
     * Create uDOSE AG Session Command
     *
     * @OA\Post(
     *     path="/api/udose-ag-session-commands/start",
     *     tags={"UDose Ag Session Command"},
     *     security={{"bearer":{}}},
     *
     *     @OA\RequestBody (
     *          required=true,
     *
     *          @OA\JsonContent(ref="#/components/schemas/UDoseAgSessionCommandRequest")
     *      ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_OK,
     *         description="Successful",
     *
     *         @OA\JsonContent(ref="#/components/schemas/UDoseAgSessionCommandResource")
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
    public function store(UDoseAgSessionCommandRequest $request, string $type): JsonResponse
    {
        $requestDTO = (new UDoseAgSessionCommandRequestDTO)->fromRequest($request);

        return $this->responseOk($this->requestService->create($requestDTO), 'Udose Ag Session Summary has been updated successfully.');
    }

    public function listByUDoseAg(Request $request, int $udoseAgId): JsonResponse
    {
        return $this->responsePaginate($this->requestService->listByUDoseAg($request->input('page_size', Constants::DEFAULT_PAGE_SIZE), $udoseAgId));
    }

    public function show(Request $request, int $id): JsonResponse
    {
        return $this->responseOk($this->requestService->getById($id));
    }
}
