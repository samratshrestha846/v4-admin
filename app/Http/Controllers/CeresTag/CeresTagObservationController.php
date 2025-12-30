<?php

namespace App\Http\Controllers\CeresTag;

use App\Concerns\Response\ResponseHelper;
use App\Exports\CeresTagObservationsExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\CeresTag\CeresTagObservationRequest;
use App\Services\RequestServices\CeresTag\CeresTagObservationRequestService;
use Illuminate\Http\JsonResponse;
use Maatwebsite\Excel\Facades\Excel;
use OpenApi\Annotations as OA;

class CeresTagObservationController extends Controller
{
    use ResponseHelper;

    public function __construct(private CeresTagObservationRequestService $service) {}

    /**
     * @OA\Get(
     *     path="/api/ceres-tag-observations",
     *     tags={"CeresTag"},
     *
     *     @OA\Parameter(
     *         name="customer_property_id",
     *         description="Customer Property Id",
     *         in="query",
     *     ),
     *     @OA\Parameter(
     *         name="ceres_tag_id",
     *         description="Ceres Tag ID",
     *         in="query",
     *     ),
     *     @OA\Parameter(
     *         name="as_of_date_from",
     *         description="Base filter on date range",
     *         in="query",
     *     ),
     *      @OA\Parameter(
     *         name="as_of_date_to",
     *         description="Floor filter on date range",
     *         in="query",
     *     ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="List of latest",
     *
     *      @OA\JsonContent(properties={
     *
     *          @OA\Property(property="status", type="string", description="Status Code"),
     *          @OA\Property(property="message", type="string", description="Message related to the operation"),
     *          @OA\Property(property="body", type="object", properties= {
     *              @OA\Property(property="type", type="string", description="type of the colleciton", example="FeatureCollection"),
     *              @OA\Property(property="name", type="string", description="name of the colleciton", example="cerestagdata"),
     *              @OA\Property(property="crs", type="object", properties={
     *                  @OA\Property(property="type", type="string", example="name"),
     *                  @OA\Property(property="properties", type="object", properties={
     *                      @OA\Property(property="name", type="string", example="urn:ogc:def:crs:OGC:1.3:CRS84")
     *                  })
     *              }),
     *              @OA\Property(property="features", type="array", items=@OA\Items(type="object", properties={
     *                  @OA\Property(property="type", type="string",example="Feature"),
     *                  @OA\Property(property="properties", type="object", properties= {
     *                      @OA\Property(property="id", type="integer", example=1),
     *                      @OA\Property(property="fid", type="integer", example=1),
     *                      @OA\Property(property="name", type="string", example="Property Name"),
     *                      @OA\Property(property="datetime", type="string", format="date", example="2024-04-29T01:56:06Z"),
     *                      @OA\Property(property="temp", type="integer", example=15),
     *                  }),
     *                  @OA\Property(property="geometry", type="object", properties= {
     *                      @OA\Property(property="type", type="string", example="Point"),
     *                      @OA\Property(property="coordinates", type="array", items=@OA\Items(type="integer")),
     *                  })
     *              }))
     *
     *          }),
     *      })
     *     ),
     *
     *      @OA\Response(
     *         response=401,
     *         description="Unauthorized"
     *     ),
     * )
     */
    public function index(CeresTagObservationRequest $request): JsonResponse
    {
        return $this->responseOk([
            'type' => 'FeatureCollection',
            'name' => 'cerestagdata',
            'crs' => [

                'type' => 'name',
                'properties' => [
                    'name' => 'urn:ogc:def:crs:OGC:1.3:CRS84',
                ],

            ],
            'features' => $this->service->getAll($request->toDTO()),
        ],
            'Animal observation has been completed');
    }

