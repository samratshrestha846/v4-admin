<?php

namespace Tests;

use Faker\Generator as Faker;
use Illuminate\Contracts\Auth\Authenticatable as UserContract;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Modules\Auth\Models\User;
use Modules\Customer\Models\Customer;
use Tests\Trait\TestCaseUtility;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    // it is wiping test db
    use RefreshDatabase;

    //    use RefreshMultipleDatabase;
    use TestCaseUtility;

    protected ?User $user = null;

    protected ?Faker $faker = null;

    protected ?string $accessToken = null;

    public function actingAs(UserContract $user, $guard = 'api')
    {
        return parent::actingAs($user, $guard);
    }

    protected function afterRefreshingDatabase()
    {
        $this->initialize();
    }

    public function initialize(): void
    {
        Log::info('initialize start');
        // test stuck for awfully long time
        //        Artisan::call('passport:install');
        //        Log::info("passport install");
        $this->faker = app()->make(Faker::class);
        $customer = Customer::createOrFirst([
            Customer::BUSINESS_NAME => 'Test',
            Customer::EMAIL => 'test@gmail.com',
            Customer::PHONE => '+61989889789',
            Customer::SUBSCRIBED_PRODUCTS => ['udose', 'utank', 'ubot'],
            Customer::SETTINGS => null,
            Customer::REFERRER_ID => null,
            Customer::IS_ACTIVE => 1,
        ]);
        $this->user = User::updateOrCreate([
            'email' => 'test@test.com',
        ], [
            'first_name' => 'Test User',
            'last_name' => 'l name',
            'password' => Hash::make('password@123'),
            'status' => 1,
            'customer_id' => $customer->id,
            'phone_number' => null,
        ]);
    }
}
