<?php

namespace Database\Seeders\Fakers;

use App\Models\CeresTag\CeresTagDetail;
use Illuminate\Database\Seeder;

/**
 * @UsersFaker
 */
class CeresTagFaker extends Seeder
{
    public function run()
    {
        $ceresTags = [
            [
                CeresTagDetail::CUSTOMER_PROPERTY_ID => 1,
                CeresTagDetail::ESN => '0-9878876',
                CeresTagDetail::VID => '176786868475',
                CeresTagDetail::RFID => '5457576678',
                CeresTagDetail::BT_MAC => '0xb5a4b7aab612',
                CeresTagDetail::BRAND => 'CeresRanch',
                CeresTagDetail::CHARGE_TYPE => 'Standard',
                CeresTagDetail::LINKED_DATE => '2024-07-10 09:00:30',
                CeresTagDetail::FIRST_DATE => '2024-07-10 09:00:30',
                CeresTagDetail::FIRMWARE_VERSION => '64.4.0.2',
            ],
            [
                CeresTagDetail::CUSTOMER_PROPERTY_ID => 1,
                CeresTagDetail::ESN => '0-9878878',
                CeresTagDetail::VID => '176786868476',
                CeresTagDetail::RFID => '5457576679',
                CeresTagDetail::BT_MAC => '0xb5a4b7aab613',
                CeresTagDetail::BRAND => 'CeresRanch',
                CeresTagDetail::CHARGE_TYPE => 'Standard',
                CeresTagDetail::LINKED_DATE => '2024-07-10 09:00:30',
                CeresTagDetail::FIRST_DATE => '2024-07-10 09:00:30',
                CeresTagDetail::FIRMWARE_VERSION => '64.4.0.2',
            ],
        ];

        foreach ($ceresTags as $ceresTag) {
            CeresTagDetail::updateOrCreate(['esn' => $ceresTag['esn']], $ceresTag);
        }
    }
}
