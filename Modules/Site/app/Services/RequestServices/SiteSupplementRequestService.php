<?php

namespace Modules\Site\Services\RequestServices;

use App\AppConstants;
use App\AwsWrapper;
use App\Enums\SettingKey;
use App\Exceptions\BaseException;
use App\Exceptions\CustomException;
use App\Models\Supplement;
use App\Services\RequestServices\BaseRequestService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;
use Modules\Auth\Models\User;
use Modules\Site\Http\Requests\SiteSupplement\SiteSupplementListRequestDTO;
use Modules\Site\Http\Requests\SiteSupplement\SiteSupplementRequestDTO;
use Modules\Site\Http\Responses\UdoseSites\SiteSupplementResource;
use Modules\Site\Models\SiteActivity;
use Modules\Site\Models\UdoseRecordSetting;
use Modules\Site\Models\UDoseSite;
use Modules\Site\Repositories\Site\SiteSupplementRepositoryInterface;
use Modules\Site\Repositories\Site\UDoseSiteRepositoryInterface;
use Modules\Site\Services\LogSiteActivityService;

class SiteSupplementRequestService extends BaseRequestService
{
    public function __construct(
        protected SiteSupplementRepositoryInterface $siteSupplementRepository,
        protected UdoseSiteRepositoryInterface $doseSiteRepository,
        protected AwsWrapper $awsWrapper,
    ) {
        $this->jsonResource = new SiteSupplementResource([]);
    }

    public function list(SiteSupplementListRequestDTO $siteSupplementListRequestDTO): LengthAwarePaginator
    {
        return $this->paginationToResource($this->siteSupplementRepository->getPaginated($siteSupplementListRequestDTO->pageSize,
            function (Builder $builder) use ($siteSupplementListRequestDTO) {
                $builder->forSiteId($siteSupplementListRequestDTO->siteId)
                    ->forDateRange($siteSupplementListRequestDTO->dateFrom, $siteSupplementListRequestDTO->dateTo);
            }));

    }

    /**
     * @throws CustomException
     */
    public function create(
        SiteSupplementRequestDTO $siteSupplementRequestDTO,
        array $nutrients = []
    ): Model|JsonResource {
        /** @var UDoseSite $site */
        $site = $this->doseSiteRepository->getById($siteSupplementRequestDTO->siteId);

        $this->updateSupplementDensity($site->id, $siteSupplementRequestDTO, $nutrients);

        foreach ($nutrients as $nutrient) {
            $nutrient['site_id'] = $site->id;
        }

        return $this->toJsonResource(
            $this->dbTransaction(function () use ($siteSupplementRequestDTO, $site, $nutrients) {
                $site->siteSupplements()->create($siteSupplementRequestDTO->toArray());
                $siteSupplement = $site->siteSupplement;
                if ($nutrients) {
                    $siteSupplement->nutrients()->createMany($nutrients);
                }

                return $siteSupplement;
            }));

    }

    public function getById(int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->siteSupplementRepository->getById($id));
    }

    private function updateSupplementDensity(int $siteId, SiteSupplementRequestDTO $requestDTO, array $nutrients = []): void
    {
        /** @var User $user */
        $user = Auth::user();
        $key = SettingKey::NEW_NUTRIENT_SELECTION->value;
        $udoseSetting = $this->getLatestUdoseSetting($siteId);
        $density = $this->calculateDensity($requestDTO, $nutrients);
        /**
         * set 86 (combined nutrient setting) to new value: 999991320 >>>  99, 999, 1320 - only density matters (for pressure level sensor)
         * $supplementId(99).$concentration(999).$density
         */
        $newValue = "99999$density";
        $activityId = LogSiteActivityService::factory($siteId, $user->id, $key, $newValue)->logActivity();

        $data = [
            'site_id' => $siteId,
            'action' => $key,
            'value' => $newValue,
            'activity_id' => $activityId,
        ];

        $this->pushToAwsQueue($udoseSetting, $data, $activityId);
    }

    private function getLatestUdoseSetting(int $siteId): UdoseRecordSetting
    {
        $udoseSetting = UdoseRecordSetting::query()
            ->where('site_id', $siteId)
            ->orderByDesc('id')
            ->latest()
            ->first();

        if (! $udoseSetting) {
            throw new BaseException('Setting not found');
        }

        return $udoseSetting;
    }

    private function calculateDensity(SiteSupplementRequestDTO $requestDTO, array $nutrients): int
    {
        if (empty($nutrients)) {
            return $this->getSupplementDensity($requestDTO->supplementId);
        }

        $totalMass = 0;
        $finalVolume = $requestDTO->finalSolutionVolume;
        $primarySupplementDensity = $this->getSupplementDensity($requestDTO->supplementId);
        $traceSupplementVolume = $this->calculateTraceSupplementVolume($nutrients);

        foreach ($nutrients as $nutrient) {
            $totalMass += $this->getSupplementDensity($nutrient['supplement_id']) * $nutrient['volume_in_liter'];
        }
        $primarySupplementVolume = $finalVolume - $traceSupplementVolume;
        $totalMass += $primarySupplementDensity * $primarySupplementVolume;

        return (int) ($totalMass / $finalVolume);
    }

    private function getSupplementDensity(int $supplementId): int
    {
        /** @var Supplement $supplement */
        $supplement = Supplement::query()->find($supplementId);

        return (int) $supplement->density;
    }

    private function calculateTraceSupplementVolume(array $nutrients): float
    {
        return collect($nutrients)->sum('volume_in_liter');
    }

    private function pushToAwsQueue(UdoseRecordSetting $udoseSetting, array $data, int $activityId): void
    {
        if ($udoseSetting->telemetry_major_version < 7) {
            return;
        }

        $queueId = $this->awsWrapper->push(AppConstants::UDOSE_CHANGE_SETTING_KEY, $data);

        if ($queueId) {
            SiteActivity::query()->where('id', $activityId)->update([
                'status' => 1,
                'forward_status' => 'Queued',
            ]);
        } else {
            throw new BaseException('Update command sending failed.');
        }
    }
}
