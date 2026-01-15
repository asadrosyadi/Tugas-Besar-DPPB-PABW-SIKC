<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;
use App\Models\Wisata;
use App\Models\Penginapan;
use App\Models\Kamar;
use App\Models\TourGuide;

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
        Relation::morphMap([
            'wisata'      => Wisata::class,
            'penginapan'  => Penginapan::class,
            'kamar'       => Kamar::class,
            'tour_guide'  => TourGuide::class,
        ]);
    }
}
