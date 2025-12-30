<?php

namespace Database\Seeders\Fakers;

use App\Models\SkywaveMessage;
use Illuminate\Database\Seeder;
use Random\RandomException;

/**
 * @SkywaveMessageFaker
 */
class SkywaveMessageFaker extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     *
     * @throws RandomException
     */
    public function run()
    {
        SkywaveMessage::factory()->count(random_int(50, 60))->create();
    }
}
