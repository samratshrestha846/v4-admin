<?php

namespace App\Http\Controllers\ConfigurationSet;

use App\Http\Controllers\Controller;
use App\Http\Resources\ConfigurationSet\ConfigurationSetResource;
use App\Repositories\ConfigurationSet\ConfigurationSetInterface;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ConfigurationSetController extends Controller
{
    public function __construct(protected ConfigurationSetInterface $configurationSetInterface) {}

    /**
     * @OA\Get(
     *     path="/api/configuration-sets",
     *     tags={"Configuration Set"},
     *     security={{"bearer": {}}},
     *     summary="Get Configuration Set",
     *     description="Retrieve a configuration set.",
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful response",
     *
     *         @OA\JsonContent(
     *             type="array",
     *
     *             @OA\Items(
     *                 type="object",
     *                 properties={
     *
     *                     @OA\Property(property="id", type="integer"),
     *                     @OA\Property(property="key", type="string"),
     *                     @OA\Property(
     *                         property="options",
     *                         type="array",
     *
     *                         @OA\Items(
     *                             oneOf={
     *
     *                                 @OA\Schema(type="string"),
     *                                 @OA\Schema(type="boolean"),
     *                                 @OA\Schema(type="null"),
     *                             }
     *                         )
     *                     )
     *                 }
     *             )
     *         )
     *     )
     * )
     */
    public function index(): AnonymousResourceCollection
    {
        return ConfigurationSetResource::collection($this->configurationSetInterface->getConfigurationSet());
    }
}
