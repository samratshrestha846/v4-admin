<?php

namespace Modules\Site\Services;

use App\Constants\Constants;
use App\Constants\PermissionConstants;
use App\Constants\RoleConstants;
use App\Exceptions\CustomException;
use App\Exceptions\UnauthorizedException;
use App\Services\RequestServices\BaseRequestService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;
use Modules\Auth\Models\User;
use Modules\Site\Http\Requests\SiteCreateRequestDTO;
use Modules\Site\Http\Responses\UdoseMini\UdoseMiniListResource;
use Modules\Site\Http\Responses\UdoseSites\SiteResource;
use Modules\Site\Http\Responses\UdoseSites\SiteShortResource;
use Modules\Site\Http\Responses\UdoseSites\UdoseDetailResource;
use Modules\Site\Http\Responses\UdoseSites\UdoseListResource;
use Modules\Site\Models\Site;
use Modules\Site\Repositories\Site\V1\SiteInterface;
use Modules\Site\Repositories\Udose\UdoseInterface;
use Modules\Site\Repositories\UdoseMini\UdoseMiniInterface;

/**
 * @SiteService
 */
class SiteService extends BaseRequestService
{
    public function __construct(
        protected SiteInterface $siteInterface,
        protected UdoseInterface $udoseInterface,
        protected UdoseMiniInterface $udoseMiniInterface
    ) {}

    public function getList(Request $request): AnonymousResourceCollection
    {
        if ($request->get('device_type') === Constants::CONFIGURATION_UDOSE) {
            $this->userHasPermissionTo(PermissionConstants::PERMISSION_READ_UDOSE);

            return UdoseListResource::collection($this->udoseInterface->getList($request));
        }

        if ($request->get('device_type') === Constants::CONFIGURATION_UDOSE_MINI) {
            $this->userHasPermissionTo(PermissionConstants::PERMISSION_READ_UDOSE_MINI);

            return UdoseMiniListResource::collection($this->udoseMiniInterface->getList($request));
        }

        return SiteResource::collection($this->siteInterface->getList($request));
    }

    public function userHasPermissionTo($permission): void
    {
        /** @var User $user */
        $user = Auth::user();
        if ($user->cant($permission)) {
            throw new UnauthorizedException;
        }
    }

    public function getDetail(Request $request, $id): mixed
    {
        if ($request->get('device_type') === Constants::CONFIGURATION_UDOSE) {
            $this->userHasPermissionTo(PermissionConstants::PERMISSION_READ_UDOSE);

            return new UdoseDetailResource($this->udoseInterface->getDetail($request, $id));
        }

        if ($request->get('device_type') === Constants::CONFIGURATION_UDOSE_MINI) {
            $this->userHasPermissionTo(PermissionConstants::PERMISSION_READ_UDOSE_MINI);

            return new UdoseMiniListResource($this->udoseMiniInterface->getDetail($request, $id));
        }

        return new UdoseDetailResource($this->udoseInterface->getDetail($request, $id));
    }

    /**
     * @throws CustomException
     */
    public function update(SiteCreateRequestDTO $requestDTO, $id): JsonResource
    {
        $deviceType = $requestDTO->installationType;

        if ($deviceType === Constants::CONFIGURATION_UDOSE) {
            $this->userHasPermissionTo(PermissionConstants::PERMISSION_UPDATE_UDOSE);

            return new UdoseDetailResource(
                $this->dbTransaction(function () use ($requestDTO, $id) {
                    $site = $this->udoseInterface->update($requestDTO->toArray(), $id);
                    $this->syncSiteSetting($site);

                    return $site;
                })
            );
        }

        if ($deviceType === Constants::CONFIGURATION_UDOSE_MINI) {
            $this->userHasPermissionTo(PermissionConstants::PERMISSION_UPDATE_UDOSE_MINI);

            return new UdoseMiniListResource($this->udoseMiniInterface->update($requestDTO->toArray(), $id));
        }

        return new SiteResource($this->siteInterface->update($requestDTO->toArray(), $id));
    }

    private function syncSiteSetting(Site $site): void
    {
        $siteSettings = request()->input('site_settings');
        foreach ($siteSettings as $siteSetting) {
            $site->siteSettings()->updateOrCreate(['key' => $siteSetting['key'], 'site_id' => $site->id],
                ['value' => $siteSetting['value']]);
        }
    }

    /**
     * @throws CustomException
     */
    public function create(SiteCreateRequestDTO $requestDTO): JsonResource
    {
        if ($requestDTO->installationType === Constants::CONFIGURATION_UDOSE) {
            $this->userHasPermissionTo(PermissionConstants::PERMISSION_CREATE_UDOSE);

            return new UdoseDetailResource(
                $this->dbTransaction(function () use ($requestDTO) {
                    return $this->udoseInterface->create($requestDTO->toArray());
                })
            );
        }

        if ($requestDTO->installationType === Constants::CONFIGURATION_UDOSE_MINI) {
            $this->userHasPermissionTo(PermissionConstants::PERMISSION_CREATE_UDOSE_MINI);

            return new UdoseMiniListResource($this->udoseMiniInterface->create($requestDTO->toArray()));
        }

        return new SiteResource($this->siteInterface->create($requestDTO->toArray()));
    }

    public function checkSubscription(Request $request): bool
    {
        /** @var User $user */
        $user = Auth::user();
        $isSubscribed = true;
        if ($user->hasAnyRole(RoleConstants::ROLE_CUSTOMER, RoleConstants::ROLE_STATION_MANAGER)) {
            $subscribedProduct = $user->customer->subscribed_products;
            if (in_array($request->get('device_type'), $subscribedProduct, true)) {
                $isSubscribed = true;
            } else {
                $isSubscribed = false;
            }
        }

        return $isSubscribed;
    }

    public function getDropdown(): AnonymousResourceCollection
    {
        return SiteShortResource::collection($this->siteInterface->getDropdown());
    }
}
