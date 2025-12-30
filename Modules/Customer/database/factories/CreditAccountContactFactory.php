<?php

namespace Modules\Customer\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Customer\Enums\CreditAccountContactTypes;
use Modules\Customer\Models\Concerns\ColumnConstants\CreditAccountContactColumnConstant;

class CreditAccountContactFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = \Modules\Customer\Models\CreditAccountContact::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            CreditAccountContactColumnConstant::TYPE => $this->faker->randomElement([CreditAccountContactTypes::PRIMARY, CreditAccountContactTypes::ACCOUNT_PAYABLE]),
            CreditAccountContactColumnConstant::NAME => $this->faker->name(),
            CreditAccountContactColumnConstant::POSITION => $this->faker->jobTitle(),
            CreditAccountContactColumnConstant::EMAIL => $this->faker->unique()->safeEmail(),
            CreditAccountContactColumnConstant::PHONE => $this->faker->phoneNumber(),
        ];
    }
}
