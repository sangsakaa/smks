<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Period;
use Illuminate\Support\Facades\View;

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
        $activePeriod = Period::where('is_active', true)->first();

        View::share('activePeriod', $activePeriod);
        View::share('activePeriod', Period::where('is_active', true)->first());
        View::share('allPeriods', Period::orderByDesc('academic_year')->get());
    }
}
