<?php

namespace Modules\Site\Http\Requests\SitePrimeSchedules;

use Carbon\Carbon;
use Exception;
use Illuminate\Validation\Rule;
use Override;

/**
 * @OA\Schema(
 *     schema="SitePrimeScheduleUpdateRequest",
 *     required={"schedule_times", "siteId"},
 *
 *     @OA\Property(
 *         property="schedule_times",
 *         type="array",
 *
 *         @OA\Items(type="string", format="time", example="14:00")
 *     ),
 *
 *     @OA\Property(
 *         property="siteId",
 *         type="integer",
 *         example=1
 *     )
 * )
 */
class SitePrimeScheduleUpdateRequest extends SitePrimeScheduleListRequest
{
    #[Override]
    public function authorize(): bool
    {
        return true;
    }

    #[Override]
    public function rules(): array
    {
        return [
            'schedule_times' => ['required', 'array', 'min:1'],
            'schedule_times.*' => ['nullable', 'date_format:H:i'],
            'siteId' => ['required', 'integer', Rule::exists('sites', 'id')],
        ];
    }

    /**
     *  This function adds custom validation for 'schedule_times'.
     *  It checks if there are at least two valid times entered.
     *  Then, it sorts the times and ensures there's at least a 2-hour gap between consecutive times.
     *  If the gap is less than 2 hours, an error message is added.
     *  If an invalid time format is detected, a different error message is added.
     *
     * @return void
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $times = array_filter($this->input('schedule_times', []));

            if (count($times) < 2) {
                return;
            }

            sort($times);

            for ($i = 0; $i < count($times) - 1; $i++) {
                try {
                    $current = Carbon::createFromFormat('H:i', $times[$i]);
                    if (isset($times[$i + 1])) {
                        $next = Carbon::createFromFormat('H:i', $times[$i + 1]);

                        if (abs($next->diffInMinutes($current)) < 120) {
                            $validator->errors()->add(
                                'schedule_times',
                                'Each filled schedule time must have at least 2 hours gap.'
                            );
                            break;
                        }
                    }
                } catch (Exception $e) {
                    $validator->errors()->add('schedule_times', 'Invalid time format detected.');
                }
            }
        });
    }
}
