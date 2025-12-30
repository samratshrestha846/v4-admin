<?php

declare(strict_types=1);

namespace Modules\Site\Observers;

use App\AppConstants;
use App\AwsWrapper;
use App\Models\Concerns\ColumnConstants\SiteLocationColumnConstant;
use App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant;
use App\Models\Scopes\CustomerPropertyScope;
use Illuminate\Support\Facades\App;
use Modules\Auth\Http\Resources\User\UserShortResource;
use Modules\Auth\Models\User;
use Modules\Site\Models\Site;
use Modules\Site\Models\SiteLocation;

class SiteObserver
{
    public function creating(Site $site): void
    {
        /** @var string $lastSiteNumber */
        $lastSiteNumber = $site->withoutGlobalScope(CustomerPropertyScope::class)->select('site_number')->orderByDesc('id')->first()?->site_number ?: 0;
        $lastSiteNumber .= '';
        $serialNumber = substr($lastSiteNumber, (4 - strlen($lastSiteNumber))) ?: 0;

        if (strrpos($lastSiteNumber, date('ym')) === 0) {
            $site->site_number = (int) (date('ym').($serialNumber + 1));

            return;
        }

        $site->site_number = (int) (date('ym').'1');
    }

    /**
     * Handle the Site "created" event.
     */
    public function created(Site $site): void
    {
        if ((bool) $site->getAttribute(SiteColumnConstant::DEVICE_ID)) {
            $this->fetchSiteDeviceData($site);
            $this->fetchSiteDeviceData($site, 'demand_message_packet', '20');
            $this->createLocationRecord($site);
        }
    }

    private function fetchSiteDeviceData(
        Site $site,
        string $action = 'update_location',
        string $value = 'update_location'
    ): void {
        $payload = [
            'type' => 'device',
            'gateway_modem_number' => $site->device?->getAttribute('gateway_modem_number'),
            'action' => $action,
            'value' => $value,
        ];

        if ($payload['gateway_modem_number']) {
            App::make(AwsWrapper::class)->push(AppConstants::UDOSE_CHANGE_SETTING_KEY, $payload);
        }
    }

    private function createLocationRecord(Site $site, string $action = SiteLocation::ACTION_INSTALLED, $deviceId = null): void
    {
        /** @var User $user */
        $user = UserShortResource::make(auth()->user());
        SiteLocation::query()->create([
            SiteLocationColumnConstant::SITE_ID => $site->id,
            SiteLocationColumnConstant::DEVICE_ID => $deviceId ?: $site->device_id,
            SiteLocationColumnConstant::LATITUDE => $site->latitude,
            SiteLocationColumnConstant::LONGITUDE => $site->longitude,
            SiteLocationColumnConstant::ACTION => $action,
            SiteLocationColumnConstant::MSG_ORIGINAL_DATE => $site->location_updated_at,
            SiteLocationColumnConstant::PERFORMER => UserShortResource::make(auth()?->user() ?: null),
        ]);
    }

    /**
     * Handle the Site "updated" event.
     */
    public function updated(Site $site): void
    {
        $this->handleDeviceUpdate($site);
        $this->handleLocationUpdates($site);
    }

    private function handleDeviceUpdate(Site $site): void
    {
        if (is_null($site->getAttribute(SiteColumnConstant::DEVICE_ID)) && $site->getOriginal(SiteColumnConstant::DEVICE_ID)) {
            $this->createLocationRecord($site, SiteLocationColumnConstant::ACTION_REMOVED,
                $site->getOriginal(SiteColumnConstant::DEVICE_ID));
        }

        if ($site->getAttribute(SiteColumnConstant::DEVICE_ID) && $site->wasChanged(SiteColumnConstant::DEVICE_ID)) {
            $this->fetchSiteDeviceData($site, 'demand_message_packet', '20');
            if (is_null($site->getOriginal(SiteLocation::DEVICE_ID))) {
                $this->createLocationRecord($site);
            }
            if (! is_null($site->getOriginal(SiteLocationColumnConstant::DEVICE_ID))) {
                $this->createLocationRecord($site, SiteLocationColumnConstant::ACTION_REMOVED,
                    $site->getOriginal(SiteColumnConstant::DEVICE_ID));
                $this->createLocationRecord($site, SiteLocationColumnConstant::ACTION_INSTALLED,
                    $site->getAttribute(SiteColumnConstant::DEVICE_ID));
            }
        }
    }

    private function handleLocationUpdates(Site $site): void
    {
        if (! $site->wasChanged(SiteColumnConstant::DEVICE_ID) && ($site->wasChanged(SiteColumnConstant::LONGITUDE) || $site->wasChanged(SiteColumnConstant::LATITUDE))) {
            $this->createLocationRecord($site);
        }
    }
}
