<?php

namespace App\Http\Resources\EmailLog;

use App\Models\Concerns\ColumnConstants\EmailLogColumnConstant;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema (
 *      description="EmailLogResource",
 *      title="EmailLogResource model",
 *      schema="EmailLogResource",
 *
 *      @OA\Xml(
 *          name="EmailLogResource"
 *      ),
 *
 *     @OA\Property(property="id", type="number", example=1),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\EmailLogColumnConstant::RECIPIENT, type="string", example="Lqkqz@example.com"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\EmailLogColumnConstant::SUBJECT, type="string", example="Subject"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\EmailLogColumnConstant::ERROR_MESSAGE, type="string", example="Error Message"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\EmailLogColumnConstant::IS_SENT, type="boolean", example="true"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\EmailLogColumnConstant::STATUS, type="string", example="sent"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\EmailLogColumnConstant::SENT_AT, type="string", format="date-time", example="2020-01-01T00:00:00.000000Z"),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2020-01-01T00:00:00.000000Z"),
 *     @OA\Property(property="updated_at", type="string", format="date-time", example="2020-01-01T00:00:00.000000Z"),
 * )
 * )
 */
class EmailLogResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->resource->getAttribute('id'),
            EmailLogColumnConstant::RECIPIENT => $this->resource->getAttribute(EmailLogColumnConstant::RECIPIENT),
            EmailLogColumnConstant::SUBJECT => $this->resource->getAttribute(EmailLogColumnConstant::SUBJECT),
            EmailLogColumnConstant::ERROR_MESSAGE => $this->resource->getAttribute(EmailLogColumnConstant::ERROR_MESSAGE),
            EmailLogColumnConstant::IS_SENT => $this->resource->getAttribute(EmailLogColumnConstant::IS_SENT),
            EmailLogColumnConstant::STATUS => $this->resource->getAttribute(EmailLogColumnConstant::STATUS),
            EmailLogColumnConstant::SENT_AT => $this->resource->getAttribute(EmailLogColumnConstant::SENT_AT),
            'created_at' => $this->resource->getAttribute('created_at'),
            'updated_at' => $this->resource->getAttribute('updated_at'),
        ];
    }
}
