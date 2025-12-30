<?php

namespace App\Http\Controllers\TransportEmissionTracker;

use App\Http\Controllers\Controller;
use App\Http\Requests\TransportEmissionTracker\TransportEmissionTrackerCreateRequest;
use App\Http\Requests\TransportEmissionTracker\TransportEmissionTrackerUpdateRequest;
use App\Http\Resources\TransportEmissionTracker\TransportEmissionTrackerListResource;
use App\Repositories\TransportEmissionTracker\TransportEmissionTrackerInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\Site\Http\Controllers\TransportEmissionTracker;

class TransportEmissionTrackerController extends Controller
{
    public function __construct(protected TransportEmissionTrackerInterface $transportEmissionTrackerInterface) {}

    /**
     * @OA\Get(
     *     path="/api/sites/{id}/transport-emission-trackers",
     *     summary="Get all transport emission trackers records for a site",
     *     tags={"Transport Emission Trackers"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Site ID",
     *         required=true,
     *
     *         @OA\Schema(
     *             type="integer",
     *             format="int32"
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthenticated",
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Internal Server Error",
     *     )
     * )
     */
    public function index(Request $request, $id): AnonymousResourceCollection
    {
        return TransportEmissionTrackerListResource::collection($this->transportEmissionTrackerInterface->index($request, $id));
    }

    /**
     * @OA\Post(
     *     path="/api/sites/{id}/transport-emission-trackers",
     *     summary="Create transport emission trackers records for a site",
     *     tags={"Transport Emission Trackers"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Site ID",
     *         required=true,
     *
     *         @OA\Schema(
     *             type="integer",
     *             format="int32"
     *         )
     *     ),
     *
     *     @OA\RequestBody(
     *         required=true,
     *         description="Pass transport emission tracker data",
     *
     *         @OA\JsonContent(
     *             required={"transport_emission_id", "supplement_id", "date_refilled", "batch_number", "amount_refilled"},
     *
     *             @OA\Property(property="transport_emission_id", type="array", @OA\Items(type="integer"), example={1,2,3}),
     *             @OA\Property(property="supplement_id", type="number", example="1"),
     *             @OA\Property(property="date_refilled", type="string", format="date", example="2023-07-07"),
     *             @OA\Property(property="batch_number", type="string", example="uPro Orange (1)2023-07-09"),
     *             @OA\Property(property="amount_refilled", type="number", example="500"),
     *         ),
     *     ),
     *
     *     @OA\Response(
     *         response=201,
     *         description="Successful",
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthenticated",
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Server Error",
     *     )
     * )
     */
    public function store(TransportEmissionTrackerCreateRequest $request, $id): TransportEmissionTracker
    {
        return $this->transportEmissionTrackerInterface->store($request, $id);
    }

    /**
    /**
     * @OA\Put(
     *     path="/api/sites/{id}/transport-emission-trackers/{trackerId}",
     *     summary="Update transport emission trackers records for a site",
     *     tags={"Transport Emission Trackers"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Site ID",
     *         required=true,
     *
     *         @OA\Schema(
     *             type="integer",
     *             format="int32"
     *         )
     *     ),
     *
     *     @OA\Parameter(
     *         name="trackerId",
     *         in="path",
     *         description="Transport Emission Tracker ID",
     *         required=true,
     *
     *         @OA\Schema(
     *             type="integer",
     *             format="int32"
     *         )
     *     ),
     *
     *     @OA\RequestBody(
     *         required=true,
     *         description="Pass transport emission tracker data",
     *
     *         @OA\JsonContent(
     *             required={
     *                 "transport_emission_id",
     *                 "supplement_id",
     *                 "date_refilled",
     *                 "batch_number",
     *                 "amount_refilled"
     *             },
     *
     *             @OA\Property(property="transport_emission_id", type="array", @OA\Items(type="integer"), example={1,2,3}),
     *             @OA\Property(property="supplement_id", type="integer", example=1),
     *             @OA\Property(property="date_refilled", type="string", format="date", example="2023-07-07"),
     *             @OA\Property(property="batch_number", type="string", example="uPro Orange (1)2023-07-09"),
     *             @OA\Property(property="amount_refilled", type="integer", example=500),
     *         ),
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful",
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthenticated",
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Server Error",
     *     )
     * )
     */
    public function update(TransportEmissionTrackerUpdateRequest $request, $id, $trackerId)
    {
        return $this->transportEmissionTrackerInterface->update($request, $id, $trackerId);
    }
}
