<?php

namespace Modules\Setting\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Setting\Models\AlarmType;

class AlarmTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (AlarmType::count() === 0) {
            AlarmType::insert($this->getData());
        }

    }

    private function getData(): array
    {

        return [
            [
                'severity_level' => 'Caution',
                'alarm_code' => 1,
                'description' => 'Pump Runtime Alarm - The pump cannot move enough nutrient',
                'potential_actions' => 'Fix problem / put on timer mode / ignore error',
                'actual_cause' => 'PumpRuntimeLimit occurred before target pulses achieved 10 consecutive doses, final failing dose recorded ANY pulses',
                'possible_cause' => 'PumpRuntimeLimit occurred before target pulses achieved 10 consecutive doses, final failing dose recorded ANY pulses',
                'can_auto_restart' => false,
                'status' => true,
                'ignorable_weight' => 2,
                'visible_to_customers' => false,
            ],
            [
                'severity_level' => 'Caution',
                'alarm_code' => 2,
                'description' => 'Unplanned nutrient flow detected',
                'potential_actions' => 'Unplanned nutrient flow detected',
                'actual_cause' => 'Unplanned nutrient flow detected',
                'possible_cause' => 'Unplanned nutrient flow detected',
                'can_auto_restart' => false,
                'status' => true,
                'ignorable_weight' => null,
                'visible_to_customers' => false,
            ],
            [
                'severity_level' => 'Alert',
                'alarm_code' => 3,
                'description' => 'Battery Voltage is too low to dose reliably',
                'potential_actions' => 'Check battery/solar graph, make an informed decision. Fix the problem, ',
                'actual_cause' => 'Low battery reading',
                'possible_cause' => 'Damaged battery, insufficient solar, disconnected solar panel, dirty solar panel',
                'can_auto_restart' => true,
                'status' => true,
                'ignorable_weight' => null,
                'visible_to_customers' => false,
            ], [
                'severity_level' => 'Alert',
                'alarm_code' => 4,
                'description' => 'Conductivity reading has exceeded the alarm level',
                'potential_actions' => 'Check conductivity history, make an informed decision. Fix the problem or raise the alarm level',
                'actual_cause' => 'Conductivity reading was above the alarm level',
                'possible_cause' => 'Dosing over concentrated product will increase the conductivity level gradually (over days). Dosing at slow water speeds will sit concentrated product on the sensor (over seconds - minutes). Dirty sensor will cause readings to increase (over months)',
                'can_auto_restart' => true,
                'status' => true,
                'ignorable_weight' => null,
                'visible_to_customers' => false,
            ], [
                'severity_level' => 'Alarm',
                'alarm_code' => 5,
                'description' => 'Conductivity sensor has stopped communicating with the doser',
                'potential_actions' => 'Fix the problem or set C.Probe to \'Not Installed\' or \'Reporting Only\'',
                'actual_cause' => 'Conductivity probe usually communicates 3x/second, but nothing received for 30 seconds',
                'possible_cause' => 'C.Probe disconnected or faulty',
                'can_auto_restart' => false,
                'status' => true,
                'ignorable_weight' => null,
                'visible_to_customers' => false,
            ], [
                'severity_level' => 'Caution',
                'alarm_code' => 6,
                'description' => 'Auto calibration error (obsolete)',
                'potential_actions' => 'Auto calibration error (obsolete)',
                'actual_cause' => 'Auto calibration error (obsolete)',
                'possible_cause' => 'Auto calibration error (obsolete)',
                'can_auto_restart' => false,
                'status' => true,
                'ignorable_weight' => null,
                'visible_to_customers' => false,
            ], [
                'severity_level' => 'Caution',
                'alarm_code' => 7,
                'description' => 'No nutrient alarm - The pump failed to move any nutrient',
                'potential_actions' => 'Fix problem / put on timer mode / ignore error',
                'actual_cause' => 'Pump Runtime Limit occurred before target pulses achieved 8+ consecutive doses, final failing dose recorded ZERO pulses',
                'possible_cause' => 'Tank empty, no prime, NRV stuck, tap turned off, faulty/failed/disconnected NM, failed pump, failed SSR',
                'can_auto_restart' => false,
                'status' => true,
                'ignorable_weight' => 4,
                'visible_to_customers' => false,
            ], [
                'severity_level' => 'Alert',
                'alarm_code' => 8,
                'description' => 'Conductivity reading has exceeded the skip level',
                'potential_actions' => 'Check conductivity history, make an informed decision. Raise the skip level',
                'actual_cause' => 'Conductivity reading immediately BEFORE a dose was above the skip limit (and occurred multiple times)',
                'possible_cause' => 'Water has become saltier, raising the baseline conductivity. Drawing from low in the tank/dam/aquifer? Earthquake released minerals into water source? ',
                'can_auto_restart' => false,
                'status' => true,
                'ignorable_weight' => 8,
                'visible_to_customers' => false,
            ], [
                'severity_level' => 'Alarm',
                'alarm_code' => 9,
                'description' => 'Hourly water flow limit exceeded',
                'potential_actions' => 'Check hourly history for the last 3+ months, is water flow significantly higher than usual?? Is limit appropriate? Contact customer. CRITICALLY URGENT IF VALID',
                'actual_cause' => 'Hourly waterflow was greated than the waterflow limit',
                'possible_cause' => 'Burst/kicked pipe????? Flow limit inappropriate (too low for changed stock level/season?)',
                'can_auto_restart' => false,
                'status' => true,
                'ignorable_weight' => null,
                'visible_to_customers' => 1,
            ], [
                'severity_level' => 'Alarm',
                'alarm_code' => 10,
                'description' => 'Memory error - DIT Technicians will check and reset settings',
                'potential_actions' => 'Check site, device and settings history CAREFULLY (discredit any recent changes) to establish what the CORRECT settings should be. Perform a hardware FACTORY RESET (Set 10 True - NOT a restart) to set all values to factory default. Put new settings into doser one by one. VERIFY ALL SETTINGS HAVE UPDATED AND ARE REASONABLE. If  site repeats this error within a month assume defective controller, stop dosing and URGENTLY REPLACE',
                'actual_cause' => 'RARE BUT CRITICAL. Two non volatile copies of settings are stored in discrete EEPROM, compared against each and the internal running memory hourly. Alarm raised by checksum mismatch',
                'possible_cause' => 'Memory bitflip - due to naturally occuring radiation, solar/cosmic activity, memory manufacturing defect ',
                'can_auto_restart' => false,
                'status' => true,
                'ignorable_weight' => null,
                'visible_to_customers' => false,
            ], [
                'severity_level' => 'Caution',
                'alarm_code' => 11,
                'description' => 'Unsteady dosing detected',
                'potential_actions' => 'Check history, has average daily pump speed been increasing gradually over days-weeks??? Could tank be empty? Put on timer mode and check HOURLY graph after ~2 days, is it proportional?',
                'actual_cause' => 'Dosing speed (pulses/time) is surging and faltering - speed is inconsistent - dosing is not "steady". Multiple rules failed over multiple consecutive doses',
                'possible_cause' => 'Tank empty/air in lines/out of prime, might be caused by equflow sticky axle (this is bad, causes big overdosing!), sticky non return valve maybe? Dirty filter?',
                'can_auto_restart' => false,
                'status' => true,
                'ignorable_weight' => 1,
                'visible_to_customers' => false,
            ], [
                'severity_level' => 'Alert',
                'alarm_code' => 12,
                'description' => 'Conductivity spike not detected',
                'potential_actions' => 'Fix problem? Can only happen if HasConductivityProbe==DEVICEENBLED, REPORTINGONLY would prevent the alarm occuring. ',
                'actual_cause' => 'More than 5 doses in a row failed to create a typical "dose happens, conductivity goes up, conductivity goes down" pattern (Ignored if WM flowrate below 30LPM or NutrientSelection==WATER)',
                'possible_cause' => 'Pump is not actually putting nutrient in the line?? - tank empty, air leaks, out of prime, overpressured, sticky NRV, filter foulded, faulty pump/SSR',
                'can_auto_restart' => false,
                'status' => true,
                'ignorable_weight' => 16,
                'visible_to_customers' => false,
            ], [
                'severity_level' => 'Alert',
                'alarm_code' => 13,
                'description' => 'Unexpected pulsing. Check Nutrient Meter',
                'potential_actions' => 'Magflow? It\'s sucking air / tank empty. Equflow - might be off axle? Might be air. Ultrasonic - Unknown',
                'actual_cause' => '> 500 mls / minute worth of pulses recorded WHILE NOT DOSING (on multiple occasions)',
                'possible_cause' => 'Designed for Magflow Meters, which pulse like crazy when the sensor is uncovered (no liquid)',
                'can_auto_restart' => false,
                'status' => true,
                'ignorable_weight' => 32,
                'visible_to_customers' => false,
            ], [
                'severity_level' => 'Alert',
                'alarm_code' => 14,
                'description' => 'Failed to meet dosing target',
                'potential_actions' => 'Fix the problem, stop the doser, or change to timer mode and check proportionality after some days',
                'actual_cause' => 'Volume dosing failed, so the doser did 100 timed dosers, then volume dosing failed again (no nutrient/pump runtime/unsteady dosing)',
                'possible_cause' => 'Same as unsteady dosing, but 100 timed doses have already been done to attempt self priming. Returned to volume dosing and is still failing to dose well',
                'can_auto_restart' => false,
                'status' => true,
                'ignorable_weight' => null,
                'visible_to_customers' => false,
            ],
        ];
    }
}
