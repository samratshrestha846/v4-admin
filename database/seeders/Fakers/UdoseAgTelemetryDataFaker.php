<?php

namespace Database\Seeders\Fakers;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Modules\Horticulture\Models\ArmedMessage;
use Modules\Horticulture\Models\Concerns\ColumnConstants\ArmedMessageColumnConstant;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UdoseAgEndOfRunColumnConstant;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UdoseAgRunningVolumeColumnConstant;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UdoseAgSessionSummaryColumnConstant;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UdoseAgStartMessageColumnConstant;
use Modules\Horticulture\Models\UDoseAg;
use Modules\Horticulture\Models\UdoseAgEndOfRun;
use Modules\Horticulture\Models\UdoseAgRunningVolume;
use Modules\Horticulture\Models\UdoseAgSessionSummary;
use Modules\Horticulture\Models\UdoseAgStartMessage;
use Random\RandomException;
use Throwable;

class UdoseAgTelemetryDataFaker extends Seeder
{
    /**
     * @throws RandomException
     * @throws Throwable
     */
    public function run(): void
    {

        /** @var Collection<int, UDoseAg> $udoseAgs */
        $udoseAgs = UDoseAg::query()->whereNotNull('device_id')->orderByDesc('id')->limit(5)->get();

        foreach ($udoseAgs as $udoseAg) {
            $this->cleanupOldRecords($udoseAg);
            $this->seedSessionsForAg($udoseAg);
        }
    }

    private function cleanupOldRecords(UDoseAg $udoseAg): void
    {
        $oneMonthAgo = now()->subMonth();

        ArmedMessage::query()
            ->where(ArmedMessageColumnConstant::UDOSE_AG_ID, $udoseAg->id)
            ->where(ArmedMessageColumnConstant::MESSAGE_DATE, '<', $oneMonthAgo)
            ->delete();

        UdoseAgStartMessage::query()
            ->where(UdoseAgStartMessageColumnConstant::UDOSE_AG_ID, $udoseAg->id)
            ->where(UdoseAgStartMessageColumnConstant::MESSAGE_DATE, '<', $oneMonthAgo)
            ->delete();

        UdoseAgRunningVolume::query()
            ->where(UdoseAgRunningVolumeColumnConstant::UDOSE_AG_ID, $udoseAg->id)
            ->where(UdoseAgRunningVolumeColumnConstant::MESSAGE_DATE, '<', $oneMonthAgo)
            ->delete();

        UdoseAgEndOfRun::query()
            ->where(UdoseAgEndOfRunColumnConstant::UDOSE_AG_ID, $udoseAg->id)
            ->where(UdoseAgEndOfRunColumnConstant::MESSAGE_DATE, '<', $oneMonthAgo)
            ->delete();
    }

    /**
     * @throws RandomException|Throwable
     */
    private function seedSessionsForAg(UDoseAg $udoseAg): void
    {
        $noOfSessions = random_int(1, 3);
        $baseTime = now();

        for ($i = 0; $i < $noOfSessions; $i++) {
            $sessionId = $i + 1;
            $sessionTime = $baseTime->copy();

            DB::transaction(function () use ($udoseAg, $sessionId, $sessionTime) {
                $armedMessage = $this->getArmedData($sessionId, $sessionTime);
                $this->createArmedMessage($udoseAg, $armedMessage);

                $this->createStartMessage($udoseAg, $this->getStartMessage($sessionId, $sessionTime));

                $fertigationVolumeLitre = $armedMessage[ArmedMessageColumnConstant::FERTIGATION_VOLUME_LITRES];
                $fertigationDurationMinutes = $armedMessage[ArmedMessageColumnConstant::FERTIGATION_DURATION_MINUTES];

                $runningVolumeMessages = $this->getRunningVolumeData(
                    $sessionTime,
                    $sessionId,
                    $udoseAg->id,
                    $fertigationVolumeLitre,
                    $fertigationDurationMinutes
                );

                $this->createRunningVolume($runningVolumeMessages);

                $this->createEndOfRun(
                    $udoseAg,
                    $this->getEndOfRunMessage($sessionId, $sessionTime->addMinutes($fertigationDurationMinutes))
                );
            });
        }

    }

