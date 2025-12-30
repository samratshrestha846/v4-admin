<?php

namespace App\Http\Requests\SiteFollowUp;

use App\Concerns\DTO\RequestDTO;
use App\Models\Concerns\ColumnConstants\SiteFollowUpColumnConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class SiteFollowUpRequestDTO implements RequestDTO
{
    public int $siteId;

    public ?string $siteClass;

    public ?int $runOutDaysCalculated;

    public ?string $generalNote;

    public ?string $rainGauzeNote;

    public ?string $reviewNote;

    public string $status;

    public ?Carbon $lastFillDetected;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->siteId = $request->input(SiteFollowUpColumnConstant::SITE_ID);
        $this->siteClass = $request->input(SiteFollowUpColumnConstant::SITE_CLASS);
        $this->runOutDaysCalculated = $request->input(SiteFollowUpColumnConstant::RUNOUT_DAYS_CALCULATED);
        $this->generalNote = $request->input(SiteFollowUpColumnConstant::GENERAL_NOTE);
        $this->rainGauzeNote = $request->input(SiteFollowUpColumnConstant::RAINGAUZE_NOTE);
        $this->reviewNote = $request->input(SiteFollowUpColumnConstant::REVIEW_NOTE);
        $this->status = $request->input(SiteFollowUpColumnConstant::STATUS);
        $this->lastFillDetected = $request->input(SiteFollowUpColumnConstant::LAST_FILL_DETECTED) ? Carbon::parse($request->input(SiteFollowUpColumnConstant::LAST_FILL_DETECTED)) : null;

        return $this;
    }

    /**
     * Convert the DTO to an array.
     *
     * @return array<string, string|int|Carbon|null>
     */
    public function toArray(): array
    {
        return [
            SiteFollowUpColumnConstant::SITE_ID => $this->siteId,
            SiteFollowUpColumnConstant::SITE_CLASS => $this->siteClass,
            SiteFollowUpColumnConstant::RUNOUT_DAYS_CALCULATED => $this->runOutDaysCalculated,
            SiteFollowUpColumnConstant::GENERAL_NOTE => $this->generalNote,
            SiteFollowUpColumnConstant::RAINGAUZE_NOTE => $this->rainGauzeNote,
            SiteFollowUpColumnConstant::REVIEW_NOTE => $this->reviewNote,
            SiteFollowUpColumnConstant::STATUS => $this->status,
            SiteFollowUpColumnConstant::LAST_FILL_DETECTED => $this->lastFillDetected,
        ];
    }
}
