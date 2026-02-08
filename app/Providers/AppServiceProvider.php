<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        View::composer('backend.layouts.partials.sidebar', function ($view) {
            if (auth()->check() && auth()->user()->hasRole('admin')) {
                $view->with('pendingGuidesCount', \App\Models\Guide::where('status', 'pending')->count());
                $view->with('pendingAgenciesCount', \App\Models\Agency::where('status', 'pending')->count());
            }
        });
    }
}
