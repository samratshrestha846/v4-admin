<?php

declare(strict_types=1);

namespace Modules\Device\Http\Requests\Device;

use App\Constants\Constants;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class DeviceListRequestDTO
{
    public ?int $pageSize;

    public ?string $search;

    public ?string $telemetry;

    public ?int $config;

    public ?int $stock;

    public ?string $action;

    public ?bool $isTestSite;

    public ?int $deviceId;

    public ?string $deviceType;

    public ?array $tagIds;

    public ?Carbon $asOfDate;

    public ?string $variant;

    public ?bool $isRefurbished;

    public ?bool $hasTelemetry;

    public ?bool $hasFlowMeter;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->pageSize = (int) $request->input('page_size', Constants::DEFAULT_PAGE_SIZE);
        $this->search = (string) $request->input('search');
        $this->telemetry = (string) $request->input('telemetry');
        $this->config = $request->has('config') ? (int) $request->input('config') : null;
        $this->action = (string) $request->input('action');
        $this->isTestSite = $request->has('is_test_site') ? $request->boolean('is_test_site') : null;
        $this->deviceId = $request->has('device_id') ? (int) $request->input('device_id') : null;
        $this->deviceType = (string) $request->input('device_type');
        $this->stock = $request->input('stock') ? (int) $request->input('stock') : null;
        $this->tagIds = is_null($request->input('tag_ids')) ? null : json_decode($request->input('tag_ids'));

        if ($request->input('as_of_date')) {
            $this->asOfDate = Carbon::createFromFormat('Y-m-d', $request->input('as_of_date'));
        }
        $this->variant = (string) $request->input('variant');
        $this->isRefurbished = $request->has('is_refurbished') ? $request->boolean('is_refurbished') : null;
        $this->hasTelemetry = $request->has('has_telemetry') ? $request->boolean('has_telemetry') : null;
        $this->hasFlowMeter = $request->has('has_flow_meter') ? $request->boolean('has_flow_meter') : null;

        return $this;
    }
}
