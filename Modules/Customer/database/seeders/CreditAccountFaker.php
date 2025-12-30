<?php

namespace Modules\Customer\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Customer\Models\CreditAccount;
use Modules\Customer\Models\CreditAccountContact;
use Modules\Customer\Models\CreditAccountDirector;

class CreditAccountFaker extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CreditAccount::factory()
            ->count(10)
            ->create()
            ->each(function ($creditAccount) {
                CreditAccountContact::factory()
                    ->count(2)
                    ->create([
                        'credit_account_id' => $creditAccount->id,
                    ]);
                CreditAccountDirector::factory()
                    ->count(3)
                    ->create([
                        'credit_account_id' => $creditAccount->id,
                    ]);
            });
    }
}
