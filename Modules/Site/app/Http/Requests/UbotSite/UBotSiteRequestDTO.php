<?php

declare(strict_types=1);

namespace Modules\Site\Http\Requests\UbotSite;

use App\Constants\Constants;
use App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Modules\Site\Http\Requests\SiteCreateRequestDTO;

class UBotSiteRequestDTO extends SiteCreateRequestDTO
{
    public function fromRequest(FormRequest|Request $request): self
    {
        parent::fromRequest($request);
        $this->installationType = $request->input(SiteColumnConstant::INSTALLATION_TYPE,
            Constants::CONFIGURATION_UBOT);

        return $this;
    }
}
