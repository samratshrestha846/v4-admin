<?php

namespace Modules\Horticulture\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Horticulture\Models\Concerns\ColumnConstants\FertilizerColumnConstant;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     description="Fertilizer Resource",
 *     title="Fertilizer Resource",
 *     schema="FertilizerResource",
 *
 *     @OA\Xml(
 *         name="FertilizerResource"
 *     ),
 *
 *      @OA\Property (property="id", type="int",  format="int64"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\FertilizerColumnConstant::NAME, type="string", example="Potato"),
 *       @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\FertilizerColumnConstant::NUTRITION_COMBINATION, type="object",
 *            properties={
 *               @OA\Property(property="nutrition_1_name", type="number", example=10.0),
 *               @OA\Property(property="nutrition_2_name", type="number", example=15.0),
 *           }
 *       ),
 *      @OA\Property(property=Modules\Horticulture\Models\Concerns\ColumnConstants\FertilizerColumnConstant::IS_ACTIVE, type="boolean")
 * )
 */
class FertilizerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     */
    public function toArray($request): array
    {
        return [
            FertilizerColumnConstant::ID => (int) $this->resource
                ->getAttribute(FertilizerColumnConstant::ID),

            FertilizerColumnConstant::NAME => (string) $this->resource
                ->getAttribute(FertilizerColumnConstant::NAME),

            FertilizerColumnConstant::NUTRITION_COMBINATION => $this->resource
                ->getAttribute(FertilizerColumnConstant::NUTRITION_COMBINATION),

            FertilizerColumnConstant::IS_ACTIVE => (bool) $this->resource
                ->getAttribute(FertilizerColumnConstant::IS_ACTIVE),

            FertilizerColumnConstant::WATER_MASS => (float) $this->resource
                ->getAttribute(FertilizerColumnConstant::WATER_MASS),

            FertilizerColumnConstant::FERTILIZER_MASS => (float) $this->resource
                ->getAttribute(FertilizerColumnConstant::FERTILIZER_MASS),

            FertilizerColumnConstant::SOLUTION_VOLUME => (float) $this->resource
                ->getAttribute(FertilizerColumnConstant::SOLUTION_VOLUME),

            FertilizerColumnConstant::SOLUTION_WEIGHT => (float) $this->resource
                ->getAttribute(FertilizerColumnConstant::SOLUTION_WEIGHT),

        ];
    }
}
