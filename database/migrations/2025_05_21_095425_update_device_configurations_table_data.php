<?php

use App\Constants\Constants;
use App\Constants\DBTables;
use App\Enums\DatabaseConnection;
use App\Models\Concerns\ColumnConstants\DeviceConfigurationColumnConstant;
use App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerColumnConstant;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Log::info('Starting uDose naming migration');

        $uDose = Constants::CONFIGURATION_UDOSE;
        $oldUdoseName = 'udose';
        $uDoseAg = Constants::CONFIGURATION_UDOSE_AG;
        $oldUdoseAg = 'udose-ag';

        try {
            $this->updateDeviceConfigurations($uDose, $oldUdoseName);
            $this->updateSites($uDose, $oldUdoseName);
            $this->updateCustomers($uDose, $uDoseAg, $oldUdoseName, $oldUdoseAg);

            Log::info('uDose naming migration completed successfully');
        } catch (Exception $e) {
            Log::error('Migration failed', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    public function updateDeviceConfigurations(string $uDose, string $oldUdoseName): void
    {
        if (! Schema::connection(DatabaseConnection::MYSQL->value)->hasTable(DBTables::DEVICE_CONFIGURATIONS)) {
            Log::warning('Device configurations table does not exist');

            return;
        }

        $deviceConfigCount = DB::connection(DatabaseConnection::MYSQL->value)
            ->table(DBTables::DEVICE_CONFIGURATIONS)
            ->whereIn(DeviceConfigurationColumnConstant::NAME, [$oldUdoseName])
            ->update([
                DeviceConfigurationColumnConstant::NAME => DB::raw('
                CASE
                    WHEN '.DeviceConfigurationColumnConstant::NAME." = '{$oldUdoseName}' THEN '{$uDose}'
                    ELSE ".DeviceConfigurationColumnConstant::NAME.'
                END
            '),
                DeviceConfigurationColumnConstant::TYPE => DB::raw('
                CASE
                    WHEN '.DeviceConfigurationColumnConstant::NAME." = '{$oldUdoseName}' THEN '{$uDose}'
                    ELSE ".DeviceConfigurationColumnConstant::TYPE.'
                END
            '),
            ]);

        Log::info("Updated {$deviceConfigCount} records in device configurations");
    }

    public function updateSites(string $uDose, string $oldUdoseName): void
    {
        if (! Schema::connection(DatabaseConnection::MYSQL->value)->hasTable(DBTables::SITES)) {
            Log::warning('Sites table does not exist');

            return;
        }

        $count = DB::connection(DatabaseConnection::MYSQL->value)->table(DBTables::SITES)
            ->whereIn(SiteColumnConstant::INSTALLATION_TYPE, [$oldUdoseName])
            ->update([
                SiteColumnConstant::INSTALLATION_TYPE => DB::raw('
                    CASE
                        WHEN '.SiteColumnConstant::INSTALLATION_TYPE." = '{$oldUdoseName}' THEN '{$uDose}'
                        ELSE ".SiteColumnConstant::INSTALLATION_TYPE.'
                    END
                '),
            ]);

        Log::info("Updated {$count} records in sites table");
    }

    public function updateCustomers(string $uDose, string $uDoseAg, string $oldUdoseName, string $oldUdoseAg): void
    {
        if (! Schema::connection(DatabaseConnection::AUTH_DB->value)->hasTable(DBTables::CUSTOMERS)) {
            Log::warning(DBTables::CUSTOMERS.' table does not exist');

            return;
        }
        $nullCount = DB::connection(DatabaseConnection::AUTH_DB->value)->table(DBTables::CUSTOMERS)
            ->whereNull(CustomerColumnConstant::SUBSCRIBED_PRODUCTS)
            ->update([
                CustomerColumnConstant::SUBSCRIBED_PRODUCTS => json_encode([$uDose]),
            ]);
        Log::info("Updated {$nullCount} customers with null subscribed_products");

        $totalUpdated = 0;
        DB::connection(DatabaseConnection::AUTH_DB->value)->table(DBTables::CUSTOMERS)
            ->whereNotNull(CustomerColumnConstant::SUBSCRIBED_PRODUCTS)
            ->select(['id', CustomerColumnConstant::SUBSCRIBED_PRODUCTS])
            ->chunkById(200, function ($customers) use ($oldUdoseAg, $oldUdoseName, $uDose, $uDoseAg, &$totalUpdated) {
                foreach ($customers as $customer) {
                    try {
                        $currentValue = json_decode($customer->{CustomerColumnConstant::SUBSCRIBED_PRODUCTS}, true);

                        if ($currentValue === null || $currentValue === [] || $currentValue === [true]) {
                            $newValue = [$uDose];
                        } else {
                            $newValue = [];
                            foreach ($currentValue as $product) {
                                if ($product === $oldUdoseName) {
                                    $newValue[] = $uDose;
                                } elseif ($product === $oldUdoseAg) {
                                    $newValue[] = $uDoseAg;
                                } else {
                                    $newValue[] = $product;
                                }
                            }
                        }

                        if ($currentValue !== $newValue) {
                            DB::connection(DatabaseConnection::AUTH_DB->value)->table(DBTables::CUSTOMERS)
                                ->where('id', $customer->id)
                                ->update([
                                    CustomerColumnConstant::SUBSCRIBED_PRODUCTS => json_encode($newValue),
                                ]);
                            $totalUpdated++;
                        }
                    } catch (Exception $e) {
                        Log::error("Failed to update customer ID: {$customer->id}", [
                            'error' => $e->getMessage(),
                            'subscribed_products' => $customer->{CustomerColumnConstant::SUBSCRIBED_PRODUCTS},
                        ]);
                    }
                }
            });
        Log::info("Updated {$totalUpdated} customers with non-null subscribed_products");
    }
};
