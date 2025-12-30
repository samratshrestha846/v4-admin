<?php

namespace App\Http\Controllers\WaterPressure;

use App\Http\Controllers\Controller;
use App\Http\Requests\WaterPressure\WaterPressureRequest;
use App\Repositories\WaterPressure\WaterPressureInterface;
use App\Traits\ResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WaterPressureController extends Controller
{
    use ResponseTrait;

    public function __construct(protected WaterPressureInterface $waterPressureInterface) {}

    /**
     * @return mixed
     */
    /**
     * Get Water Pressure
     *
     * @OA\Get (
     *     path="/api/water-pressure",
     *     tags={"Water Pressure"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="site_id",
     *     in="query",
     *     description="ID of Site",
     *
     *      @OA\Schema(
     *          type="integer"
     *      ),
     *     ),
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
    public function index(Request $request): JsonResponse
    {
        return $this->responseOk($this->waterPressureInterface->getList($request));
    }

    /**
     * Store Water Pressure
     *
     * @OA\Post (
     *     path="/api/water-pressure",
     *     tags={"Water Pressure"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *      name="site_id",
     *      description="Enter site id",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="integer",
     *          ),
     *      ),
     *
     *     @OA\Parameter (
     *      name="pressure",
     *      description="Enter Water Pressure",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="float",
     *          ),
     *      ),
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
    public function store(WaterPressureRequest $request): JsonResponse
    {
        return $this->responseOk($this->waterPressureInterface->create($request));
    }

    /**
     * Update Water Pressure
     *
     * @OA\Put (
     *     path="/api/water-pressure/{id}",
     *     tags={"Water Pressure"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *      name="id",
     *      description="Enter id",
     *      in="path",
     *
     *      @OA\Schema(
     *          type="integer",
     *          ),
     *      ),
     *
     *     @OA\Parameter (
     *      name="site_id",
     *      description="Enter site id",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="integer",
     *          ),
     *      ),
     *
     *     @OA\Parameter (
     *      name="pressure",
     *      description="Enter Water Pressure",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="float",
     *          ),
     *      ),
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
    public function update(WaterPressureRequest $request, $id): JsonResponse
    {
        return $this->responseOk($this->waterPressureInterface->update($request, $id));
    }

    /**
     * Get Water Pressure Detail
     *
     * @OA\GEt (
     *     path="/api/water-pressure/{id}",
     *     tags={"Water Pressure"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *      name="id",
     *      description="Enter id",
     *      in="path",
     *
     *      @OA\Schema(
     *          type="integer",
     *          ),
     *      ),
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
    public function show(Request $request, $id): JsonResponse
    {
        return $this->responseOk($this->waterPressureInterface->getDetail($request, $id));
    }
}
