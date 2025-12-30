<?php

namespace Modules\Customer\Http\Responses\Customer;

use App\Http\Resources\Referrer\ReferrerShortResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerColumnConstant;
use OpenApi\Annotations as OA;

/**
 * @CustomerResource
 */

/**
 * @OA\Schema(
 *     description="Customer Resource",
 *     title="Customer Model",
 *     schema="CustomerResource",
 *
 *     @OA\Xml(
 *         name="CustomerResource"
 *     ),
 *
 *     @OA\Property(property="id", type="number", example=1),
 *     @OA\Property(property="business_name", type="string", example="AACO"),
 *     @OA\Property(property="email", type="string", example="aaco@example.com"),
 *     @OA\Property(property="phone", type="string", example="0XXXXXXXXX"),
 *     @OA\Property(
 *         property="subscribed_products",
 *         type="array",
 *
 *         @OA\Items(type="string", example="udose"),
 *         @OA\Items(type="string", example="utank"),
 *     ),
 *
 *     @OA\Property(
 *         property="settings",
 *         type="object",
 *         @OA\Property(
 *             property="show_dashboard",
 *             type="boolean",
 *             example=true,
 *             description="Show dashboard setting"
 *         ),
 *     ),
 * )
 */
class CustomerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            CustomerColumnConstant::ID => $this->resource->getAttribute(CustomerColumnConstant::ID),
            CustomerColumnConstant::BUSINESS_NAME => $this->resource->getAttribute(CustomerColumnConstant::BUSINESS_NAME),
            CustomerColumnConstant::EMAIL => $this->resource->getAttribute(CustomerColumnConstant::EMAIL),
            CustomerColumnConstant::PHONE => $this->resource->getAttribute(CustomerColumnConstant::PHONE),
            CustomerColumnConstant::SUBSCRIBED_PRODUCTS => $this->resource->getAttribute(CustomerColumnConstant::SUBSCRIBED_PRODUCTS),
            CustomerColumnConstant::SETTINGS => $this->resource->getAttribute(CustomerColumnConstant::SETTINGS),
            CustomerColumnConstant::REFERRER_ID => $this->resource->getAttribute(CustomerColumnConstant::REFERRER_ID),
            CustomerColumnConstant::IS_ACTIVE => $this->resource->getAttribute(CustomerColumnConstant::IS_ACTIVE),
            CustomerColumnConstant::ONBOARDING_EMAIL_SENT => $this->resource->getAttribute(CustomerColumnConstant::ONBOARDING_EMAIL_SENT),
            CustomerColumnConstant::TRADING_NAME => $this->resource->getAttribute(CustomerColumnConstant::TRADING_NAME),
            CustomerColumnConstant::ABN => $this->resource->getAttribute(CustomerColumnConstant::ABN),
            'referrer' => $this->whenLoaded('referrer') ? ReferrerShortResource::make($this->referrer) : null,
            'user' => $this->whenLoaded('user') ? $this->user?->first() : null,
            'credit_account' => $this->whenLoaded('creditAccount'),
        ];
    }
}