    /** @throws RandomException */
    private function getArmedData(int $sessionId, Carbon $startedTime): array
    {
        return [
            ArmedMessageColumnConstant::SESSION_ID => $sessionId,
            ArmedMessageColumnConstant::MESSAGE_DATE => $startedTime->toDateTimeString(),
            ArmedMessageColumnConstant::MINIMUM_FLOWRATE => random_int(1, 3),
            ArmedMessageColumnConstant::PREFERT_MINUTES => random_int(5, 20),
            ArmedMessageColumnConstant::PREFERT_UNITS => 'l',
            ArmedMessageColumnConstant::PREFERT_VOLUME => random_int(500, 2000),
            ArmedMessageColumnConstant::FERTIGATION_DURATION_MINUTES => random_int(50, 100),
            ArmedMessageColumnConstant::FERTIGATION_VOLUME_LITRES => random_int(1000, 5000),
        ];
    }

    private function createArmedMessage(UDoseAg $udoseAg, array $armedMessage): void
    {
        $armedMessage = ArmedMessage::create([
            ArmedMessageColumnConstant::UDOSE_AG_ID => $udoseAg->id,
            ...$armedMessage,
        ]);

        $this->createSessionSummary($udoseAg, $armedMessage);
    }

    private function createSessionSummary(UDoseAg $udoseAg, ArmedMessage $armedMessage): void
    {
        UdoseAgSessionSummary::create([
            UdoseAgSessionSummaryColumnConstant::UDOSE_AG_ID => $udoseAg->id,
            UdoseAgSessionSummaryColumnConstant::SESSION_ID => $armedMessage->session_id,
            UdoseAgSessionSummaryColumnConstant::STARTED_AT => $armedMessage->message_date,
            UdoseAgSessionSummaryColumnConstant::STATUS => 'Armed',
        ]);
    }

    private function createStartMessage(UDoseAg $udoseAg, array $startMessage): void
    {
        $startMessageModel = UdoseAgStartMessage::create([
            UdoseAgStartMessageColumnConstant::UDOSE_AG_ID => $udoseAg->id,
            ...$startMessage,
        ]);

        $attributes = [
            UdoseAgSessionSummaryColumnConstant::STATUS => 'Started',
        ];

        $this->updateSessionSummary($udoseAg->id, $startMessageModel->session_id, $attributes);
    }

    private function updateSessionSummary(int $udoseAgId, int $sessionId, array $attributes): void
    {
        UdoseAgSessionSummary::query()
            ->where(UdoseAgSessionSummaryColumnConstant::UDOSE_AG_ID, $udoseAgId)
            ->where(UdoseAgSessionSummaryColumnConstant::SESSION_ID, $sessionId)
            ->update($attributes);
    }

    /**
     * @throws RandomException
     */
    public function getStartMessage(int $sessionId, Carbon $startMessageTime): array
    {
        return [
            UdoseAgStartMessageColumnConstant::SESSION_ID => $sessionId,
            UdoseAgStartMessageColumnConstant::MESSAGE_DATE => $startMessageTime->addSeconds(5)
                ->toDateTimeString(),
            UdoseAgStartMessageColumnConstant::LATITUDE => 51.5074,
            UdoseAgStartMessageColumnConstant::LONGITUDE => 0.1278,
            UdoseAgStartMessageColumnConstant::CURRENT_TANK_PRESSURE => random_int(10, 30),
            UdoseAgStartMessageColumnConstant::CURRENT_BATTERY_VOLTAGE => random_int(10, 16),
        ];
    }

