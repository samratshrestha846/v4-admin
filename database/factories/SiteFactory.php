<?php

namespace Database\Factories;

use App\Constants\ServiceTypeConstants;
use App\Models\Site;
use Illuminate\Database\Eloquent\Factories\Factory;

class SiteFactory extends Factory
{
    protected $model = Site::class;

    /**
     * {@inheritDoc}
     */
    public function definition()
    {
        $creditTypes = collect(ServiceTypeConstants::CREDIT_TYPE);
        $type = [];
        foreach ($creditTypes as $creditType) {
            $type[] = $creditType['value'];
        }

        return [
            'name' => $this->faker->sentence(rand(1, 4)), 'site_number' => $this->faker->numberBetween(12345, 99999),
            'credit_until' => $this->faker->dateTimeBetween('-2 months', '+6 month'),
            'credit_type' => array_rand(array_flip($type), 1),
            'installation_type' => 'udose',
        ];
    }
}
