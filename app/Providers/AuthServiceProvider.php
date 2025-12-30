<?php

namespace App\Providers;

use App\Constants\RoleConstants;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Laravel\Passport\Passport;
use Modules\Auth\Concern\Client\AuthCode;
use Modules\Auth\Concern\Client\PassportClient;
use Modules\Auth\Concern\Client\PersonalAccessClient;
use Modules\Auth\Concern\Client\RefreshToken;
use Modules\Auth\Concern\Client\Token;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // Implicitly grant "Super Admin" role all permissions
        // This works in the app by using gate-related functions like auth()->user->can() and @can()
        Gate::before(function ($user, $ability) {
            return $user->hasRole(RoleConstants::ROLE_SUPER_ADMIN) ? true : null;
        });

        Passport::useTokenModel(Token::class);
        Passport::useClientModel(PassportClient::class);
        Passport::useAuthCodeModel(AuthCode::class);
        Passport::useRefreshTokenModel(RefreshToken::class);
        Passport::usePersonalAccessClientModel(PersonalAccessClient::class);

        Passport::tokensExpireIn(now()->addDays(25));
        Passport::refreshTokensExpireIn(now()->addMonths(3));
    }
}
