<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Antrian;
use App\Models\RekamMedis;
use App\Policies\AntrianPolicy;
use App\Policies\RekamMedisPolicy;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // register simple model policies for new features
        Gate::policy(Antrian::class, AntrianPolicy::class);
        Gate::policy(RekamMedis::class, RekamMedisPolicy::class);
    }
}
