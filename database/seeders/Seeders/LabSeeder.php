<?php

namespace Database\Seeders\Seeders;

use App\Models\Concerns\ColumnConstants\LabColumnConstant;
use App\Models\Lab;
use Illuminate\Database\Seeder;

class LabSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $labInformation = [
            LabColumnConstant::NAME => 'DIT AgTech Laboratory',
            LabColumnConstant::ADDRESS => 'Unit 2 & 3/1-19 Jay St, Bohle QLD 4818',
            LabColumnConstant::CONTACT_PERSON => 'Sarah Mcilveen',
            LabColumnConstant::CONTACT_NUMBER => '1300123348',
            LabColumnConstant::EMAIL => 'dit-lab@ditech.net.au',
            LabColumnConstant::MAP_LINK => 'https://maps.app.goo.gl/ZAQkuaxT5TPH5yT28',
        ];

        $labInfo = Lab::where(LabColumnConstant::NAME, $labInformation[LabColumnConstant::NAME])->first();
        if (is_null($labInfo)) {
            Lab::create([
                LabColumnConstant::NAME => $labInformation[LabColumnConstant::NAME],
                LabColumnConstant::ADDRESS => $labInformation[LabColumnConstant::ADDRESS],
                LabColumnConstant::CONTACT_PERSON => $labInformation[LabColumnConstant::CONTACT_PERSON],
                LabColumnConstant::CONTACT_NUMBER => $labInformation[LabColumnConstant::CONTACT_NUMBER],
                LabColumnConstant::EMAIL => $labInformation[LabColumnConstant::EMAIL],
                LabColumnConstant::MAP_LINK => $labInformation[LabColumnConstant::MAP_LINK],
            ]);
        }
    }
}
