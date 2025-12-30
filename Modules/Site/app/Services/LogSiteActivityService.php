<?php

namespace Modules\Site\Services;

use App\Constants\SiteActivityConstant;
use Modules\Site\Models\SiteActivity;

/**
 * @LogSiteActivityService
 */
class LogSiteActivityService
{
    public int $siteId;

    public string $key;

    public mixed $value;

    public mixed $oldValue;

    public int $userId;

    public static function factory(
        int $siteId,
        int $userId,
        string $key,
        mixed $value = null,
        mixed $oldValue = null
    ): static {
        $service = new static;
        $service->siteId = $siteId;
        $service->key = $key;
        $service->value = $value;
        $service->oldValue = $oldValue;
        $service->userId = $userId;

        return $service;
    }

    public function logActivity(): int
    {
        return match ($this->key) {
            'udose_action' => $this->logUdoseAction(),
            'reboot_communication_modem' => $this->saveActivityLog(SiteActivityConstant::REBOOT_COMMUNICATION_MODEM),
            'reboot_board' => $this->saveActivityLog(SiteActivityConstant::REBOOT_CONTROL_BOARD),
            'update_location' => $this->saveActivityLog(SiteActivityConstant::UPDATE_LOCATION),
            'demand_message_packet' => $this->saveActivityLog(SiteActivityConstant::DEMAND_MESSAGE_PACKET),
            'prime_doser' => $this->saveActivityLog(SiteActivityConstant::PRIME_DOSER),
            'clear_alarm' => $this->saveActivityLog(SiteActivityConstant::CLEAR_ALARM),
            default => $this->logUpdateSetting(),
        };
    }

    public function logUdoseAction(): int
    {
        if ($this->value) {
            $type = SiteActivityConstant::START;
        } else {
            $type = SiteActivityConstant::STOP;
        }

        return $this->saveActivityLog($type);
    }

    public function saveActivityLog(string $type, ?array $detail = null): int
    {
        /** @var SiteActivity $activity */
        $activity = SiteActivity::query()->create([
            'site_id' => $this->siteId,
            'type' => $type,
            'detail' => $detail,
            'user_id' => $this->userId,
            'forward_status' => 'Sending in Queue',
        ]);

        return $activity->id;
    }

    public function logUpdateSetting(): int
    {
        $detail = [
            'key' => $this->key,
            'old_value' => $this->oldValue,
            'new_value' => $this->value,
        ];

        return $this->saveActivityLog(SiteActivityConstant::UPDATE_SETTING, $detail);
    }
}
