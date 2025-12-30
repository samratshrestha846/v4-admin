<?php

namespace App\Http\Resources\Lab;

use App\Models\Concerns\ColumnConstants\LabTestResultColumnConstant;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @LabTestResultResource
 */
class LabTestResultResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'lab_sample' => $this->whenLoaded('labSample'),
            'lab_test_param' => $this->whenLoaded('labTestParam'),
            LabTestResultColumnConstant::ANALYSED_BY => $this->whenLoaded('analysedBy'),
            LabTestResultColumnConstant::ANALYSED_DATE_TIME => $this->resource->getAttribute(LabTestResultColumnConstant::ANALYSED_DATE_TIME),
            LabTestResultColumnConstant::RESULTS => $this->resource->getAttribute(LabTestResultColumnConstant::RESULTS),
            LabTestResultColumnConstant::COMMENTS => $this->resource->getAttribute(LabTestResultColumnConstant::COMMENTS),
            LabTestResultColumnConstant::IS_PUBLISHED => $this->resource->getAttribute(LabTestResultColumnConstant::IS_PUBLISHED),
            LabTestResultColumnConstant::PUBLISHED_BY => $this->resource->getAttribute(LabTestResultColumnConstant::PUBLISHED_BY),
        ];
    }
}
