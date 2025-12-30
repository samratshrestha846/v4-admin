<?php

declare(strict_types=1);

namespace Modules\Setting\Http\Requests\UdoseStopReason;

use App\Concerns\DTO\RequestDTO;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Modules\Setting\Enums\UdoseStopReasonStatus;
use Modules\Setting\Models\Concerns\ColumnConstants\UdoseStopReasonColumnConstant;

class UdoseStopReasonRequestDTO implements RequestDTO
{
    public int $siteId;

    public string $reason;

    public ?string $notes = null;

    public ?Carbon $commandSentAt = null;

    public ?Carbon $acknowledgeAt = null;

    public UdoseStopReasonStatus $status = UdoseStopReasonStatus::PENDING;

    public int $userId;

    public function fromRequest(FormRequest|Request $request): UdoseStopReasonRequestDTO
    {
        $this->siteId = (int) $request->input(UdoseStopReasonColumnConstant::SITE_ID);
        $this->status = UdoseStopReasonStatus::from((int) $request->input(UdoseStopReasonColumnConstant::STATUS));
        $this->notes = $request->input(UdoseStopReasonColumnConstant::NOTES);
        $this->reason = $this->determineReason($this->status, $request->input(UdoseStopReasonColumnConstant::REASON));
        $this->commandSentAt = now();
        $this->userId = (int) auth()->user()->id;

        return $this;
    }

    private function determineReason(UdoseStopReasonStatus $status, ?string $inputReason): string
    {
        return $status === UdoseStopReasonStatus::STARTED ? 'Doser Started' : ($inputReason ?? '');
    }

    public function toArray(): array
    {
        return [
            UdoseStopReasonColumnConstant::SITE_ID => $this->siteId,
            UdoseStopReasonColumnConstant::REASON => $this->reason,
            UdoseStopReasonColumnConstant::NOTES => $this->notes,
            UdoseStopReasonColumnConstant::STATUS => $this->status,
            UdoseStopReasonColumnConstant::COMMAND_SENT_AT => $this->commandSentAt,
            UdoseStopReasonColumnConstant::ACKNOWLEDGE_AT => $this->acknowledgeAt,
            UdoseStopReasonColumnConstant::USER_ID => $this->userId,
        ];
    }
}
