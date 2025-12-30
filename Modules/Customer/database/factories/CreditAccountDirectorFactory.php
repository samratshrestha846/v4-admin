<?php

namespace Modules\Customer\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Customer\Models\Concerns\ColumnConstants\CreditAccountDirectorColumnConstant;
use Modules\Customer\Models\CreditAccountDirector;

class CreditAccountDirectorFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = CreditAccountDirector::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            CreditAccountDirectorColumnConstant::NAME => $this->faker->name(),
            CreditAccountDirectorColumnConstant::DATE_OF_BIRTH => $this->faker->date('Y-m-d', '-25 years'),
            CreditAccountDirectorColumnConstant::DRIVING_LICENSE_NUMBER => strtoupper($this->faker->bothify('DL#######')),
            CreditAccountDirectorColumnConstant::POSITION => $this->faker->jobTitle(),
            CreditAccountDirectorColumnConstant::REGISTERED_ADDRESS => $this->faker->address(),
        ];
    }
}
