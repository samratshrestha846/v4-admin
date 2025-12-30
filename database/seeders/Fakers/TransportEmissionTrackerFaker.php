<?php

namespace Database\Seeders\Fakers;

use Illuminate\Database\Seeder;
use Modules\Site\Http\Controllers\TransportEmissionTracker;
use Modules\Site\Models\Site;

class TransportEmissionTrackerFaker extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sites = Site::all();
        foreach ($sites as $site) {
            TransportEmissionTracker::factory()->create([
                'site_id' => $site->id,
            ]);
        }
    }
}
