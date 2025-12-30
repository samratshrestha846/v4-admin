<?php

declare(strict_types=1);

namespace Modules\Site\Http\Controllers\Udose;

use App\Http\Controllers\Controller;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;
use Modules\Site\Repositories\Udose\UdoseRepository;
use OpenApi\Annotations as OA;

class UdoseController extends Controller
{
    use ResponseTrait;

    public function __construct(protected UdoseRepository $repository) {}

    /**
     * Update Udose Device Setting
     *
     * @OA\Put (
     *     path="/api/sites/{id}/update-device-settings",
     *     tags={"Udose Device"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="id",
     *     in="path",
     *     description="ID of Site",
     *     required=true,
     *
     *      @OA\Schema(
     *          type="integer"
     *      ),
     *     ),
     *
     *     @OA\Parameter (
     *      name="key",
     *      description="Enter Key",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="string",
     *          ),
     *      ),
     *
     *     @OA\Parameter (
     *      name="value",
     *      description="Enter Value",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="string",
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
    public function updateSetting(Request $request, $id)
    {
        return $this->responseOk($this->repository->updateSetting($request, (int) $id));
    }

    /**
     * @return mixed
     */
    /**
     * Get Udose Record Setting
     *
     * @OA\Get (
     *     path="/api/sites/{id}/udose-record-settings",
     *     tags={"Udose Device"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="id",
     *     in="path",
     *     description="ID of Site",
     *     required=true,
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
    public function settings(Request $request, int $id)
    {
        return $this->repository->getUdoseSetting($request, (int) $id);
    }

    /**
     * @return array
     */
    /**
     * Get Udose Supplement Usage Summary
     *
     * @OA\Get (
     *     path="/api/sites/{id}/supplement-usage-summary",
     *     tags={"Udose Device"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="id",
     *     in="path",
     *     description="ID of Site",
     *     required=true,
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
    public function supplementUsageForecast(Request $request, int $id)
    {
        return $this->repository->suppUsageForecast($request, (int) $id);
    }

    /**
     * Start/Stop Udose Device
     *
     * @OA\Put (
     *     path="/api/sites/{id}/device/status",
     *     tags={"Udose Device"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="id",
     *     in="path",
     *     description="ID of Site",
     *     required=true,
     *
     *      @OA\Schema(
     *          type="integer"
     *      ),
     *     ),
     *
     *     @OA\Parameter (
     *      name="key",
     *      description="Enter Key",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="string",
     *          example="udose_action"
     *          ),
     *      ),
     *
     *     @OA\Parameter (
     *      name="value",
     *      description="Enter Value",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="string",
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
    public function updateDeviceStatus(Request $request, $id)
    {
        return $this->responseOk($this->repository->updateSetting($request, $id));
    }
}
