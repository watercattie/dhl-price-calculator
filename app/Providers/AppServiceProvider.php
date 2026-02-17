<?php

namespace App\Providers;

use App\Contracts\RateCalculatorInterface;
use App\Services\DhlRateCalculator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(RateCalculatorInterface::class, DhlRateCalculator::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
