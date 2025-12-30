<?php

namespace App\Http\Controllers\MapLayer;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Services\RequestServices\MapLayerRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MapLayerController extends Controller
{
    public function __construct(private MapLayerRequestService $requestService) {}

    use ResponseHelper;

    /**
     * Show Map Layers
     *
     * @OA\Get(
     *     path="/api/map-layers",
     *     tags={"Map Layer"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_OK,
     *         description="Successful",
     *
     *         @OA\JsonContent(ref="#/components/schemas/MapLayerListResource")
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
    public function index(Request $request): JsonResponse
    {
        return $this->responseOk($this->requestService->getList());
    }

    /**
     * Show Map Layers
     *
     * @OA\Get(
     *     path="/api/customer-properties/{cutomer_property_id}/map-layers",
     *     tags={"Map Layer"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *          name="cutomer_property_id",
     *          in="path",
     *          description="ID of a Customer Property",
     *          required=true,
     *
     *          @OA\Schema(
     *              type="integer",
     *              example=1
     *          ),
     *      ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_OK,
     *         description="Successful",
     *
     *         @OA\JsonContent(ref="#/components/schemas/MapLayerListResource")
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
    public function getMapLayersByCustomerId(Request $request, int $customerId): JsonResponse
    {
        return $this->responseOk($this->requestService->getMapLayersByCustomerId($customerId));
    }

    /**
     * Show Map Layers
     *
     * @OA\Get(
     *     path="/api/customer-properties/{cutomer_property_id}/map-layers/{map_layer_id}/coordinates",
     *     tags={"Map Layer"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *          name="cutomer_property_id",
     *          in="path",
     *          description="ID of a Customer Property",
     *          required=true,
     *
     *          @OA\Schema(
     *              type="integer",
     *              example=1
     *          ),
     *      ),
     *
     *     @OA\Parameter(
     *          name="map_layer_id",
     *          in="path",
     *          description="ID of a Maplayer",
     *          required=true,
     *
     *          @OA\Schema(
     *              type="integer",
     *              example=1
     *          ),
     *      ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_OK,
     *         description="Successful",
     *     ),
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
    public function getCoordinates(Request $request, $customerId, $mapLayerId): JsonResponse
    {
        return $this->responseOk(
            $this->requestService->getCoordinatesByCustomerIdAndMapLayerId($customerId, $mapLayerId)
        );
    }
}