    /**
     * @OA\Get(
     *     path="/api/ceres-tags/{ceres_tag_id}/observations",
     *     tags={"CeresTag"},
     *
     *     @OA\Parameter(
     *         name="ceres_tag_id",
     *         description="Ceres Tag Id",
     *         in="path",
     *         required=true,
     *
     *         @OA\Schema(
     *              type="integer",
     *              minimum=1
     *          ),
     *     ),
     *
     *     @OA\Parameter(
     *          name="as_of_date_from",
     *          description="Base filter on date range",
     *          in="query",
     *      ),
     *      @OA\Parameter(
     *          name="as_of_date_to",
     *          description="Floor filter on date range",
     *          in="query",
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="List of cerestag observation latest",
     *
     *      @OA\JsonContent(properties={
     *
     *          @OA\Property(property="status", type="string", description="Status Code"),
     *          @OA\Property(property="message", type="string", description="Message related to the operation"),
     *          @OA\Property(property="body", type="array", items=@OA\Items(type="object",ref="#/components/schemas/CeresTagObservationDetailResource")),
     *      })
     *     ),
     *
     *      @OA\Response(
     *         response=401,
     *         description="Unauthorized"
     *     ),
     * )
     */
    public function ceresTagObservationListByTagId(CeresTagObservationRequest $request, int $ceresTagId): JsonResponse
    {
        return $this->responsePaginate($this->service->getObservationByCeresTagId($request->toDTO(), $ceresTagId));
    }

    /**
     * @OA\Get(
     *     path="/api/ceres-tags/{ceres_tag_id}/observation-histories",
     *     tags={"CeresTag"},
     *
     *     @OA\Parameter(
     *         name="ceres_tag_id",
     *         description="Ceres Tag Id",
     *         in="path",
     *         required=true,
     *
     *         @OA\Schema(
     *              type="integer",
     *              minimum=1
     *          ),
     *     ),
     *
     *     @OA\Parameter(
     *          name="as_of_date_from",
     *          description="Base filter on date range",
     *          in="query",
     *      ),
     *      @OA\Parameter(
     *          name="as_of_date_to",
     *          description="Floor filter on date range",
     *          in="query",
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="List of cerestag observation latest",
     *
     *      @OA\JsonContent(properties={
     *
     *          @OA\Property(property="status", type="string", description="Status Code"),
     *          @OA\Property(property="message", type="string", description="Message related to the operation"),
     *          @OA\Property(property="body", type="array", items=@OA\Items(type="object",ref="#/components/schemas/CeresTagObservationDetailResource")),
     *      })
     *     ),
     *
     *      @OA\Response(
     *         response=401,
     *         description="Unauthorized"
     *     ),
     * )
     */
    public function ceresTagObservationHistoryListByTagId(CeresTagObservationRequest $request, int $ceresTagId): JsonResponse
    {
        return $this->responsePaginate($this->service->getObservationHistoryByCeresTagId($request->toDTO(), $ceresTagId));
    }

    /**
     * @OA\Get(
     *     path="/api/ceres-tags/{ceres_tag_id}/observations/export",
     *     tags={"CeresTag"},
     *
     *     @OA\Parameter(
     *         name="ceres_tag_id",
     *         description="Ceres Tag Id",
     *         in="path",
     *         required=true,
     *
     *         @OA\Schema(
     *              type="integer",
     *              minimum=1
     *          ),
     *     ),
     *
     *     @OA\Parameter(
     *          name="as_of_date_from",
     *          description="Base filter on date range",
     *          in="query",
     *      ),
     *      @OA\Parameter(
     *          name="as_of_date_to",
     *          description="Floor filter on date range",
     *          in="query",
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull",
     *
     *      @OA\Attachable()
     *    ),
     *
     *      @OA\Response(
     *         response=401,
     *         description="Unauthorized"
     *     ),
     * )
     */
    public function export(CeresTagObservationRequest $request, int $ceresTagId)
    {
        $data = $this->service->export($request->toDTO(), $ceresTagId);

        return Excel::download(new CeresTagObservationsExport($data['observations']), 'ceres_tag_observations_'.$data['ceresTag']->vid.'.xlsx');
    }
}
