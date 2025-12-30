<?php

namespace App\Http\Controllers\Region;

use App\Http\Controllers\Controller;
use App\Http\Resources\Region\RegionListResource;
use App\Repositories\Region\RegionRepository;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

/**
 * @RegionController
 */
class RegionController extends Controller
{
    public function __construct(protected RegionRepository $repository) {}

    /**
     * Show CustomerProperty detail
     *
     * @OA\Get (
     *     path="/api/regions",
     *     tags={"Region"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull"
     *    ),
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function index(Request $request): ResourceCollection
    {
        return RegionListResource::collection($this->repository->getAllRegions($request));
    }
}
