<?php

declare(strict_types=1);

namespace Modules\Site\Http\Requests\SitePrimeSchedules;

use App\Concerns\DTO\RequestDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class SitePrimeScheduleUpdateRequestDTO implements RequestDTO
{
    private array $scheduleTimes = [];

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->scheduleTimes = $request->input('schedule_times');

        return $this;
    }

    public function toArray(): array
    {
        return [
            'schedule_times' => $this->scheduleTimes,
        ];
    }

    public function getScheduleTimes(): array
    {
        return $this->scheduleTimes;
    }
}
