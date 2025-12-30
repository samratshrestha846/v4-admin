<?php

namespace App\Console\Commands;

use App\Models\HealthCheckConfiguration;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SiteHealthCheckUpdate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'site:healthcheck-update';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update the health check configurations for all sites';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        DB::beginTransaction();

        try {
            $healthCheckConfigurations = HealthCheckConfiguration::all();

            foreach ($healthCheckConfigurations as $config) {
                $currentConfiguration = $config->configuration;

                foreach (HealthCheckConfiguration::$defaultSettings['configuration'] as $key => $value) {
                    if (! property_exists($currentConfiguration, $key)) {
                        $currentConfiguration->$key = $value;
                    }
                }

                $config->configuration = $currentConfiguration;
                $config->save();
            }

            DB::commit();
            $this->info('Health check configurations for the site have been updated successfully.');

        } catch (Exception $e) {
            DB::rollBack();
            $this->error('An error occurred while updating the health check configurations: '.$e->getMessage());
        }
    }
}
