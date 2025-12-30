<?php

namespace Modules\Site\Http\Responses\SitePrimeSchedules;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Site\Models\Concerns\ColumnConstants\SitePrimeScheduleColumnConstants;
use Override;

/**
 * @OA\Schema(
 *     schema="SitePrimeScheduleResource",
 *     type="object",
 *     title="Site Prime Schedule Resource",
 *     description="Site Prime Schedule Resource representation",
 *
 *     @OA\Property(
 *         property="id",
 *         type="integer",
 *         description="Unique identifier for the site prime schedule",
 *         example=1
 *     ),
 *     @OA\Property(
 *         property="schedule_time",
 *         type="string",
 *         description="Formatted schedule time (e.g. '2:30 PM')",
 *         example="2:30 PM"
 *     )
 * )
 */
class SitePrimeScheduleResource extends JsonResource
{
    #[Override]
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            SitePrimeScheduleColumnConstants::SCHEDULE_TIME => Carbon::parse($this->schedule_time)->format('H:i'),
        ];
    }

    private function formatScheduleTime($scheduleTime): string
    {
        if (! $scheduleTime) {
            return '';
        }

        return Carbon::createFromFormat('H:i:s', $scheduleTime)
            ->format('g:i A');
    }
}
