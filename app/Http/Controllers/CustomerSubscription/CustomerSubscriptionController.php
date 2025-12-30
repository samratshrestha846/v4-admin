<?php

namespace App\Http\Controllers\CustomerSubscription;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerSubscription\CustomerSubscriptionRequest;
use App\Http\Resources\CustomerSubscription\CustomerSubscriptionResource;
use App\Repositories\CustomerSubscription\CustomerSubscriptionInterface;
use Illuminate\Http\Resources\Json\ResourceCollection;
use OpenApi\Annotations as OA;

class CustomerSubscriptionController extends Controller
{
    public function __construct(protected CustomerSubscriptionInterface $customerSubscriptionInterface) {}

    /**
     * @return $mixed
     */

    /**
     * @OA\Post(
     *     path="/api/customer-subscriptions",
     *     summary="Create Customer Subscriptions for Customer Property",
     *     tags={"Customer Subscriptions"},
     *     security={{"bearer":{}}},
     *
     *     @OA\RequestBody(
     *         required=true,
     *         description="Customer Subscription Datas",
     *
     *         @OA\JsonContent(
     *             required={"customer_property_id"},
     *             type="object",
     *
     *             @OA\Property(property="customer_property_id", type="number", example=1),
     *             @OA\Property(property="prices", type="array",
     *
     *                  @OA\Items(
     *                      type="object",
     *
     *                      @OA\Property(property="supplement_id", type="integer", example=1),
     *                      @OA\Property(property="cost_per_ltr", type="number", example=2.60),
     *                  ),
     *              ),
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
    public function store(CustomerSubscriptionRequest $request): ResourceCollection
    {
        return CustomerSubscriptionResource::collection($this->customerSubscriptionInterface->store($request));
    }
}
