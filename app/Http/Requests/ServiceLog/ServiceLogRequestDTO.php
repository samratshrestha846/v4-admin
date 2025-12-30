<?php

namespace App\Http\Requests\ServiceLog;

use App\Concerns\DTO\RequestDTO;
use App\Models\Concerns\ColumnConstants\ServiceLogColumnConstant;
use App\Models\ServiceLog;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class ServiceLogRequestDTO implements RequestDTO
{
    public ?int $siteId;

    public ?int $followUpId;

    public int $userId;

    public string $status = ServiceLog::STATUS_COMPLETED;

    public Carbon $date;

    public ?string $arrivalTime;

    public ?string $departureTime;

    public ?string $notes;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->siteId = $request->input(ServiceLogColumnConstant::SITE_ID);
        $this->followUpId = $request->input(ServiceLogColumnConstant::FOLLOW_UP_ID);
        $this->userId = $request->input(ServiceLogColumnConstant::USER_ID);
        $this->arrivalTime = $request->input(ServiceLogColumnConstant::ARRIVAL_TIME);
        $this->departureTime = $request->input(ServiceLogColumnConstant::DEPARTURE_TIME);
        $this->notes = $request->input(ServiceLogColumnConstant::NOTES);
        $this->date = $request->input(ServiceLogColumnConstant::DATE) ? Carbon::parse($request->input(ServiceLogColumnConstant::DATE)) : Carbon::now();

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            ServiceLogColumnConstant::SITE_ID => $this->siteId,
            ServiceLogColumnConstant::FOLLOW_UP_ID => $this->followUpId,
            ServiceLogColumnConstant::USER_ID => $this->userId,
            ServiceLogColumnConstant::STATUS => $this->status,
            ServiceLogColumnConstant::DATE => $this->date,
            ServiceLogColumnConstant::ARRIVAL_TIME => $this->arrivalTime,
            ServiceLogColumnConstant::DEPARTURE_TIME => $this->departureTime,
            ServiceLogColumnConstant::NOTES => $this->notes,
        ];
    }
}
