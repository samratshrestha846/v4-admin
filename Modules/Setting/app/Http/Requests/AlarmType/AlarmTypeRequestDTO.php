<?php

declare(strict_types=1);

namespace Modules\Setting\Http\Requests\AlarmType;

use App\Concerns\DTO\RequestDTO;
use Illuminate\Http\Request;
use Modules\Setting\Models\Concerns\ColumnConstants\AlarmTypeColumnConstant;

class AlarmTypeRequestDTO implements RequestDTO
{
    public ?string $severityLevel;

    public ?int $alarmCode;

    public ?string $description;

    public ?string $actualCause;

    public ?string $possibleCause;

    public ?string $potentialActions;

    public ?bool $canAutoRestart;

    public ?bool $status;

    public ?int $ignorableWeight;

    public ?bool $visibleToCustomers;

    public function __construct() {}

    public function fromRequest(Request $request): self
    {
        $this->severityLevel = $request->input(AlarmTypeColumnConstant::SEVERITY_LEVEL);
        $this->alarmCode = $request->input(AlarmTypeColumnConstant::ALARM_CODE);
        $this->description = $request->input(AlarmTypeColumnConstant::DESCRIPTION);
        $this->actualCause = $request->input(AlarmTypeColumnConstant::ACTUAL_CAUSE);
        $this->possibleCause = $request->input(AlarmTypeColumnConstant::POSSIBLE_CAUSE);
        $this->potentialActions = $request->input(AlarmTypeColumnConstant::POTENTIAL_ACTIONS);
        $this->canAutoRestart = (bool) $request->input(AlarmTypeColumnConstant::CAN_AUTO_RESTART);
        $this->status = $request->input(AlarmTypeColumnConstant::STATUS);
        $this->ignorableWeight = $request->input(AlarmTypeColumnConstant::IGNORABLE_WEIGHT);
        $this->visibleToCustomers = $request->input(AlarmTypeColumnConstant::VISIBLE_TO_CUSTOMERS);

        return $this;
    }

    public function toArray(): array
    {
        return [
            AlarmTypeColumnConstant::SEVERITY_LEVEL => $this->severityLevel,
            AlarmTypeColumnConstant::ALARM_CODE => $this->alarmCode,
            AlarmTypeColumnConstant::DESCRIPTION => $this->description,
            AlarmTypeColumnConstant::ACTUAL_CAUSE => $this->actualCause,
            AlarmTypeColumnConstant::POSSIBLE_CAUSE => $this->possibleCause,
            AlarmTypeColumnConstant::POTENTIAL_ACTIONS => $this->potentialActions,
            AlarmTypeColumnConstant::CAN_AUTO_RESTART => $this->canAutoRestart,
            AlarmTypeColumnConstant::STATUS => $this->status,
            AlarmTypeColumnConstant::IGNORABLE_WEIGHT => $this->ignorableWeight,
            AlarmTypeColumnConstant::VISIBLE_TO_CUSTOMERS => $this->visibleToCustomers,
        ];
    }
}
