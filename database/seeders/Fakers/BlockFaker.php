<?php

namespace Database\Seeders\Fakers;

use App\Models\HortiCulture\Block;
use App\Models\HortiCulture\Paddock;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class BlockFaker extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $paddocks = Paddock::all();
        if (! $paddocks) {
            Artisan::call('db:seed', ['--class' => PaddockFaker::class]);
            $paddocks = Paddock::all();
        }

        foreach ($paddocks as $paddock) {
            Block::factory()->count(1)->create([
                'paddock_id' => $paddock->id,
                'customer_property_id' => $paddock->customer_property_id,
            ]);
        }
    }
}
