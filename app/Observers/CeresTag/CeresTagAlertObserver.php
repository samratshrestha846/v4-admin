<?php

namespace App\Observers\CeresTag;

use App\Mail\Cerestag\AlertMail;
use App\Models\CeresTag\CeresTagAlert;
use App\Models\ErrorLog;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Mail;
use Modules\Auth\Models\User;
use Modules\Customer\Models\CustomerProperty;

class CeresTagAlertObserver
{
    public function created(CeresTagAlert $ceresTagAlert): void
    {
        $ceresTagAlert->with([
            'customerProperty.customer.user' => function ($query) {
                $query->where('users.status', 1);
            },
        ]);
        if ($this->checkIfSendMessageAsPerSetting($ceresTagAlert)) {
            $this->sendMessage($ceresTagAlert->customerProperty->customer->user, $ceresTagAlert);
        }
    }

    private function checkIfSendMessageAsPerSetting(CeresTagAlert $ceresTagAlert): bool
    {
        try {
            /** @var CustomerProperty $customerProperty */
            $customerProperty = $ceresTagAlert->customerProperty;
            $ceresTagLatestAlert = CeresTagAlert::where('esn', $ceresTagAlert->esn)->where('alert_type',
                $ceresTagAlert->alert_type)->latest()->offset(1)->first();

            $lastAlertTimeStamp = $ceresTagLatestAlert ? Carbon::parse($ceresTagLatestAlert->alert_timestamp) : Carbon::yesterday();
            $alertTimeStamp = Carbon::parse($ceresTagAlert->alert_timestamp);

            if (property_exists($customerProperty->settings, 'ceres_tag')) {
                if ($customerProperty->settings->ceres_tag->{'enable_alert_type_'.$ceresTagAlert->alert_type}) {
                    /** If frequent alert is not enabled */
                    if (! $customerProperty->settings->ceres_tag->{'enable_frequent_alert_type_'.$ceresTagAlert->alert_type}) {
                        /** Send message if alert type has been created since last day */
                        if ($lastAlertTimeStamp->diffInDays($alertTimeStamp) >= 1) {
                            return true;
                        }

                        return false;
                    }
                    $timeDifferenceInMinutes = $lastAlertTimeStamp->diffInMinutes($alertTimeStamp);

                    /** Send message only if the time has been surpassed */
                    if ($timeDifferenceInMinutes >= $customerProperty->settings?->ceres_tag?->{'frequency_alert_type_'.$ceresTagAlert->alert_type}) {
                        return true;
                    }

                    return false;
                }

                return false;
            }

            return true;
        } catch (Exception $exception) {
            ErrorLog::query()->create([
                'error' => 'Failed to check if send message for cerestag alert: '.json_encode($ceresTagAlert).
                    ' with error: '.$exception->getMessage().' at '.$exception->getFile().' line '.
                    $exception->getLine(),
            ]);

            return false;
        }
    }

    private function sendMessage($users, $ceresTagAlert): void
    {
        /** @var User $user */
        foreach ($users as $user) {
            if ($user->isDITMember()) {
                Mail::to($user->email)->send(new AlertMail($user, $ceresTagAlert));
            }
        }
    }
}
