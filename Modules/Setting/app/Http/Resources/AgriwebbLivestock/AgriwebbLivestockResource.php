<?php

namespace Modules\Setting\Http\Resources\AgriwebbLivestock;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Customer\Http\Responses\CustomerProperty\CustomerPropertyShortResource;
use Modules\Setting\Models\Concerns\ColumnConstants\AgriwebbLivestockColumnConstants;
use OpenApi\Attributes as OAA;

#[
    OAA\Schema(
        title: 'AgriwebbLivestockResource',
        properties: [
            new OAA\Property(property: AgriwebbLivestockColumnConstants::ID, type: 'int'),
            new OAA\Property(property: AgriwebbLivestockColumnConstants::FARM_ID, type: 'string'),
            new OAA\Property(property: AgriwebbLivestockColumnConstants::AGE_CLASS, type: 'string'),
            new OAA\Property(property: AgriwebbLivestockColumnConstants::NAME, type: 'string'),
            new OAA\Property(property: AgriwebbLivestockColumnConstants::BREED, type: 'string'),
            new OAA\Property(property: AgriwebbLivestockColumnConstants::CUSTOMER_PROPERTY_ID, type: 'int'),
            new OAA\Property(property: AgriwebbLivestockColumnConstants::TAG_COLOUR, type: 'string'),
            new OAA\Property(property: AgriwebbLivestockColumnConstants::MANAGEMENT_TAG, type: 'string'),
            new OAA\Property(property: AgriwebbLivestockColumnConstants::HEAD, type: 'int'),
            new OAA\Property(property: AgriwebbLivestockColumnConstants::LOAD_AE, type: 'int'),
            new OAA\Property(property: AgriwebbLivestockColumnConstants::WEIGHT_KG_HEAD, type: 'int'),
            new OAA\Property(property: AgriwebbLivestockColumnConstants::LOAD_AE_PER_HEAD, type: 'int'),
            new OAA\Property(property: AgriwebbLivestockColumnConstants::REPORTED_PADDOCK_ID, type: 'string'),
            new OAA\Property(property: AgriwebbLivestockColumnConstants::REPORTED_PADDOCK_NAME, type: 'string'),
            new OAA\Property(property: 'created_at', type: 'string'),
            new OAA\Property(property: 'updated_at', type: 'string'),
        ]
    )
]
class AgriwebbLivestockResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            AgriwebbLivestockColumnConstants::ID => $this->resource->getAttribute(AgriwebbLivestockColumnConstants::ID),
            AgriwebbLivestockColumnConstants::FARM_ID => $this->resource->getAttribute(AgriwebbLivestockColumnConstants::FARM_ID),
            AgriwebbLivestockColumnConstants::NAME => $this->resource->getAttribute(AgriwebbLivestockColumnConstants::NAME),
            AgriwebbLivestockColumnConstants::AGE_CLASS => $this->resource->getAttribute(AgriwebbLivestockColumnConstants::AGE_CLASS),
            AgriwebbLivestockColumnConstants::BREED => $this->resource->getAttribute(AgriwebbLivestockColumnConstants::BREED),
            AgriwebbLivestockColumnConstants::CUSTOMER_PROPERTY_ID => $this->resource->getAttribute(AgriwebbLivestockColumnConstants::CUSTOMER_PROPERTY_ID),
            AgriwebbLivestockColumnConstants::TAG_COLOUR => $this->resource->getAttribute(AgriwebbLivestockColumnConstants::TAG_COLOUR),
            AgriwebbLivestockColumnConstants::MANAGEMENT_TAG => $this->resource->getAttribute(AgriwebbLivestockColumnConstants::MANAGEMENT_TAG),
            AgriwebbLivestockColumnConstants::HEAD => $this->resource->getAttribute(AgriwebbLivestockColumnConstants::HEAD),
            AgriwebbLivestockColumnConstants::LOAD_AE => $this->resource->getAttribute(AgriwebbLivestockColumnConstants::LOAD_AE),
            AgriwebbLivestockColumnConstants::WEIGHT_KG_HEAD => $this->resource->getAttribute(AgriwebbLivestockColumnConstants::WEIGHT_KG_HEAD),
            AgriwebbLivestockColumnConstants::LOAD_AE_PER_HEAD => $this->resource->getAttribute(AgriwebbLivestockColumnConstants::LOAD_AE_PER_HEAD),
            AgriwebbLivestockColumnConstants::REPORTED_PADDOCK_ID => $this->resource->getAttribute(AgriwebbLivestockColumnConstants::REPORTED_PADDOCK_ID),
            AgriwebbLivestockColumnConstants::REPORTED_PADDOCK_NAME => $this->resource->getAttribute(AgriwebbLivestockColumnConstants::REPORTED_PADDOCK_NAME),
            'created_at' => $this->resource->getAttribute('created_at'),
            'updated_at' => $this->resource->getAttribute('updated_at'),
            'customer_property' => CustomerPropertyShortResource::make($this->whenLoaded('customerProperty')),
        ];
    }
}
