<?php

namespace Modules\Horticulture\Observers;

use App\AppConstants;
use App\AwsWrapper;
use Illuminate\Support\Facades\App;
use Modules\Horticulture\Models\Concerns\Enums\UDoseAgSessionCommandType;
use Modules\Horticulture\Models\UDoseAgSessionCommand;

class UDoseAgSessionCommandObserver
{
    /**
     * Handle the UDoseAgSessionCommand "created" event.
     */
    public function created(UDoseAgSessionCommand $uDoseAgSessionCommand): void
    {
        $uDoseAgSessionCommand->load('udoseAg.device');
        $this->startSessionRequest($uDoseAgSessionCommand);
        $this->stopSessionRequest($uDoseAgSessionCommand);
    }

    private function startSessionRequest(UDoseAgSessionCommand $uDoseAgSessionCommand): void
    {
        if ($uDoseAgSessionCommand->type === UDoseAgSessionCommandType::START->value) {
            $uDoseAgCommandParameters['command_parameters'] = $uDoseAgSessionCommand->command_parameters;
            $uDoseAgCommandParameters['gateway_modem_number'] = $uDoseAgSessionCommand->udoseAg?->device?->gateway_modem_number;
            $uDoseAgCommandParameters['telemetry'] = $uDoseAgSessionCommand->udoseAg?->device?->telemetry;
            $uDoseAgCommandParameters['action'] = 'start_stop_udose_ag';
            $uDoseAgCommandParameters['value'] = 10;
            $uDoseAgCommandParameters['udose_ag_session_command_id'] = $uDoseAgSessionCommand->id;

            $this->createUDoseSiteActivity($uDoseAgSessionCommand);

            App::make(AwsWrapper::class)->push(AppConstants::UDOSE_AG_CHANGE_SETTING, $uDoseAgCommandParameters);
        }
    }

    private function stopSessionRequest(UDoseAgSessionCommand $uDoseAgSessionCommand)
    {
        if ($uDoseAgSessionCommand->type === UDoseAgSessionCommandType::START->value) {
            $uDoseAgCommandParameters = ['gateway_modem_number' => $uDoseAgSessionCommand->udoseAg?->device?->gateway_modem_number];
            $uDoseAgCommandParameters['value'] = 0;
            $uDoseAgCommandParameters['action'] = 'start_stop_udose_ag';
            $uDoseAgCommandParameters['udose_ag_session_command_id'] = $uDoseAgSessionCommand->id;

            $this->createUDoseSiteActivity($uDoseAgSessionCommand);
            App::make(AwsWrapper::class)->push(AppConstants::UDOSE_AG_CHANGE_SETTING, $uDoseAgCommandParameters);
        }
    }

    private function createUDoseSiteActivity(UDoseAgSessionCommand $uDoseAgSessionCommand)
    {
        $uDoseAgSessionCommand->udoseAgSiteActivity()->create(
            [
                'udose_ag_id' => $uDoseAgSessionCommand->udose_ag_id,
                'user_id' => auth()->id(),
                'type' => $uDoseAgSessionCommand->type,
                'forward_message_id' => 0,
                'status' => 1,
            ]
        );
    }
}
