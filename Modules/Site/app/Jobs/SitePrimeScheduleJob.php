<?php

namespace Modules\Site\Jobs;

use App\AppConstants;
use App\Enums\SettingKey;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Request;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Modules\Auth\Models\Concerns\ColumnConstants\UserColumnConstant;
use Modules\Auth\Models\User;
use Modules\Site\Models\SitePrimeSchedule;
use Modules\Site\Repositories\Udose\UdoseInterface;
use Throwable;

class SitePrimeScheduleJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private UdoseInterface $udoseRepository;

    public function __construct(UdoseInterface $udoseRepository)
    {
        $this->udoseRepository = $udoseRepository;
    }

    /**
     * @throws Exception
     */
    public function handle(): void
    {
        // Get current time in Australia/Brisbane
        $nowBrisbane = now(AppConstants::TIMEZONE_BRISBANE)->format('H:i');
        // Fetch schedules that match current time in Brisbane
        $schedules = SitePrimeSchedule::query()->where('schedule_time', $nowBrisbane)->get();
        // pull user id from dit ag tech bot
        $user = User::query()->where(UserColumnConstant::EMAIL, 'agtechdit@gmail.com')->first();
        if (! $user) {
            throw new Exception('User not found');
        }
        foreach ($schedules as $schedule) {
            $siteId = $schedule->site_id;
            Log::info("Running SitePrimeScheduleJob at Brisbane time: {$nowBrisbane}, for sites: {$siteId}");
            $consoleRequest = new Request;
            $consoleRequest->replace([
                'key' => SettingKey::PRIME_DOSER->value,
                'value' => 1,
            ]);
            try {
                Auth::setUser($user);
                $this->udoseRepository->updateSetting($consoleRequest, $siteId);
                Log::info("Prime doser updated for site {$siteId}.");
            } catch (Throwable $e) {
                Log::critical($e);
                Log::error("Failed to update prime setting for site {$siteId}: ".$e->getMessage());
            }
        }
    }

    public function failed(Throwable $exception): void
    {
        Log::error('SitePrimeScheduleJob failed: '.$exception->getMessage());
    }
}
