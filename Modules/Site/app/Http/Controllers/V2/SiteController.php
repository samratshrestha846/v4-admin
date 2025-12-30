<?php

declare(strict_types=1);

namespace Modules\Site\Http\Controllers\V2;

use App\Http\Controllers\Controller;
use App\Services\V2\SiteService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Annotations as OA;

/**
 * @SiteController
 */
class SiteController extends Controller
{
    public function __construct(protected SiteService $site) {}

    /**
     * @return array
     */
    /**
     * Get Sites V2
     *
     * @OA\Get (
     *     path="/api/v2/sites",
     *     summary="Get Sites V2",
     *     description="Retrieve sites based on device type",
     *     tags={"Sites V2"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="device_type",
     *         in="query",
     *         description="Device Type",
     *         required=true,
     *
     *         @OA\Schema(
     *             type="string",
     *             enum={"udose", "tank", "udose mini", "nutridose"}
     *         )
     *     ),
     *
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Search By Site Name, Site Number, Device Serial Number",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="string"
     *         )
     *     ),
     *
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Page Number",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="integer",
     *             format="int32"
     *         )
     *     ),
     *
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Items per page",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="integer",
     *             format="int32"
     *         )
     *     ),
     *
     *     @OA\Parameter(
     *         name="sort",
     *         in="query",
     *         description="Specify the sorting criteria in the format 'column#sort_order' or 'relation.column#sort_order'.",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="string",
     *
     *          )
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
    public function index(Request $request): AnonymousResourceCollection|array
    {
        return $this->site->getList($request);
    }
}
