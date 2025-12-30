<?php

declare(strict_types=1);

namespace Modules\Site\Http\Responses\SiteActivity;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use stdClass;

/**
 * @SiteActivityResource
 */
class SiteActivityResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->getAttribute('id'),
            'site_id' => $this->resource->getAttribute('site_id'),
            'user_id' => $this->resource->getAttribute('user_id'),
            'type' => $this->resource->getAttribute('type'),
            'detail' => $this->getDetailObject(),
            'created_at' => $this->resource->getAttribute('created_at'),
            'status' => $this->resource->getAttribute('status'),
            'forward_status' => $this->resource->getAttribute('forward_status'),
            'user' => $this->whenLoaded('user'),
        ];
    }

    private function getDetailObject(): ?object
    {
        $detail = $this->resource->getAttribute('detail');
        if ($detail instanceof stdClass) {
            $detail->new_value = (int) $detail->new_value;
            $detail->old_value = (int) $detail->old_value;

            return $detail;
        }
        if (is_string($detail)) {
            $detail = json_decode($detail);
            $detail->new_value = (int) $detail->new_value;
            $detail->old_value = (int) $detail->old_value;

            return $detail;
        }

        return null;
    }
}
