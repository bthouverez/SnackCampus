<?php

namespace App\Providers;

use App\Actions\LocalAuthenticate;

use App\Actions\LdapAuthenticate;
use App\Actions\AccountAuthenticate;

use Laravel\Fortify\Actions\EnsureLoginIsNotThrottled;
use Laravel\Fortify\Fortify;
use Illuminate\Http\Request;

use App\Actions\Jetstream\DeleteUser;
use Illuminate\Support\ServiceProvider;
use Laravel\Jetstream\Jetstream;

class JetstreamServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->configurePermissions();

        Jetstream::deleteUsersUsing(DeleteUser::class);


        if(env('LDAP_LOGGING') == 'true')
            // Production authentication pipeline
            Fortify::authenticateThrough(function (Request $request) {
                return array_filter([
                    config('fortify.limiters.login') ? null : EnsureLoginIsNotThrottled::class,

                    // 1 - Check for user in Ldap AD
                    LdapAuthenticate::class,
                    // 2 - Check for user in SnackCampus database
                    AccountAuthenticate::class,

                ]);
            });
        else
            // Local authentication pipeline
            Fortify::authenticateThrough(function (Request $request) {
                return array_filter([
                    config('fortify.limiters.login') ? null : EnsureLoginIsNotThrottled::class,

                    // Quick login
                    LocalAuthenticate::class,

                ]);
            });
    }

    /**
     * Configure the permissions that are available within the application.
     *
     * @return void
     */
    protected function configurePermissions()
    {
        Jetstream::defaultApiTokenPermissions(['read']);

        Jetstream::permissions([
            'create',
            'read',
            'update',
            'delete',
        ]);
    }
}
