<?php

namespace App\Http\Controllers\TransportEmission;

use App\Http\Controllers\Controller;
use App\Http\Requests\TransportEmission\TransportEmissionCreateRequest;
use App\Http\Requests\TransportEmission\TransportEmissionUpdateRequest;
use App\Http\Resources\TransportEmission\TransportEmissionListResource;
use App\Repositories\TransportEmission\TransportEmissionInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TransportEmissionController extends Controller
{
    protected TransportEmissionInterface $transportEmissionInterface;

    public function __construct(TransportEmissionInterface $transportEmissionInterface)
    {
        $this->transportEmissionInterface = $transportEmissionInterface;
    }

    /**
     * @OA\Get(
     *     path="/api/transport-emissions",
     *     summary="Get all transport emissions records",
     *     tags={"Transport Emissions"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Search By Origin, Destination, Vehicle",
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
     *         description="Specify the sorting column",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="string"
     *         )
     *     ),
     *
     *     @OA\Parameter(
     *         name="direction",
     *         in="query",
     *         description="Specify the sorting direction",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="string",
     *             enum={"asc", "desc"}
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful",
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Server Error",
     *     )
     * )
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        return TransportEmissionListResource::collection($this->transportEmissionInterface->index($request));
    }

    /**
     * @return mixed
     */
    /**
     * Create a new transport emission record
     *
     * @OA\Post(
     *     path="/api/transport-emissions",
     *     summary="Create a new transport emission record",
     *     tags={"Transport Emissions"},
     *     security={{"bearer":{}}},
     *
     *     @OA\RequestBody(
     *         required=true,
     *         description="Pass transport emission data",
     *
     *         @OA\JsonContent(
     *             required={"origin", "destination", "distance", "vehicle", "emission_per_kg"},
     *
     *             @OA\Property(property="origin", type="string", example="Kathmandu"),
     *             @OA\Property(property="destination", type="string", example="Pokhara"),
     *             @OA\Property(property="distance", type="number", example="200"),
     *             @OA\Property(property="vehicle", type="string", example="Bus"),
     *             @OA\Property(property="emission_per_kg", type="number", example="0.5"),
     *         ),
     *     ),
     *
     *     @OA\Response(
     *         response=201,
     *         description="Successful",
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Server Error",
     *     )
     * )
     */
    public function store(TransportEmissionCreateRequest $request)
    {
        return $this->transportEmissionInterface->store($request);
    }

    /**
     * @return mixed
     */
    /**
     * Update a transport emission record
     *
     * @OA\Put(
     *     path="/api/transport-emissions/{id}",
     *     summary="Update a transport emission record",
     *     tags={"Transport Emissions"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Transport Emission ID",
     *         required=true,
     *
     *         @OA\Schema(
     *             type="integer",
     *         )
     *     ),
     *
     *     @OA\RequestBody(
     *         required=true,
     *         description="Pass transport emission data",
     *
     *         @OA\JsonContent(
     *             required={"origin", "destination", "distance", "vehicle", "emission_per_kg"},
     *
     *             @OA\Property(property="origin", type="string", example="Kathmandu"),
     *             @OA\Property(property="destination", type="string", example="Pokhara"),
     *             @OA\Property(property="distance", type="number", example="200"),
     *             @OA\Property(property="vehicle", type="string", example="Bus"),
     *             @OA\Property(property="emission_per_kg", type="number", example="0.5"),
     *         ),
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Success: Record updated",
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Error: Record not found",
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Error: Server error",
     *     )
     * )
     */
    public function update(TransportEmissionUpdateRequest $request, $id)
    {
        return $this->transportEmissionInterface->update($request, $id);
    }
}
