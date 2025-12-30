<?php

declare(strict_types=1);

namespace Modules\Site\Http\Controllers\V1;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Site\Http\Requests\SiteCreateRequest;
use Modules\Site\Http\Requests\SiteCreateRequestDTO;
use Modules\Site\Http\Requests\SiteUpdateRequest;
use Modules\Site\Services\SiteService;
use OpenApi\Annotations as OA;

/**
 * @SiteController
 */
class SiteController extends Controller
{
    use ResponseHelper;

    public function __construct(protected SiteService $site) {}

    /**
     * @return array
     */
    /**
     * Get Sites V1
     *
     * @OA\Get (
     *     path="/api/v1/sites",
     *     tags={"Sites V1"},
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
    public function index(Request $request)
    {
        $data['data'] = $this->site->getList($request);
        $data['is_subscribed'] = $this->site->checkSubscription($request);

        return $data;
    }

    /**
     * @return mixed
     */
    /**
     * Show Site V1
     *
     * @OA\Get (
     *     path="/api/v1/sites/{id}",
     *     tags={"Sites V1"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="id",
     *     in="path",
     *     description="id",
     *
     *      @OA\Schema(
     *          type="numeric"
     *      ),
     *     ),
     *
     *    @OA\Parameter (
     *     name="device_type",
     *     in="query",
     *     description="Device Type",
     *
     *      @OA\Schema(
     *          type="string"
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
    public function show(Request $request, $id)
    {
        return $this->site->getDetail($request, $id);
    }

    /**
     * @param  Request  $request
     * @return mixed
     */
    /**
     * Create Site V1
     *
     * @OA\Post (
     *     path="/api/v1/sites/",
     *     tags={"Sites V1"},
     *     security={{"bearer":{}}},
     *
     *     @OA\RequestBody(
     *        required=true,
     *
     *        @OA\JsonContent(ref="#/components/schemas/SiteCreateRequest")
     *     ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful",
     *
     *      @OA\JsonContent(ref="#/components/schemas/SiteResource")
     *    ),
     *
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function store(SiteCreateRequest $request)
    {
        $requestDto = (new SiteCreateRequestDTO)->fromRequest($request);

        return $this->site->create($requestDto);
    }

    /**
     * @param  Request  $request
     * @return mixed
     */
    /**
     * Update Site
     *
     * @OA\Put (
     *     path="/api/v1/sites/{id}",
     *     tags={"Sites V1"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="id",
     *     in="path",
     *     description="Site Id",
     *
     *      @OA\Schema(
     *          type="numeric"
     *      ),
     *     ),
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(ref="#/components/schemas/SiteUpdateRequest")
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful",
     *
     *      @OA\JsonContent(ref="#/components/schemas/SiteResource")
     *    ),
     *
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function update(SiteUpdateRequest $request, $id)
    {
        $requestDTO = (new SiteCreateRequestDTO)->fromRequest($request);

        return $this->site->update($requestDTO, $id);
    }

    /**
     * Get Sites V1
     *
     * @OA\Get (
     *     path="/api/dropdown/sites",
     *     tags={"Dropdown"},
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
    public function dropdown(Request $request): JsonResponse
    {
        return $this->responseOk($this->site->getDropdown());
    }
}