    /**
     * @throws RandomException
     */
    private function getRunningVolumeData(
        Carbon $sessionTime,
        int $sessionId,
        int $udoseAgId,
        int $fertigationVolumeLitre,
        int $fertigationDurationMinutes
    ): array {
        $runningData = [];
        $currentVolume = 0;
        $currentDuration = 0;
        $intervalMinutes = 20;
        $waterFlowPerInterval = 800;
        $fertiliserFlowPerInterval = 400;

        while ($currentVolume < $fertigationVolumeLitre && $currentDuration < $fertigationDurationMinutes) {
            $messageDate = $sessionTime->copy()->addMinutes($currentDuration + $intervalMinutes);

            $runningData[] = [
                UdoseAgRunningVolumeColumnConstant::SESSION_ID => $sessionId,
                UdoseAgRunningVolumeColumnConstant::UDOSE_AG_ID => $udoseAgId,
                UdoseAgRunningVolumeColumnConstant::MESSAGE_DATE => $messageDate,
                UdoseAgRunningVolumeColumnConstant::RUN_DATA_ID => 2,
                UdoseAgRunningVolumeColumnConstant::MAX_PRESSURE_IN_20BINS => random_int(10, 30),
                UdoseAgRunningVolumeColumnConstant::FLOW_MESSAGES => json_encode([
                    'first_water_flow' => 200,
                    'first_fertiliser_flow' => 100,
                    'second_water_flow' => 200,
                    'second_fertiliser_flow' => 100,
                    'third_water_flow' => 200,
                    'third_fertiliser_flow' => 100,
                    'fourth_water_flow' => 200,
                    'fourth_fertiliser_flow' => 100,
                ]),
                UdoseAgRunningVolumeColumnConstant::WATER_FLOW => $waterFlowPerInterval,
                UdoseAgRunningVolumeColumnConstant::FERTILISER_FLOW => $fertiliserFlowPerInterval,
                'created_at' => $messageDate,
                'updated_at' => $messageDate,
            ];

            $currentVolume += $waterFlowPerInterval;
            $currentDuration += $intervalMinutes;
        }

        return $runningData;
    }

    private function createRunningVolume(array $runningVolumeMessages): void
    {
        $totalWaterFlow = 0;
        $totalFertiliserFlow = 0;

        foreach ($runningVolumeMessages as $runningVolumeMessage) {
            $runningVolume = UdoseAgRunningVolume::create($runningVolumeMessage);

            $totalWaterFlow += $runningVolumeMessage[UdoseAgRunningVolumeColumnConstant::WATER_FLOW];
            $totalFertiliserFlow += $runningVolumeMessage[UdoseAgRunningVolumeColumnConstant::FERTILISER_FLOW];

            $attributes = [
                UdoseAgSessionSummaryColumnConstant::STATUS => 'Running',
                UdoseAgSessionSummaryColumnConstant::WATER_FLOW => $totalWaterFlow,
                UdoseAgSessionSummaryColumnConstant::FERTILISER_FLOW => $totalFertiliserFlow,
            ];

            $this->updateSessionSummary($runningVolume->udose_ag_id, $runningVolume->session_id, $attributes);
        }
    }

    private function createEndOfRun(UDoseAg $udoseAg, array $endOfRun): void
    {
        $endOfRun = UdoseAgEndOfRun::create([
            UdoseAgEndOfRunColumnConstant::UDOSE_AG_ID => $udoseAg->id,
            ...$endOfRun,
        ]);

        $attributes = [
            UdoseAgSessionSummaryColumnConstant::STATUS => 'Completed',
            UdoseAgSessionSummaryColumnConstant::ENDED_AT => $endOfRun->message_date,
        ];
        $this->updateSessionSummary($udoseAg->id, $endOfRun->session_id, $attributes);
    }

    /**
     * @throws RandomException
     */
    public function getEndOfRunMessage(int $sessionId, Carbon $endMessageTime): array
    {
        return [
            UdoseAgEndOfRunColumnConstant::SESSION_ID => $sessionId,
            UdoseAgEndOfRunColumnConstant::MESSAGE_DATE => $endMessageTime->addSeconds(5)->toDateTimeString(),
            UdoseAgEndOfRunColumnConstant::PREFERTIGATION_LITRES_WATER => 2000,
            UdoseAgEndOfRunColumnConstant::FERTIGATION_LITRES_WATER => 2000,
            UdoseAgEndOfRunColumnConstant::POST_FERTIGATION_LITRES_WATER => 2000,
            UdoseAgEndOfRunColumnConstant::FERTIGATION_LITRES_FERTILISER => 1000,
            UdoseAgEndOfRunColumnConstant::STOP_REASON => 'end of run',
            UdoseAgEndOfRunColumnConstant::FINAL_TANK_PRESSURE => random_int(10, 30),
            UdoseAgEndOfRunColumnConstant::FINAL_BATTERY_VOLTAGE => random_int(10, 16),
            UdoseAgEndOfRunColumnConstant::TOTAL_RUN_BATTERY_AMP_HOURS => random_int(10, 30),
        ];
    }
}
