<?php

declare(strict_types=1);

namespace Modules\Site\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\ResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Site\Repositories\Site\SiteRepository;
use Modules\Site\Repositories\Site\SiteService;

/**
 * @SiteController
 */
class SiteController extends Controller
{
    use ResponseTrait;

    protected SiteRepository $repository;

    protected SiteService $service;

    public function __construct(SiteRepository $repository, SiteService $service)
    {
        $this->repository = $repository;
        $this->service = $service;
    }

    public function index(Request $request): JsonResponse
    {
        return $this->responseOk($this->service->getList($request));
    }

    public function siteDashboard(Request $request): JsonResponse
    {
        return $this->responseOk($this->service->getSiteDashboard($request));
    }

    public function show(Request $request, $id): JsonResponse
    {
        return $this->responseOk($this->service->getById($id, $request));
    }

    /**
     * @return JsonResponse
     */
    public function udoseSummary(Request $request, $id)
    {
        return $this->responseOk($this->service->getUdoseSummary($request, $id));
    }

    /**
     * @return JsonResponse
     */
    public function batterySolarVoltage(Request $request, $id)
    {
        return $this->responseOk($this->service->getBatterySolarVoltage($request, $id));
    }

    /**
     * @return JsonResponse
     */
    public function conductivity(Request $request, $id)
    {
        return $this->responseOk($this->service->getConductivitySummary($request, $id));
    }

    /**
     * @return JsonResponse
     */
    public function nutrientUsage(Request $request, $id)
    {
        return $this->responseOk($this->service->getNutrientUsageSummary($request, $id));
    }

    /**
     * @return JsonResponse
     */
    public function udoseRecordHours(Request $request, $id)
    {
        return $this->responseOk($this->service->getUdoseRecordHours($request, $id));
    }

    /**
     * @return JsonResponse
     */
    public function creditTypes()
    {
        return $this->responseOk($this->service->getCreditType());
    }

    public function alarmHistory(Request $request, $id): JsonResponse
    {
        return $this->responseOk($this->repository->getAlarmHistory($request, $id));
    }
}
