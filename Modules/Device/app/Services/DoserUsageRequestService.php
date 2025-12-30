<?php

declare(strict_types=1);

namespace Modules\Device\Services;

use App\Exceptions\CustomException;
use App\Services\RequestServices\BaseRequestService;
use Modules\Device\Events\DoserUsageUpdated;
use Modules\Device\Http\Requests\DoserUsage\DoserUsageUpdateRequest;
use Modules\Device\Http\Resources\Device\DoserUsageResource;
use Modules\Device\Models\Concerns\ColumnConstants\DoserUsageColumnConstant;
use Modules\Device\Models\DoserUsage;
use Modules\Device\Repositories\DoserUsage\DoserUsageRepository;

class DoserUsageRequestService extends BaseRequestService
{
    public function __construct(
        protected DoserUsageRepository $doserUsageRepository
    ) {
        $this->jsonResource = new DoserUsageResource([]);
    }

    /**
     * @throws CustomException
     */
    public function updateDoserUsage(DoserUsageUpdateRequest $request, int $deviceId)
    {
        return $this->dbTransaction(closure: function () use ($deviceId, $request) {
            /** @var DoserUsage $doserUsage */
            $doserUsage = $this->doserUsageRepository->getFirstByKey(
                key: DoserUsageColumnConstant::DEVICE_ID,
                value: $deviceId
            );
            $oldValue = clone $doserUsage;
            $doserUsage->update($request->only([
                DoserusageColumnConstant::PUMP_SECOND,
                DoserUsageColumnConstant::WATER_IN_LITRE,
                DoserUsageColumnConstant::NUTRIENT_IN_LITRE,
                DoserUsageColumnConstant::DOSE_COUNT,
            ]));
            event(new DoserUsageUpdated($doserUsage, $oldValue));

            return $doserUsage;
        });
    }
}
