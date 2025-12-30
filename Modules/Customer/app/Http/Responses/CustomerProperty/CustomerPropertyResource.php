<?php

namespace Modules\Customer\Http\Responses\CustomerProperty;

use App\Http\Resources\CustomerSubscription\CustomerSubscriptionResource;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema (
 *     description="CustomerProperty Model",
 *     title="CustomerProperty model",
 *     schema="CustomerPropertyResource",
 *
 *     @OA\Xml(
 *     name="CustomerProperty"
 *    ),
 *
 *     @OA\Property (property="name", type="string", description="Name", title="Name", example="Brunnet"),
 *     @OA\Property (property="region_id", type="integer", description="Region Id", title="Region Id", example="1"),
 *     @OA\Property (property="customer_id", type="integer", description="Customer Id", title="Customer Id", example="1"),
 *      @OA\Property(
 *          property="settings",
 *          type="array",
 *          description="Settings",
 *          title="Settings",
 *          items=@OA\Items(
 *          @OA\Property(
 *              property="optiweigh",
 *              type="object",
 *              description="Optiweigh",
 *              title="Optiweigh",
 *              @OA\Property(
 *                  property="client_id",
 *                  type="integer",
 *                  description="Client Id",
 *                  title="Client Id"
 *              ),
 *              @OA\Property(
 *                  property="is_enable",
 *                  type="boolean",
 *                  description="Is Enable",
 *                  title="Is Enable"
 *              )
 *          )
 *        )
 *      ),
 *     @OA\Property (property="is_active", type="boolean", description="Is Active", title="Is Active"),
 *     @OA\Property (property="reason", type="string", description="Reason", title="Reason"),
 *     @OA\Property (property="created_at", type="date", description="Created At", title="Created At"),
 *     @OA\Property (property="updated_at", type="date", description="Updated At", title="Updated At"),
 * )
 */
class CustomerPropertyResource extends JsonResource
{
    public function toArray($request): array
    {
        $data = [
            'id' => $this->id,
            'customer_id' => (int) $this->customer_id,
            'identifier' => $this->identifier,
            'name' => $this->name,
            'settings' => $this->settings,
            'is_active' => $this->is_active,
            'reason' => $this->reason,
            'region_id' => $this->region_id,
            'region' => $this->whenLoaded('region') ? $this->region : null,
            'customer' => $this->whenLoaded('customer') ? $this->customer : null,
            'customer_subscriptions' => CustomerSubscriptionResource::collection($this->whenLoaded('customerSubscription') ?: []),
            'sites' => $this->whenLoaded('sites'),
            'territory_managers' => $this->whenLoaded('territoryManagers'),
            'customer_property_managers' => $this->whenLoaded('customerPropertyManagers'),
            'created_at' => $this->created_at,
        ];
        if ($data['settings']) {
            $data['settings']->optiweigh->client_id = $data['settings']->optiweigh->client_id ? (int) $data['settings']?->optiweigh?->client_id : null;
        }

        return $data;
    }
}
