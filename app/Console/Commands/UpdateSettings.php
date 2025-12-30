<?php

namespace App\Console\Commands;

use App\Constants\AnimalConstants;
use App\Constants\ConfigurationSetConstants;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Modules\Site\Models\Site;
use Modules\Site\Models\SiteSetting;

class UpdateSettings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:site-settings';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update Site Settings.';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        try {
            $this->updateSiteSettings();
            $this->info('Site settings updated successfully.');
        } catch (Exception $exception) {
            $this->error($exception->getMessage());
        }
    }

    protected function updateSiteSettings(): void
    {
        $siteSettings = [
            [
                'key' => Str::slug(ConfigurationSetConstants::RAINFALL),
                'value' => ConfigurationSetConstants::DISABLED,
            ],
            [
                'key' => Str::slug(ConfigurationSetConstants::LIVESTOCK_TYPE),
                'value' => AnimalConstants::CATTLE,
            ],
            [
                'key' => Str::slug(ConfigurationSetConstants::AE_TO_DSE_EQUIVALENT),
                'value' => 1,
            ],
        ];

        $sites = Site::all();

        foreach ($sites as $site) {
            foreach ($siteSettings as $setting) {
                SiteSetting::updateOrCreate(['site_id' => $site->id, 'key' => $setting['key']],
                    ['value' => $setting['value']]);
            }
        }
    }
}
