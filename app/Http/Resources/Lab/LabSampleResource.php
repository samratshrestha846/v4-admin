<?php

namespace App\Http\Resources\Lab;

use App\Models\Concerns\ColumnConstants\LabSampleColumnConstant;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Auth\Http\Resources\User\UserShortResource;
use OpenApi\Annotations as OA;

/**
 * @LabSampleResource
 *
 * @OA\Schema(
 *     title="Lab Sample Resource",
 *     description="Lab Sample Resource",
 *     schema="LabSampleResource",
 *
 *     @OA\Property(property="id",type="integer", description="Id", example="1"),
 *     @OA\Property(property="lab_report_id",type="integer", description="Lab Report Id", example="1"),
 *     @OA\Property(property="sample_id",type="string", description="Sample Id", example="00-SA-0001"),
 *     @OA\Property(property="sample_kind",type="string", description="Sample Kind", example="dry"),
 *     @OA\Property(property="collected_datetime",type="string", description="Collected Datetime", example="2021-09-09"),
 *     @OA\Property(property="received_datetime",type="string", description="Received Datetime", example="2021-09-09 00:00:00"),
 *     @OA\Property(property="sample_taken_by",type="object", description="Sample Taken By", ref="#/components/schemas/UserShortResource"),
 *     @OA\Property(property="latitude",type="string", description="Latitude", example="79"),
 *     @OA\Property(property="longitude",type="string", description="Longitude", example="100"),
 *     @OA\Property(property="animal_specs",type="string", description="Animal Specs", example="Name of Animal Species"),
 *     @OA\Property(property="paddock",type="string", description="Paddock", example="Name of Paddock"),
 *     @OA\Property(property="grass_species",type="string", description="Grass Species", example="This is an example for grass species."),
 *     @OA\Property(property="file",type="string", description="File", example="LabSample/rz39UqCjqQW3jJeiqb44qvYOj3WaqrCtO1UHy6EX.pdf",),
 *     @OA\Property(property="file_url",type="string", description="File Url", example="https://example.amazonaws.com/LabSample/abcdef.pdf"),
 *     @OA\Property(property="site",type="object", description="Site", example={
 *         "id": 1,
 *         "name": "Site 1",
 *     }),
 *     @OA\Property(property="lab_sample_type",type="object", description="Lab Sample Type", example={
 *         "id": 1,
 *         "name": "Lab Sample Type 1",
 *     }),
 *      @OA\Property(property="lab_test_param",type="object", description="Lab Test Param", example={
 *         "id": 1,
 *         "test_type": "test_type_name_1",
 *     }),
 *     @OA\Property(property="comments",type="string",description="Lab Sample Comments", example="Comments"),
 *     @OA\Property (
 *     property=\App\Models\Concerns\ColumnConstants\LabSampleColumnConstant::DEFAULT_TEST_PARAMETERS,
 *     type="array",
 *
 *      @OA\Items(
 *
 *               @OA\Property(property="key", type="string", description="Key", example="freshness_score"),
 *               @OA\Property(property="name", type="string", description="Name", example="Freshness Score"),
 *               @OA\Property(property="unit", type="string", description="Unit", example="mg/L")
 *           ),
 *     )
 * )
 */
class LabSampleResource extends JsonResource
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
            LabSampleColumnConstant::LAB_REPORT_ID => $this->resource
                ->getAttribute(LabSampleColumnConstant::LAB_REPORT_ID),
            LabSampleColumnConstant::SAMPLE_ID => $this->resource->getAttribute(LabSampleColumnConstant::SAMPLE_ID),
            LabSampleColumnConstant::SAMPLE_KIND => $this->resource->getAttribute(LabSampleColumnConstant::SAMPLE_KIND),
            LabSampleColumnConstant::COLLECTED_DATETIME => $this->resource
                ->getAttribute(LabSampleColumnConstant::COLLECTED_DATETIME),
            LabSampleColumnConstant::RECEIVED_DATETIME => $this->resource
                ->getAttribute(LabSampleColumnConstant::RECEIVED_DATETIME),
            'site' => $this->whenLoaded('site'),
            'lab_sample_type' => $this->whenLoaded('labSampleType'),
            'lab_test_param' => $this->whenLoaded('labTestParam'),
            LabSampleColumnConstant::LAB_SAMPLE_TYPE_ID => $this->resource
                ->getAttribute(LabSampleColumnConstant::LAB_SAMPLE_TYPE_ID),
            LabSampleColumnConstant::LAB_TEST_PARAM_ID => $this->resource
                ->getAttribute(LabSampleColumnConstant::LAB_TEST_PARAM_ID),
            LabSampleColumnConstant::SAMPLE_TAKEN_BY => UserShortResource::make($this->whenLoaded('sampleTakenBy')),
            LabSampleColumnConstant::LATITUDE => $this->resource->getAttribute(LabSampleColumnConstant::LATITUDE),
            LabSampleColumnConstant::LONGITUDE => $this->resource->getAttribute(LabSampleColumnConstant::LONGITUDE),
            LabSampleColumnConstant::ANIMAL_SPECS => $this->resource
                ->getAttribute(LabSampleColumnConstant::ANIMAL_SPECS),
            LabSampleColumnConstant::PADDOCK => $this->resource->getAttribute(LabSampleColumnConstant::PADDOCK),
            LabSampleColumnConstant::GRASS_SPECIES => $this->resource
                ->getAttribute(LabSampleColumnConstant::GRASS_SPECIES),
            'udose_setting' => $this->whenLoaded('udoseSetting'),
            LabSampleColumnConstant::FILE => $this->resource->getAttribute(LabSampleColumnConstant::FILE),
            'file_url' => $this->resource->getAttribute('file_url'),
            LabSampleColumnConstant::COMMENTS => $this->resource->getAttribute(LabSampleColumnConstant::COMMENTS),
            LabSampleColumnConstant::DEFAULT_TEST_PARAMETERS => $this->resource
                ->getAttribute(LabSampleColumnConstant::DEFAULT_TEST_PARAMETERS),
            'lab_test_result' => $this->whenLoaded('labTestResult'),
            'customer_property' => $this->whenLoaded('customerProperty'),
            'lab_test_results' => $this->whenLoaded('labTestResults'),
        ];
    }
}
