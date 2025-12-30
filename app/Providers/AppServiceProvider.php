<?php

namespace App\Providers;

use App\Models\DitConnect\Supplement\SupplementRefill;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Foundation\Application;
use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;
use Modules\Auth\Models\User;
use Modules\Customer\Models\Customer;
use Modules\Device\Models\Device;
use Modules\Device\Models\DoserUsage;
use Modules\Horticulture\Models\Block;
use Modules\Horticulture\Models\SubBlock;
use Modules\Note\Models\DeviceMaintenance;

/**
 *  Class AppServiceProvider
 *
 * @property Application $app
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register() {}

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::preventLazyLoading(! $this->app->isProduction());

        Model::handleLazyLoadingViolationUsing(function (Model $model, string $relation) {
            $class = get_class($model);
            info("Attempted to lazy load [{$relation}] on model [{$class}].");
        });

        Relation::enforceMorphMap([
            'site' => 'App\Models\Site',
            'device' => Device::class,
            'role' => 'App\Models\Role',
            'doserUsage' => DoserUsage::class,
            'subblock' => SubBlock::class,
            'block' => Block::class,
            'deviceMaintenance' => DeviceMaintenance::class,
            'supplementRefill' => SupplementRefill::class,
            'user' => User::class,
            'customer' => Customer::class,
        ]);
        Passport::enablePasswordGrant();
    }
}
