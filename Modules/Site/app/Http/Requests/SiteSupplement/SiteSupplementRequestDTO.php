<?php

declare(strict_types=1);

namespace Modules\Site\Http\Requests\SiteSupplement;

use App\Concerns\DTO\RequestDTO;
use App\Models\Concerns\ColumnConstants\SiteSupplementColumnConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class SiteSupplementRequestDTO implements RequestDTO
{
    public int $siteId;

    public int $supplementId;

    public ?int $bulkBagWeightInKg;

    public ?int $finalSolutionVolume;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->siteId = (int) $request->input(SiteSupplementColumnConstant::SITE_ID);
        $this->supplementId = (int) $request->input(SiteSupplementColumnConstant::SUPPLEMENT_ID);
        $this->bulkBagWeightInKg = $request->input(SiteSupplementColumnConstant::BULK_BAG_WEIGHT_IN_KG) ? (int) $request->input(SiteSupplementColumnConstant::BULK_BAG_WEIGHT_IN_KG) : null;
        $this->finalSolutionVolume = $request->input(SiteSupplementColumnConstant::FINAL_SOLUTION_VOLUME) ? (int) $request->input(SiteSupplementColumnConstant::FINAL_SOLUTION_VOLUME) : null;

        return $this;
    }

    public function toArray(): array
    {
        return [
            SiteSupplementColumnConstant::SITE_ID => $this->siteId,
            SiteSupplementColumnConstant::SUPPLEMENT_ID => $this->supplementId,
            SiteSupplementColumnConstant::BULK_BAG_WEIGHT_IN_KG => $this->bulkBagWeightInKg,
            SiteSupplementColumnConstant::FINAL_SOLUTION_VOLUME => $this->finalSolutionVolume,
        ];
    }
}
