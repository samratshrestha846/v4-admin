<?php

namespace App\Http\Controllers\AssetUsageReport;

use App\Exports\ExportAssetUsageReport;
use App\Http\Controllers\Controller;
use App\Http\Requests\AssetUsageReport\AssetUsageReportRequest;
use App\Http\Requests\AssetUsageReport\AssetUsageReportRequestDTO;
use App\Services\RequestServices\AssetUsageReportService;
use Carbon\Carbon;
use Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AssetUsageReportController extends Controller
{
    public function __construct(protected AssetUsageReportService $service) {}

    public function export(AssetUsageReportRequest $request): BinaryFileResponse
    {
        $requestDTO = new AssetUsageReportRequestDTO(
            reportDate: $request->input('report_date'),
            customer_id: $request->input('customer_id'),
            customer_property_id: $request->input('customer_property_id'),
        );
        $assets = $this->service->getAssets($requestDTO);

        return Excel::download(
            export: new ExportAssetUsageReport($assets),
            fileName: 'assets_usage_report_'.Carbon::now()->format('Ymd_His').'.xlsx',
            writerType: \Maatwebsite\Excel\Excel::XLSX);
    }
}
