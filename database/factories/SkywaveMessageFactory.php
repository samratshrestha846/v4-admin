<?php

namespace Database\Factories;

use App\Models\Site;
use App\Models\SkywaveMessage;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @SkywaveMessageFactory
 */
class SkywaveMessageFactory extends Factory
{
    protected $model = SkywaveMessage::class;

    /**
     * {@inheritDoc}
     */
    public function definition()
    {
        return [
            'site_id' => Site::first()->id,
            'message_id' => $this->faker->numberBetween(12345678, 88888888),
            'payload_message' => $this->faker->randomAscii(),
            'sin' => 224,
            'message_original_date' => Carbon::now()->subHours(2),
        ];
    }
}
