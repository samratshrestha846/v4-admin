<?php

namespace Modules\Customer\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Modules\Auth\Enums\Platform;
use Modules\Auth\Models\User;
use Modules\Customer\Enums\CreditAccountStatus;
use Modules\Customer\Models\Concerns\ColumnConstants\CreditAccountColumnConstant;
use Modules\Customer\Models\CreditAccount;
use Modules\Customer\Models\Customer;

class CreditAccountFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = CreditAccount::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $customerId = Customer::inRandomOrder()->where('is_active', true)->first()->id;
        $userId = User::inRandomOrder()->whereJsonContains('platforms', Platform::DIT_CONNECT)->first()->id;

        return [
            CreditAccountColumnConstant::CUSTOMER_ID => $customerId,
            CreditAccountColumnConstant::TOKEN => Str::uuid()->toString(),
            CreditAccountColumnConstant::TOKEN_EXPIRES_AT => now()->addDays(30),
            CreditAccountColumnConstant::SHORT_URL => 'https://short.ly/'.$this->faker->unique()->bothify('???###'),
            CreditAccountColumnConstant::STATUS => CreditAccountStatus::SENT,
            CreditAccountColumnConstant::AUTHORIZED_REPRESENTATIVE_NAME => $this->faker->name(),
            CreditAccountColumnConstant::SIGNATURE_FILE_PATH => 'signatures/'.$this->faker->uuid.'.png',
            CreditAccountColumnConstant::LEGAL_ENTITY_NAME => $this->faker->company(),
            CreditAccountColumnConstant::TRADING_NAME => $this->faker->companySuffix(),
            CreditAccountColumnConstant::ABN => $this->faker->numerify('## ### ### ###'),
            CreditAccountColumnConstant::ACN => $this->faker->numerify('### ### ###'),
            CreditAccountColumnConstant::BUSINESS_STRUCTURE => $this->faker->randomElement([
                'Sole Trader', 'Company', 'Partnership', 'Trust',
            ]),
            CreditAccountColumnConstant::YEAR_OF_INCEPTION => (string) $this->faker->year(),
            CreditAccountColumnConstant::BUSINESS_ADDRESS => $this->faker->address(),
            CreditAccountColumnConstant::BILLING_ADDRESS => $this->faker->address(),
            CreditAccountColumnConstant::DATE_OF_SUBMISSION => $this->faker->date(),
            CreditAccountColumnConstant::APPROVED_BY_ID => $userId,
            CreditAccountColumnConstant::APPROVED_AT => $this->faker->optional()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
